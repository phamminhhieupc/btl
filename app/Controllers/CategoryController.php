<?php
namespace App\Controllers;
use App\Models\CategoryModel;
use Override;

class CategoryController extends BaseCrudController{
    protected string $resource = 'categories';
    private CategoryModel $model;
    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $db=$dbConnection->connect();
        $this->model = new CategoryModel($db);
    }
    public function index(): void
    {
        $categories = $this->model->readAll()->fetchAll(\PDO::FETCH_ASSOC);

        $this->json([
            'message' => "List {$this->resource}",
            'data' => $categories,
        ]);
    }
    #[Override]
    public function store(): void
    {
        $payload = $this->requestData();
        $this->model->name = $payload['name'] ?? '';
        $this->model->description = $payload['description'] ?? '';
        $ok = $this->model->create();
        $this->json([
            'message' => $ok ? "Create {$this->resource} success" : "Create {$this->resource} failed",
            'data' => $payload,
        ], $ok ? 201 : 400);
    }
    public function show(int $id = 0):void{
        $category = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if($category){
            $this->json([
                'message' => "Show {$this->resource}",
                'data' => $category,
            ]);
        }else{
            $this->json([
                'message' => "Category not found",
            ], 404);
        }
    }
    public function update(int $id = 0): void
    {
        $payload = $this->requestData();
        $this->model->name = $payload['name'] ?? '';
        $this->model->description = $payload['description'] ?? '';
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
        $categories = $this->model->readByName($query)->fetchAll();

        $this->json([
            'message' => "Search {$this->resource} by name: $query",
            'data' => $categories,
        ]);
    }
   
}