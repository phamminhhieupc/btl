<?php
namespace App\Controllers;

use App\Models\PermissionModel;

class PermissionController extends BaseCrudController
{
    protected string $resource = 'permissions';
    protected array $publicActions = [];
    protected array $permissionMap = [
        'index' => 'user.manage',
        'show' => 'user.manage',
        'store' => 'user.manage',
        'update' => 'user.manage',
        'destroy' => 'user.manage',
        'search' => 'user.manage',
    ];
    private PermissionModel $model;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $db = $dbConnection->connect();
        $this->model = new PermissionModel($db);
    }

    public function index(): void
    {
        $this->success("List {$this->resource}", $this->model->readAll()->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function show(int $id = 0): void
    {
        $row = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$row) {
            $this->error('Permission not found', 404);
            return;
        }
        $this->success("Show {$this->resource}", $row);
    }

    public function store(): void
    {
        $payload = $this->requestData();
        $code = trim((string)($payload['code'] ?? ''));
        $description = trim((string)($payload['description'] ?? ''));
        if ($code === '') {
            $this->error('code is required', 422);
            return;
        }
        if ($this->model->existsByCode($code)) {
            $this->error('Permission code already exists', 409);
            return;
        }
        $this->model->code = $code;
        $this->model->description = $description;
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
            $this->error('Permission not found', 404);
            return;
        }
        $payload = $this->requestData();
        $code = trim((string)($payload['code'] ?? $current['code']));
        $description = trim((string)($payload['description'] ?? ($current['description'] ?? '')));
        $exists = $this->model->readByCode($code)->fetch(\PDO::FETCH_ASSOC);
        if ($exists && (int)$exists['id'] !== $id) {
            $this->error('Permission code already exists', 409);
            return;
        }
        $this->model->code = $code;
        $this->model->description = $description;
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
        $rows = $query === '' ? [] : $this->model->searchByCode($query)->fetchAll(\PDO::FETCH_ASSOC);
        $this->success("Search {$this->resource}", $rows);
    }
}
