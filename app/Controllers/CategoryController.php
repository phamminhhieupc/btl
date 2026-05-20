<?php
namespace App\Controllers;
use App\Models\CategoryModel;
use Override;

class CategoryController extends BaseCrudController{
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
        $db=$dbConnection->connect();
        $this->model = new CategoryModel($db);
    }
    public function index(): void
    {
        $categories = $this->model->readAll()->fetchAll(\PDO::FETCH_ASSOC);

        $this->render($this->resource . '/index', [
            'items' => $categories,
        ]);
    }
    #[Override]
    public function store(): void
    {
        $payload = $this->requestData();
        $this->model->name = $payload['name'] ?? '';
        $this->model->description = $payload['description'] ?? '';
        $ok = $this->model->create();
        if ($ok) {
            $this->setFlash('success', "Create category success");
            $this->redirect('?controller=category&action=index');
        } else {
            $this->setFlash('error', "Create category failed");
            $this->redirect('?controller=category&action=create');
        }
    }
    public function show(int $id = 0):void{
        $category = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if($category){
            $this->render($this->resource . '/show', [
                'item' => $category,
            ]);
        }else{
            $this->setFlash('error', 'Category not found');
            $this->redirect('?controller=category&action=index');
        }
    }
    public function update(int $id = 0): void
    {
        $payload = $this->requestData();
        $this->model->name = $payload['name'] ?? '';
        $this->model->description = $payload['description'] ?? '';
        $ok = $this->model->update($id);
        if ($ok) {
            $this->setFlash('success', "Update category success");
            $this->redirect('?controller=category&action=edit&id=' . $id);
        } else {
            $this->setFlash('error', "Update category failed");
            $this->redirect('?controller=category&action=edit&id=' . $id);
        }
    }
    public function delete(int $id = 0): void
    {
        $category = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if ($category) {
            $this->render($this->resource . '/delete', ['item' => $category]);
        } else {
            $this->setFlash('error', 'Category not found');
            $this->redirect('?controller=category&action=index');
        }
    }
    public function destroy(int $id = 0): void
    {
        $ok = $this->model->delete($id);
        if ($ok) {
            $this->setFlash('success', "Delete category success");
        } else {
            $this->setFlash('error', "Delete category failed");
        }
        $this->redirect('?controller=category&action=index');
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
