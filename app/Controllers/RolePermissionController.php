<?php
namespace App\Controllers;

use App\Models\RolePermissionModel;

class RolePermissionController extends BaseCrudController
{
    protected string $resource = 'role_permissions';
    protected array $publicActions = [];
    protected array $permissionMap = [
        'index' => 'user.manage',
        'assign' => 'user.manage',
        'unassign' => 'user.manage',
    ];
    private RolePermissionModel $model;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $db = $dbConnection->connect();
        $this->model = new RolePermissionModel($db);
    }

    public function index(): void
    {
        $roleId = (int)($_GET['role_id'] ?? 0);
        $permissionId = (int)($_GET['permission_id'] ?? 0);

        if ($roleId > 0) {
            $rows = $this->model->readByRoleId($roleId)->fetchAll(\PDO::FETCH_ASSOC);
        } elseif ($permissionId > 0) {
            $rows = $this->model->readByPermissionId($permissionId)->fetchAll(\PDO::FETCH_ASSOC);
        } else {
            $rows = [];
        }

        $this->success("List {$this->resource}", $rows);
    }

    public function assign(): void
    {
        $payload = $this->requestData();
        $roleId = (int)($payload['role_id'] ?? 0);
        $permissionId = (int)($payload['permission_id'] ?? 0);

        if ($roleId <= 0 || $permissionId <= 0) {
            $this->error('role_id and permission_id are required', 422);
            return;
        }
        if ($this->model->exists($roleId, $permissionId)) {
            $this->error('Mapping already exists', 409);
            return;
        }

        $ok = $this->model->assign($roleId, $permissionId);
        if (!$ok) {
            $this->error('Assign permission to role failed', 400);
            return;
        }
        $this->success('Assign permission to role success', null, 201);
    }

    public function unassign(): void
    {
        $payload = $this->requestData();
        $roleId = (int)($payload['role_id'] ?? 0);
        $permissionId = (int)($payload['permission_id'] ?? 0);

        if ($roleId <= 0 || $permissionId <= 0) {
            $this->error('role_id and permission_id are required', 422);
            return;
        }

        $ok = $this->model->unassign($roleId, $permissionId);
        if (!$ok) {
            $this->error('Unassign permission from role failed', 404);
            return;
        }
        $this->success('Unassign permission from role success');
    }
}
