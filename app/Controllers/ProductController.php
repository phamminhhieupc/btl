<?php

namespace App\Controllers;
use App\Models\ProductModel;

class ProductController extends BaseCrudController
{
    protected string $resource = 'products';
    private ProductModel $model;
    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $db=$dbConnection->connect();
        $this->model = new ProductModel($db);
    }
    public function index(): void
    {
        $products = $this->model->readAll()->fetchAll(\PDO::FETCH_ASSOC);

        $this->json([
            'message' => "List {$this->resource}",
            'data' => $products,
        ]);
    }
    public function store(): void
    {
        $payload = $this->requestData();
        $this->model->sku = $payload['sku'] ?? '';
        $this->model->name = $payload['name'] ?? '';
        $this->model->category_id = $payload['category_id'] ?? null;
        $this->model->brand = $payload['brand'] ?? '';      
        $this->model->model = $payload['model'] ?? '';
        $this->model->power_w = $payload['power_w'] ?? 0;
        $this->model->wind_levels = $payload['wind_levels'] ?? 0;
        $this->model->stock_qty = $payload['stock_qty'] ?? 0;
        $this->model->image_url = $payload['image_url'] ?? '';
        $this->model->status = $payload['status'] ?? 'selling';
        $this->model->price = $payload['price'] ?? 0;
        $this->model->cost_price = $payload['cost_price'] ?? 0;
        $ok = $this->model->create();
        $this->json([
            'message' => $ok ? "Create {$this->resource} success" : "Create {$this->resource} failed",
            'data' => $payload,
        ], $ok ? 201 : 400);
    }
    public function show(int $id = 0):void{
        $product = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if($product){
            $this->json([
                'message' => "Show {$this->resource}",
                'data' => $product,
            ]);
        }else{
            $this->json([
                'message' => "Product not found",
            ], 404);
        }
    }
    public function update(int $id = 0): void
    {
        $payload = $this->requestData();
        $this->model->sku = $payload['sku'] ?? '';
        $this->model->name = $payload['name'] ?? '';
        $this->model->category_id = $payload['category_id'] ?? null;
        $this->model->brand = $payload['brand'] ?? '';      
        $this->model->model = $payload['model'] ?? '';
        $this->model->power_w = $payload['power_w'] ?? 0;
        $this->model->wind_levels = $payload['wind_levels'] ?? 0;
        $this->model->stock_qty = $payload['stock_qty'] ?? 0;
        $this->model->image_url = $payload['image_url'] ?? '';
        $this->model->status = $payload['status'] ?? 'selling';
        $this->model->price = $payload['price'] ?? 0;
        $this->model->cost_price = $payload['cost_price'] ?? 0;
        $ok = $this->model->update($id);
        $this->json([
            'message' => $ok ? "Update {$this->resource} success" : "Update {$this->resource} failed",
            'data' => $payload,
        ], $ok ? 200 : 400);
    }
    public function destroy(int $id = 0): void
    {
        $ok = $this->model->delete($id);
        $this->json([
            'message' => $ok ? "Delete {$this->resource} success" : "Delete {$this->resource} failed",
        ], $ok ? 200 : 400);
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
