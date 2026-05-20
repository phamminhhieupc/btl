<?php

namespace App\Controllers;

use App\Models\UserModel;

class BaseCrudController
{
    protected string $resource = 'resource';
    protected array $publicActions = [];
    protected array $permissionMap = [];

    public function index(): void
    {
        $this->render($this->resource . '/index');
    }

    public function show(int $id = 0): void
    {
        $this->render($this->resource . '/show', ['id' => $id]);
    }

    public function create(): void
    {
        $this->render($this->resource . '/create');
    }

    public function store(): void
    {
        $payload = $this->requestData();
        $this->redirect('?controller=' . $this->resource . '&action=index');
    }

    public function edit(int $id = 0): void
    {
        $this->render($this->resource . '/edit', ['id' => $id]);
    }

    public function update(int $id = 0): void
    {
        $payload = $this->requestData();
        $this->redirect('?controller=' . $this->resource . '&action=index');
    }

    public function delete(int $id = 0): void
    {
        $this->render($this->resource . '/delete', ['id' => $id]);
    }

    public function destroy(int $id = 0): void
    {
        $this->redirect('?controller=' . $this->resource . '&action=index');
    }

    protected function requestData(): array
    {
        if (!empty($_POST)) {
            return $_POST;
        }

        $input = file_get_contents('php://input');
        $decoded = json_decode($input ?: '[]', true);

        if (is_array($decoded) && $decoded !== []) {
            return $decoded;
        }

        return [];
    }

    protected function success(string $message, $data = null, int $statusCode = 200): void
    {
        $payload = ['success' => true, 'message' => $message];
        if ($data !== null) {
            $payload['data'] = $data;
        }
        $this->json($payload, $statusCode);
    }

    protected function error(string $message, int $statusCode = 400, $errors = null): void
    {
        $payload = ['success' => false, 'message' => $message];
        if ($errors !== null) {
            $payload['errors'] = $errors;
        }
        $this->json($payload, $statusCode);
    }

    public function authorize(string $action): bool
    {
        if (in_array($action, $this->publicActions, true)) {
            return true;
        }

        $currentUser = $this->currentUser();
        if (!$currentUser) {
            $this->redirect('?controller=auth&action=login');
            return false;
        }

        if (isset($this->permissionMap[$action])) {
            $permissionCode = $this->permissionMap[$action];
            if (!$this->userHasPermission((int)$currentUser['id'], $permissionCode)) {
                $this->error('Forbidden', 403, ['required_permission' => $permissionCode]);
                return false;
            }
        }

        return true;
    }

    protected function currentUser(): ?array
    {
        return $_SESSION['auth_user'] ?? null;
    }

    protected function userHasPermission(int $userId, string $permissionCode): bool
    {
        $dbConnection = new \DatabaseConnection();
        $db = $dbConnection->connect();
        $userModel = new UserModel($db);
        return $userModel->hasPermission($userId, $permissionCode);
    }

    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    protected function render(string $viewPath, array $data = []): void
    {
        extract($data);
        $file = ROOT_PATH . '/app/Views/' . $viewPath . '.php';
        if (file_exists($file)) {
            require $file;
        } else {
            echo "View not found: {$file}";
        }
        exit;
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    protected function getFlash(): ?array
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
