<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseCrudController
{
    protected string $resource = 'users';
    protected array $publicActions = [];
    protected array $permissionMap = [
        'index' => 'user.manage',
        'show' => 'user.manage',
        'store' => 'user.manage',
        'update' => 'user.manage',
        'destroy' => 'user.manage',
        'search' => 'user.manage',
        'existsByUsername' => 'user.manage',
        'existsByEmail' => 'user.manage',
        'changePassword' => 'user.manage',
    ];
    private UserModel $model;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $db = $dbConnection->connect();
        $this->model = new UserModel($db);
    }

    public function index(): void
    {
        $users = $this->model->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        $this->success("List {$this->resource}", $users);
    }

    public function show(int $id = 0): void
    {
        $user = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$user) {
            $this->error('User not found', 404);
            return;
        }
        $this->success("Show {$this->resource}", $user);
    }

    public function store(): void
    {
        $payload = $this->requestData();

        $username = trim((string)($payload['username'] ?? ''));
        $email = trim((string)($payload['email'] ?? ''));
        $password = (string)($payload['password'] ?? '');
        $fullName = trim((string)($payload['full_name'] ?? ''));
        $phone = trim((string)($payload['phone'] ?? ''));
        $status = trim((string)($payload['status'] ?? 'active'));

        if ($username === '' || $email === '' || $password === '' || $fullName === '') {
            $this->error('username, email, password, full_name are required', 422);
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email format', 422);
            return;
        }
        if (!preg_match('/^[0-9]{9,11}$/', $phone) && $phone !== '') {
            $this->error('Invalid phone format', 422);
            return;
        }
        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters', 422);
            return;
        }

        if ($this->model->existsByUsername($username)) {
            $this->error('Username already exists', 409);
            return;
        }

        if ($this->model->existsByEmail($email)) {
            $this->error('Email already exists', 409);
            return;
        }

        $this->model->username = $username;
        $this->model->email = $email;
        $this->model->password_hash = password_hash($password, PASSWORD_BCRYPT);
        $this->model->full_name = $fullName;
        $this->model->phone = $phone;
        $this->model->status = $status !== '' ? $status : 'active';

        $ok = $this->model->create();
        if (!$ok) {
            $this->error("Create {$this->resource} failed", 400);
            return;
        }
        $this->success("Create {$this->resource} success", null, 201);
    }

    public function update(int $id = 0): void
    {
        $current = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$current) {
            $this->error('User not found', 404);
            return;
        }

        $payload = $this->requestData();
        $username = trim((string)($payload['username'] ?? $current['username']));
        $email = trim((string)($payload['email'] ?? $current['email']));
        $fullName = trim((string)($payload['full_name'] ?? $current['full_name']));
        $phone = trim((string)($payload['phone'] ?? ($current['phone'] ?? '')));
        $status = trim((string)($payload['status'] ?? $current['status']));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email format', 422);
            return;
        }
        if (!preg_match('/^[0-9]{9,11}$/', $phone) && $phone !== '') {
            $this->error('Invalid phone format', 422);
            return;
        }
        if (!in_array($status, ['active', 'inactive'], true)) {
            $this->error('Invalid status', 422);
            return;
        }

        $u = $this->model->readByUsername($username)->fetch(\PDO::FETCH_ASSOC);
        if ($u && (int)$u['id'] !== $id) {
            $this->error('Username already exists', 409);
            return;
        }

        $e = $this->model->readByEmail($email)->fetch(\PDO::FETCH_ASSOC);
        if ($e && (int)$e['id'] !== $id) {
            $this->error('Email already exists', 409);
            return;
        }

        $this->model->username = $username;
        $this->model->email = $email;
        $this->model->full_name = $fullName;
        $this->model->phone = $phone;
        $this->model->status = $status;

        $ok = $this->model->update($id);
        if (!$ok) {
            $this->error("Update {$this->resource} failed", 400);
            return;
        }
        $this->success("Update {$this->resource} success");
    }

    public function destroy(int $id = 0): void
    {
        $ok = $this->model->delete($id);
        if (!$ok) {
            $this->error("Delete {$this->resource} failed", 404);
            return;
        }
        $this->success("Delete {$this->resource} success");
    }

    public function search(): void
    {
        $query = trim((string)($_GET['query'] ?? ''));
        if ($query === '') {
            $this->json([
                'success' => true,
                'message' => "Search {$this->resource}",
                'data' => [],
            ]);
            return;
        }

        $rows = [];
        $u = $this->model->readByUsername($query)->fetch(\PDO::FETCH_ASSOC);
        if ($u) {
            $rows[] = $u;
        }
        $e = $this->model->readByEmail($query)->fetch(\PDO::FETCH_ASSOC);
        if ($e && (!$u || (int)$e['id'] !== (int)$u['id'])) {
            $rows[] = $e;
        }

        $this->success("Search {$this->resource}", $rows);
    }

    public function existsByUsername(): void
    {
        $username = trim((string)($_GET['username'] ?? ''));
        if ($username === '') {
            $this->error('username is required', 422);
            return;
        }
        $this->success('Check username exists', ['exists' => $this->model->existsByUsername($username)]);
    }

    public function existsByEmail(): void
    {
        $email = trim((string)($_GET['email'] ?? ''));
        if ($email === '') {
            $this->error('email is required', 422);
            return;
        }
        $this->success('Check email exists', ['exists' => $this->model->existsByEmail($email)]);
    }

    public function changePassword(int $id = 0): void
    {
        $current = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$current) {
            $this->error('User not found', 404);
            return;
        }

        $payload = $this->requestData();
        $password = (string)($payload['password'] ?? '');
        if ($password === '') {
            $this->error('password is required', 422);
            return;
        }
        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters', 422);
            return;
        }

        $ok = $this->model->updatePassword($id, password_hash($password, PASSWORD_BCRYPT));
        if (!$ok) {
            $this->error('Change password failed', 400);
            return;
        }
        $this->success('Change password success');
    }
}
