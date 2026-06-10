<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserRoleModel;

class AuthController extends BaseCrudController
{
    protected string $resource = 'auth';
    protected array $publicActions = ['login', 'register', 'forgotPassword'];

    private UserModel $model;
    private UserRoleModel $userRoleModel;
    private \PDO $db;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $this->db = $dbConnection->connect();
        $this->model = new UserModel($this->db);
        $this->userRoleModel = new UserRoleModel($this->db);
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
            $this->setFlash('error', 'Vui lòng nhập tài khoản và mật khẩu');
            $this->redirect('?controller=auth&action=login');
        }

        if ($this->isLockedOut($login)) {
            $this->setFlash('error', 'Bạn đăng nhập sai quá nhiều lần. Vui lòng thử lại sau.');
            $this->redirect('?controller=auth&action=login');
        }

        $user = $this->model->readActiveByLogin($login)->fetch(\PDO::FETCH_ASSOC);
        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            $this->recordFailedAttempt($login);
            $this->setFlash('error', 'Tài khoản hoặc mật khẩu không đúng');
            $this->redirect('?controller=auth&action=login');
        }

        $this->clearFailedAttempts($login);
        $this->loginUser($user);

        $this->setFlash('success', 'Đăng nhập thành công');
        $this->redirect($this->userIsAdmin((int)$user['id']) ? '?controller=dashboard&action=index' : '?controller=store&action=index');
    }

    public function register(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if ($method === 'GET') {
            require ROOT_PATH . '/app/Views/auth/register.php';
            return;
        }

        $payload = $this->requestData();
        $username = trim((string)($payload['username'] ?? ''));
        $email = trim((string)($payload['email'] ?? ''));
        $password = (string)($payload['password'] ?? '');
        $confirmPassword = (string)($payload['confirm_password'] ?? '');
        $fullName = trim((string)($payload['full_name'] ?? ''));
        $phone = trim((string)($payload['phone'] ?? ''));

        if ($username === '' || $email === '' || $password === '' || $fullName === '') {
            $this->setFlash('error', 'Vui lòng nhập đầy đủ tên đăng nhập, email, mật khẩu và họ tên');
            $this->redirect('?controller=auth&action=register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Email không hợp lệ');
            $this->redirect('?controller=auth&action=register');
        }

        if (strlen($password) < 6) {
            $this->setFlash('error', 'Mật khẩu phải có ít nhất 6 ký tự');
            $this->redirect('?controller=auth&action=register');
        }

        if ($password !== $confirmPassword) {
            $this->setFlash('error', 'Mật khẩu nhập lại không khớp');
            $this->redirect('?controller=auth&action=register');
        }

        if ($this->model->existsByUsername($username)) {
            $this->setFlash('error', 'Tên đăng nhập đã tồn tại');
            $this->redirect('?controller=auth&action=register');
        }

        if ($this->model->existsByEmail($email)) {
            $this->setFlash('error', 'Email đã tồn tại');
            $this->redirect('?controller=auth&action=register');
        }

        $this->model->username = $username;
        $this->model->email = $email;
        $this->model->password_hash = password_hash($password, PASSWORD_BCRYPT);
        $this->model->full_name = $fullName;
        $this->model->phone = $phone;
        $this->model->status = 'active';

        try {
            $this->db->beginTransaction();
            if (!$this->model->create()) {
                throw new \RuntimeException('Tạo tài khoản thất bại');
            }

            $userId = (int)$this->db->lastInsertId();
            $customerRoleId = $this->ensureCustomerRole();
            if (!$this->userRoleModel->exists($userId, $customerRoleId)) {
                $this->userRoleModel->assign($userId, $customerRoleId);
            }

            $this->db->commit();
            $user = $this->model->readById($userId)->fetch(\PDO::FETCH_ASSOC);
            $this->loginUser($user);
            $this->setFlash('success', 'Tạo tài khoản thành công');
            $this->redirect('?controller=store&action=index');
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $this->setFlash('error', $e->getMessage());
            $this->redirect('?controller=auth&action=register');
        }
    }

    public function forgotPassword(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        // ── BƯỚC 1: Hiển thị form xác minh ──────────────────────────────
        if ($method === 'GET') {
            // Nếu đã xác minh xong, hiển thị form đổi mật khẩu
            if ($this->hasValidResetToken()) {
                require ROOT_PATH . '/app/Views/auth/forgot_password_reset.php';
            } else {
                require ROOT_PATH . '/app/Views/auth/forgot_password.php';
            }
            return;
        }

        // ── BƯỚC 2: Xử lý xác minh danh tính (login + phone) ────────────
        $payload = $this->requestData();
        $step = trim((string)($payload['step'] ?? ''));

        if ($step === 'verify') {
            $login = trim((string)($payload['login'] ?? ''));
            $phone = preg_replace('/\D/', '', (string)($payload['phone'] ?? ''));

            if ($login === '' || $phone === '') {
                $this->setFlash('error', 'Vui lòng nhập đầy đủ tài khoản/email và số điện thoại');
                $this->redirect('?controller=auth&action=forgotPassword');
            }

            $user = $this->model->readByLogin($login)->fetch(\PDO::FETCH_ASSOC);
            if (!$user) {
                $this->setFlash('error', 'Không tìm thấy tài khoản hoặc email này');
                $this->redirect('?controller=auth&action=forgotPassword');
            }

            // So khớp số điện thoại (chỉ giữ chữ số để so sánh)
            $storedPhone = preg_replace('/\D/', '', (string)($user['phone'] ?? ''));
            if ($storedPhone === '' || $storedPhone !== $phone) {
                $this->setFlash('error', 'Số điện thoại không khớp với tài khoản này');
                $this->redirect('?controller=auth&action=forgotPassword');
            }

            // Tạo reset token ngắn hạn lưu vào session (hết hạn sau 10 phút)
            $_SESSION['pwd_reset'] = [
                'user_id'    => (int)$user['id'],
                'token'      => bin2hex(random_bytes(16)),
                'expires_at' => time() + 600,
            ];

            $this->setFlash('success', 'Xác minh thành công! Hãy đặt mật khẩu mới.');
            $this->redirect('?controller=auth&action=forgotPassword');
        }

        // ── BƯỚC 3: Đổi mật khẩu mới ────────────────────────────────────
        if ($step === 'reset') {
            if (!$this->hasValidResetToken()) {
                $this->setFlash('error', 'Phiên đặt lại mật khẩu đã hết hạn. Vui lòng xác minh lại.');
                $this->redirect('?controller=auth&action=forgotPassword');
            }

            $password        = (string)($payload['password'] ?? '');
            $confirmPassword = (string)($payload['confirm_password'] ?? '');

            if (strlen($password) < 6) {
                $this->setFlash('error', 'Mật khẩu mới phải có ít nhất 6 ký tự');
                $this->redirect('?controller=auth&action=forgotPassword');
            }

            if ($password !== $confirmPassword) {
                $this->setFlash('error', 'Mật khẩu nhập lại không khớp');
                $this->redirect('?controller=auth&action=forgotPassword');
            }

            $userId = (int)$_SESSION['pwd_reset']['user_id'];
            if (!$this->model->updatePassword($userId, password_hash($password, PASSWORD_BCRYPT))) {
                $this->setFlash('error', 'Đặt lại mật khẩu thất bại');
                $this->redirect('?controller=auth&action=forgotPassword');
            }

            // Xóa token sau khi dùng
            unset($_SESSION['pwd_reset']);

            $this->setFlash('success', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
            $this->redirect('?controller=auth&action=login');
        }

        // step không hợp lệ
        $this->redirect('?controller=auth&action=forgotPassword');
    }

    /**
     * Kiểm tra session reset token còn hợp lệ (tồn tại và chưa hết hạn).
     */
    private function hasValidResetToken(): bool
    {
        $reset = $_SESSION['pwd_reset'] ?? null;
        if (!$reset) {
            return false;
        }
        if ((int)($reset['expires_at'] ?? 0) < time()) {
            unset($_SESSION['pwd_reset']);
            return false;
        }
        return true;
    }

    public function logout(): void
    {
        unset($_SESSION['auth_user'], $_SESSION['permissions']);
        $this->setFlash('success', 'Đăng xuất thành công');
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

    private function loginUser(array $user): void
    {
        $_SESSION['auth_user'] = [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'full_name' => $user['full_name'],
            'status' => $user['status'],
        ];
        $_SESSION['permissions'] = array_column($this->model->getPermissions((int)$user['id'])->fetchAll(\PDO::FETCH_ASSOC), 'code');
    }

    private function ensureCustomerRole(): int
    {
        $stmt = $this->db->prepare('SELECT id FROM roles WHERE name = :name LIMIT 1');
        $roleName = 'customer';
        $stmt->bindParam(':name', $roleName);
        $stmt->execute();
        $roleId = $stmt->fetchColumn();
        if ($roleId) {
            return (int)$roleId;
        }

        $insert = $this->db->prepare('INSERT INTO roles (name, description) VALUES (:name, :description)');
        $description = 'Tài khoản khách hàng';
        $insert->bindParam(':name', $roleName);
        $insert->bindParam(':description', $description);
        $insert->execute();

        return (int)$this->db->lastInsertId();
    }

    private function userIsAdmin(int $userId): bool
    {
        $stmt = $this->db->prepare("SELECT 1
            FROM user_roles ur
            INNER JOIN roles r ON r.id = ur.role_id
            WHERE ur.user_id = :user_id AND r.name IN ('admin', 'manager', 'staff')
            LIMIT 1");
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC) !== false;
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
