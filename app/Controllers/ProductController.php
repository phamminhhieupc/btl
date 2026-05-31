<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ProductController extends BaseCrudController
{
    protected string $resource = 'products';
    protected array $publicActions = [];
    protected array $permissionMap = [
        'index' => 'product.view',
        'show' => 'product.view',
        'search' => 'product.view',
        'store' => 'product.create',
        'update' => 'product.update',
        'destroy' => 'product.delete',
    ];

    private ProductModel $model;
    private \App\Models\CategoryModel $categoryModel;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $db = $dbConnection->connect();
        $this->model = new ProductModel($db);
        $this->categoryModel = new \App\Models\CategoryModel($db);
    }

    private function handleImageUpload(): ?string
    {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = ROOT_PATH . '/public/uploads/products/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileInfo = pathinfo($_FILES['image']['name']);
            $extension = strtolower($fileInfo['extension']);
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($extension, $allowedExtensions, true)) {
                return null;
            }

            $newFileName = uniqid('prod_') . '.' . $extension;
            $destination = $uploadDir . $newFileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                return '/BTLWeb/public/uploads/products/' . $newFileName;
            }
        }

        return null;
    }

    public function index(): void
    {
        $keyword = trim((string)($_GET['keyword'] ?? $_GET['query'] ?? ''));
        if ($keyword !== '') {
            $products = $this->model->searchByKeyword($keyword)->fetchAll(\PDO::FETCH_ASSOC);
        } else {
            $products = $this->model->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        }

        $this->render($this->resource . '/index', [
            'items' => $products,
            'keyword' => $keyword,
        ]);
    }

    public function create(): void
    {
        $categories = $this->categoryModel->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        $this->render($this->resource . '/create', ['categories' => $categories]);
    }

    public function store(): void
    {
        $payload = $this->requestData();
        $this->fillProductFromPayload($payload);

        try {
            $ok = $this->model->create();
            $this->setFlash($ok ? 'success' : 'error', $ok ? 'Thêm sản phẩm thành công' : 'Thêm sản phẩm thất bại');
            $this->redirect($ok ? '?controller=product&action=index' : '?controller=product&action=create');
        } catch (\PDOException $e) {
            $this->setFlash('error', 'Lỗi cơ sở dữ liệu: ' . $e->getMessage());
            $this->redirect('?controller=product&action=create');
        }
    }

    public function show(int $id = 0): void
    {
        $product = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$product) {
            $this->setFlash('error', 'Không tìm thấy sản phẩm');
            $this->redirect('?controller=product&action=index');
        }

        $this->render($this->resource . '/show', ['item' => $product]);
    }

    public function edit(int $id = 0): void
    {
        $product = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$product) {
            $this->setFlash('error', 'Không tìm thấy sản phẩm');
            $this->redirect('?controller=product&action=index');
        }

        $categories = $this->categoryModel->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        $this->render($this->resource . '/edit', [
            'item' => $product,
            'categories' => $categories,
        ]);
    }

    public function delete(int $id = 0): void
    {
        $product = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$product) {
            $this->setFlash('error', 'Không tìm thấy sản phẩm');
            $this->redirect('?controller=product&action=index');
        }

        $this->render($this->resource . '/delete', ['item' => $product]);
    }

    public function update(int $id = 0): void
    {
        $oldProduct = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$oldProduct) {
            $this->setFlash('error', 'Không tìm thấy sản phẩm');
            $this->redirect('?controller=product&action=index');
        }

        $payload = $this->requestData();
        $this->fillProductFromPayload($payload, $oldProduct);

        try {
            $ok = $this->model->update($id);
            $this->setFlash($ok ? 'success' : 'error', $ok ? 'Cập nhật sản phẩm thành công' : 'Cập nhật sản phẩm thất bại');
            $this->redirect('?controller=product&action=edit&id=' . $id);
        } catch (\PDOException $e) {
            $this->setFlash('error', 'Lỗi cơ sở dữ liệu: ' . $e->getMessage());
            $this->redirect('?controller=product&action=edit&id=' . $id);
        }
    }

    public function destroy(int $id = 0): void
    {
        $ok = $this->model->delete($id);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Xóa sản phẩm thành công' : 'Xóa sản phẩm thất bại');
        $this->redirect('?controller=product&action=index');
    }

    public function search(): void
    {
        $query = $_GET['query'] ?? '';
        $products = $this->model->readByName($query)->fetchAll(\PDO::FETCH_ASSOC);

        $this->json([
            'message' => "Search {$this->resource} by name: $query",
            'data' => $products,
        ]);
    }

    private function fillProductFromPayload(array $payload, array $oldProduct = []): void
    {
        $this->model->sku = $payload['sku'] ?? ($oldProduct['sku'] ?? '');
        $this->model->name = $payload['name'] ?? ($oldProduct['name'] ?? '');
        $this->model->category_id = isset($payload['category_id']) && $payload['category_id'] !== ''
            ? (int)$payload['category_id']
            : ($oldProduct['category_id'] ?? null);
        $this->model->brand = $payload['brand'] ?? ($oldProduct['brand'] ?? '');
        $this->model->model = $payload['model'] ?? ($oldProduct['model'] ?? '');
        $this->model->power_w = isset($payload['power_w']) ? (int)$payload['power_w'] : (int)($oldProduct['power_w'] ?? 0);
        $this->model->wind_levels = isset($payload['wind_levels']) ? (int)$payload['wind_levels'] : (int)($oldProduct['wind_levels'] ?? 0);
        $this->model->stock_qty = isset($payload['stock_qty']) ? (int)$payload['stock_qty'] : (int)($oldProduct['stock_qty'] ?? 0);

        $uploadedImageUrl = $this->handleImageUpload();
        $this->model->image_url = $uploadedImageUrl ?: ($payload['image_url'] ?? ($oldProduct['image_url'] ?? ''));

        $this->model->status = $payload['status'] ?? ($oldProduct['status'] ?? 'selling');
        $this->model->price = isset($payload['price']) ? (float)$payload['price'] : (float)($oldProduct['price'] ?? 0);
        $this->model->cost_price = isset($payload['cost_price']) ? (float)$payload['cost_price'] : (float)($oldProduct['cost_price'] ?? 0);
    }
}
