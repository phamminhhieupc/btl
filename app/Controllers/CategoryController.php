<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseCrudController
{
    protected string $resource = 'categories';
    protected array $publicActions = [];
    protected array $permissionMap = [
        'index' => 'product.view',
        'show' => 'product.view',
        'search' => 'product.view',
        'store' => 'product.create',
        'update' => 'product.update',
        'destroy' => 'product.delete',
    ];

    private CategoryModel $model;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $db = $dbConnection->connect();
        $this->model = new CategoryModel($db);
    }

    public function index(): void
    {
        $categories = $this->model->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        $this->render($this->resource . '/index', ['items' => $categories]);
    }

    public function store(): void
    {
        $payload = $this->requestData();
        $this->model->name = trim((string)($payload['name'] ?? ''));
        $this->model->description = trim((string)($payload['description'] ?? ''));

        if ($this->model->name === '') {
            $this->setFlash('error', 'Tên danh mục là bắt buộc');
            $this->redirect('?controller=category&action=create');
        }

        $ok = $this->model->create();
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Thêm danh mục thành công' : 'Thêm danh mục thất bại');
        $this->redirect($ok ? '?controller=category&action=index' : '?controller=category&action=create');
    }

    public function show(int $id = 0): void
    {
        $category = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$category) {
            $this->setFlash('error', 'Không tìm thấy danh mục');
            $this->redirect('?controller=category&action=index');
        }

        $this->render($this->resource . '/show', ['item' => $category]);
    }

    public function edit(int $id = 0): void
    {
        $category = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$category) {
            $this->setFlash('error', 'Không tìm thấy danh mục');
            $this->redirect('?controller=category&action=index');
        }

        $this->render($this->resource . '/edit', ['item' => $category]);
    }

    public function update(int $id = 0): void
    {
        $payload = $this->requestData();
        $this->model->name = trim((string)($payload['name'] ?? ''));
        $this->model->description = trim((string)($payload['description'] ?? ''));

        if ($this->model->name === '') {
            $this->setFlash('error', 'Tên danh mục là bắt buộc');
            $this->redirect('?controller=category&action=edit&id=' . $id);
        }

        $ok = $this->model->update($id);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Cập nhật danh mục thành công' : 'Cập nhật danh mục thất bại');
        $this->redirect('?controller=category&action=edit&id=' . $id);
    }

    public function delete(int $id = 0): void
    {
        $category = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$category) {
            $this->setFlash('error', 'Không tìm thấy danh mục');
            $this->redirect('?controller=category&action=index');
        }

        $this->render($this->resource . '/delete', ['item' => $category]);
    }

    public function destroy(int $id = 0): void
    {
        $ok = $this->model->delete($id);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Xóa danh mục thành công' : 'Xóa danh mục thất bại');
        $this->redirect('?controller=category&action=index');
    }

    public function search(): void
    {
        $query = $_GET['query'] ?? '';
        $categories = $this->model->readByName($query)->fetchAll(\PDO::FETCH_ASSOC);

        $this->json([
            'message' => 'Tìm kiếm danh mục',
            'data' => $categories,
        ]);
    }
}
