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
        $db=$dbConnection->connect();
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
            
            // Basic validation
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($extension, $allowedExtensions)) {
                return null; // Invalid extension
            }
            
            $newFileName = uniqid('prod_') . '.' . $extension;
            $destination = $uploadDir . $newFileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                // Return the public URL path
                return '/BTLWeb/public/uploads/products/' . $newFileName;
            }
        }
        return null;
    }

    public function index(): void
    {
        $products = $this->model->readAll()->fetchAll(\PDO::FETCH_ASSOC);

        $this->render($this->resource . '/index', [
            'items' => $products,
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
        $this->model->sku = $payload['sku'] ?? '';
        $this->model->name = $payload['name'] ?? '';
        $this->model->category_id = isset($payload['category_id']) && $payload['category_id'] !== '' ? (int)$payload['category_id'] : null;
        $this->model->brand = $payload['brand'] ?? '';      
        $this->model->model = $payload['model'] ?? '';
        $this->model->power_w = (int)($payload['power_w'] ?? 0);
        $this->model->wind_levels = (int)($payload['wind_levels'] ?? 0);
        $this->model->stock_qty = (int)($payload['stock_qty'] ?? 0);
        
        $uploadedImageUrl = $this->handleImageUpload();
        $this->model->image_url = $uploadedImageUrl ?: ($payload['image_url'] ?? '');
        
        $this->model->status = $payload['status'] ?? 'selling';
        $this->model->price = (float)($payload['price'] ?? 0);
        $this->model->cost_price = (float)($payload['cost_price'] ?? 0);
        
        try {
            $ok = $this->model->create();
            if ($ok) {
                $this->setFlash('success', "Thêm sản phẩm thành công");
                $this->redirect('?controller=product&action=create');
            } else {
                $this->setFlash('error', "Thêm sản phẩm thất bại");
                $this->redirect('?controller=product&action=create');
            }
        } catch (\PDOException $e) {
            $this->setFlash('error', "Lỗi cơ sở dữ liệu: " . $e->getMessage());
            $this->redirect('?controller=product&action=create');
        }
    }
    public function show(int $id = 0):void{
        $product = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if($product){
            $this->render($this->resource . '/show', [
                'item' => $product,
            ]);
        }else{
            $this->setFlash('error', 'Không tìm thấy sản phẩm');
            $this->redirect('?controller=product&action=index');
        }
    }
    public function edit(int $id = 0): void
    {
        $product = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if ($product) {
            $categories = $this->categoryModel->readAll()->fetchAll(\PDO::FETCH_ASSOC);
            $this->render($this->resource . '/edit', ['item' => $product, 'categories' => $categories]);
        } else {
            $this->setFlash('error', 'Không tìm thấy sản phẩm');
            $this->redirect('?controller=product&action=index');
        }
    }
    public function delete(int $id = 0): void
    {
        $product = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if ($product) {
            $this->render($this->resource . '/delete', ['item' => $product]);
        } else {
            $this->setFlash('error', 'Không tìm thấy sản phẩm');
            $this->redirect('?controller=product&action=index');
        }
    }
    public function update(int $id = 0): void
    {
        $payload = $this->requestData();
        
        // Cần đọc dữ liệu cũ để tránh ghi đè các trường không gửi lên nếu thiếu
        $oldProduct = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$oldProduct) {
            $this->setFlash('error', 'Không tìm thấy sản phẩm');
            $this->redirect('?controller=product&action=index');
            return;
        }
        
        $this->model->sku = $payload['sku'] ?? $oldProduct['sku'];
        $this->model->name = $payload['name'] ?? $oldProduct['name'];
        $this->model->category_id = isset($payload['category_id']) && $payload['category_id'] !== '' ? (int)$payload['category_id'] : $oldProduct['category_id'];
        $this->model->brand = $payload['brand'] ?? $oldProduct['brand'];      
        $this->model->model = $payload['model'] ?? $oldProduct['model'];
        $this->model->power_w = isset($payload['power_w']) ? (int)$payload['power_w'] : $oldProduct['power_w'];
        $this->model->wind_levels = isset($payload['wind_levels']) ? (int)$payload['wind_levels'] : $oldProduct['wind_levels'];
        $this->model->stock_qty = isset($payload['stock_qty']) ? (int)$payload['stock_qty'] : $oldProduct['stock_qty'];
        
        $uploadedImageUrl = $this->handleImageUpload();
        $this->model->image_url = $uploadedImageUrl ?: ($payload['image_url'] ?? $oldProduct['image_url']);
        
        $this->model->status = $payload['status'] ?? $oldProduct['status'];
        $this->model->price = isset($payload['price']) ? (float)$payload['price'] : $oldProduct['price'];
        $this->model->cost_price = isset($payload['cost_price']) ? (float)$payload['cost_price'] : $oldProduct['cost_price'];
        
        try {
            $ok = $this->model->update($id);
            if ($ok) {
                $this->setFlash('success', "Cập nhật sản phẩm thành công");
                $this->redirect('?controller=product&action=edit&id=' . $id);
            } else {
                $this->setFlash('error', "Cập nhật sản phẩm thất bại");
                $this->redirect('?controller=product&action=edit&id=' . $id);
            }
        } catch (\PDOException $e) {
            $this->setFlash('error', "Lỗi cơ sở dữ liệu: " . $e->getMessage());
            $this->redirect('?controller=product&action=edit&id=' . $id);
        }
    }
    public function destroy(int $id = 0): void
    {
        $ok = $this->model->delete($id);
        if ($ok) {
            $this->setFlash('success', "Xóa sản phẩm thành công");
        } else {
            $this->setFlash('error', "Xóa sản phẩm thất bại");
        }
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

}
