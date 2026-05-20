<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseCrudController
{
    protected string $resource = 'auth';
    protected array $publicActions = ['login'];

    private UserModel $model;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $db = $dbConnection->connect();
        $this->model = new UserModel($db);
    }

    public function login(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if ($method === 'GET') {
            require ROOT_PATH . '/app/Views/auth/login.php';
            return;
        }

        $payload = $this->requestData();
        $login = trim((string)($payload['login'] ?? ''));
        $password = (string)($payload['password'] ?? '');

        if ($login === '' || $password === '') {
            $this->setFlash('error', 'login and password are required');
            $this->redirect('?controller=auth&action=login');
            return;
        }

        if ($this->isLockedOut($login)) {
            $this->setFlash('error', 'Too many failed attempts. Please wait before trying again.');
            $this->redirect('?controller=auth&action=login');
            return;
        }

        $user = $this->model->readActiveByLogin($login)->fetch(\PDO::FETCH_ASSOC);
        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            $this->recordFailedAttempt($login);
            $this->setFlash('error', 'Invalid credentials');
            $this->redirect('?controller=auth&action=login');
            return;
        }

        $this->clearFailedAttempts($login);

        $_SESSION['auth_user'] = [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'full_name' => $user['full_name'],
            'status' => $user['status'],
        ];
        $_SESSION['permissions'] = array_column($this->model->getPermissions((int)$user['id'])->fetchAll(\PDO::FETCH_ASSOC), 'code');

        $this->setFlash('success', 'Login success');
        $this->redirect('?controller=dashboard&action=index');
    }

    public function logout(): void
    {
        unset($_SESSION['auth_user'], $_SESSION['permissions']);
        $this->setFlash('success', 'Logout success');
        $this->redirect('?controller=auth&action=login');
    }

    public function me(): void
    {
        $user = $this->currentUser();
        if (!$user) {
            $this->error('Unauthorized', 401);
            return;
        }
        $this->success('Current user', [
            'user' => $user,
            'permissions' => $_SESSION['permissions'] ?? [],
        ]);
    }

    public function checkPermission(): void
    {
        $user = $this->currentUser();
        if (!$user) {
            $this->error('Unauthorized', 401);
            return;
        }

        $permissionCode = trim((string)($_GET['permission_code'] ?? ''));
        if ($permissionCode === '') {
            $this->error('permission_code is required', 422);
            return;
        }

        $hasPermission = $this->model->hasPermission((int)$user['id'], $permissionCode);
        $this->success('Check permission', [
            'permission_code' => $permissionCode,
            'has_permission' => $hasPermission,
        ]);
    }

    private function failedAttemptsKey(): string
    {
        return 'auth_failed_attempts';
    }

    private function isLockedOut(string $login): bool
    {
        $attempts = $_SESSION[$this->failedAttemptsKey()][$login] ?? null;
        if (!$attempts) {
            return false;
        }
        $lockedUntil = (int)($attempts['locked_until'] ?? 0);
        return $lockedUntil > time();
    }

    private function recordFailedAttempt(string $login): void
    {
        $bucket = $_SESSION[$this->failedAttemptsKey()] ?? [];
        $attempts = $bucket[$login] ?? ['count' => 0, 'locked_until' => 0];
        $attempts['count'] = (int)$attempts['count'] + 1;
        if ($attempts['count'] >= 5) {
            $attempts['locked_until'] = time() + 300;
            $attempts['count'] = 0;
        }
        $bucket[$login] = $attempts;
        $_SESSION[$this->failedAttemptsKey()] = $bucket;
    }

    private function clearFailedAttempts(string $login): void
    {
        $bucket = $_SESSION[$this->failedAttemptsKey()] ?? [];
        unset($bucket[$login]);
        $_SESSION[$this->failedAttemptsKey()] = $bucket;
    }
}
