<?php
namespace App\Controllers;

use App\Models\UserRoleModel;

class UserRoleController extends BaseCrudController
{
    protected string $resource = 'user_roles';
    protected array $publicActions = [];
    protected array $permissionMap = [
        'index' => 'user.manage',
        'assign' => 'user.manage',
        'unassign' => 'user.manage',
    ];
    private UserRoleModel $model;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $db = $dbConnection->connect();
        $this->model = new UserRoleModel($db);
    }

    public function index(): void
    {
        $userId = (int)($_GET['user_id'] ?? 0);
        $roleId = (int)($_GET['role_id'] ?? 0);

        if ($userId > 0) {
            $rows = $this->model->readByUserId($userId)->fetchAll(\PDO::FETCH_ASSOC);
        } elseif ($roleId > 0) {
            $rows = $this->model->readByRoleId($roleId)->fetchAll(\PDO::FETCH_ASSOC);
        } else {
            $rows = [];
        }

        $this->success("List {$this->resource}", $rows);
    }

    public function assign(): void
    {
        $payload = $this->requestData();
        $userId = (int)($payload['user_id'] ?? 0);
        $roleId = (int)($payload['role_id'] ?? 0);

        if ($userId <= 0 || $roleId <= 0) {
            $this->error('user_id and role_id are required', 422);
            return;
        }
        if ($this->model->exists($userId, $roleId)) {
            $this->error('Mapping already exists', 409);
            return;
        }

        $ok = $this->model->assign($userId, $roleId);
        if (!$ok) {
            $this->error('Assign role to user failed', 400);
            return;
        }
        $this->success('Assign role to user success', null, 201);
    }

    public function unassign(): void
    {
        $payload = $this->requestData();
        $userId = (int)($payload['user_id'] ?? 0);
        $roleId = (int)($payload['role_id'] ?? 0);

        if ($userId <= 0 || $roleId <= 0) {
            $this->error('user_id and role_id are required', 422);
            return;
        }

        $ok = $this->model->unassign($userId, $roleId);
        if (!$ok) {
            $this->error('Unassign role from user failed', 404);
            return;
        }
        $this->success('Unassign role from user success');
    }
}
