<?php

namespace App\Controllers;
use App\Models\CustomerModel;

class CustomerController extends BaseCrudController
{
    protected string $resource = 'customers';
    protected array $publicActions = [];
    protected array $permissionMap = [
        'index' => 'customer.view',
        'show' => 'customer.view',
        'search' => 'customer.view',
        'store' => 'customer.create',
        'update' => 'customer.create',
        'destroy' => 'customer.create',
        'existsByEmail' => 'customer.view',
        'existsByPhone' => 'customer.view',
    ];
    private CustomerModel $model;
    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $db=$dbConnection->connect();
        $this->model = new CustomerModel($db);
    }
    public function index(): void
    {
        $customers = $this->model->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        $this->render($this->resource . '/index', [
            'items' => $customers,
        ]);
    }
    public function show(int $id = 0):void{
        $customer = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if($customer){
            $this->render($this->resource . '/show', [
                'item' => $customer,
            ]);
        }else{
            $this->setFlash('error', 'Không tìm thấy khách hàng');
            $this->redirect('?controller=customer&action=index');
        }
    }
    public function edit(int $id = 0): void
    {
        $customer = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if ($customer) {
            $this->render($this->resource . '/edit', ['item' => $customer]);
        } else {
            $this->setFlash('error', 'Không tìm thấy khách hàng');
            $this->redirect('?controller=customer&action=index');
        }
    }
    public function delete(int $id = 0): void
    {
        $customer = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if ($customer) {
            $this->render($this->resource . '/delete', ['item' => $customer]);
        } else {
            $this->setFlash('error', 'Không tìm thấy khách hàng');
            $this->redirect('?controller=customer&action=index');
        }
    }
    public function store(): void
    {
        $payload = $this->requestData();
        $fullName = trim((string)($payload['full_name'] ?? ''));
        $phone = trim((string)($payload['phone'] ?? ''));
        $email = trim((string)($payload['email'] ?? ''));
        $address = trim((string)($payload['address'] ?? ''));

        if ($fullName === '' || $phone === '') {
            $this->setFlash('error', 'Họ tên và số điện thoại là bắt buộc');
            $this->redirect('?controller=customer&action=create');
            return;
        }

        if ($this->model->existsByPhone($phone)) {
            $this->setFlash('error', 'Số điện thoại đã tồn tại');
            $this->redirect('?controller=customer&action=create');
            return;
        }

        if ($email !== '' && $this->model->existsByEmail($email)) {
            $this->setFlash('error', 'Email đã tồn tại');
            $this->redirect('?controller=customer&action=create');
            return;
        }

        $this->model->full_name = $fullName;
        $this->model->phone = $phone;
        $this->model->email = $email;
        $this->model->address = $address;
        $ok = $this->model->create();
        
        if ($ok) {
            $this->setFlash('success', 'Thêm khách hàng thành công');
            $this->redirect('?controller=customer&action=index');
        } else {
            $this->setFlash('error', 'Thêm khách hàng thất bại');
            $this->redirect('?controller=' . $this->resource . '&action=create');
        }
    }
    public function update(int $id = 0): void
    {
        $customer = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$customer) {
            $this->setFlash('error', 'Không tìm thấy khách hàng');
            $this->redirect('?controller=' . $this->resource . '&action=index');
            return;
        }

        $payload = $this->requestData();
        $fullName = trim((string)($payload['full_name'] ?? $customer['full_name']));
        $phone = trim((string)($payload['phone'] ?? $customer['phone']));
        $email = trim((string)($payload['email'] ?? $customer['email']));
        $address = trim((string)($payload['address'] ?? $customer['address']));

        if ($fullName === '' || $phone === '') {
            $this->setFlash('error', 'Họ tên và số điện thoại là bắt buộc');
            $this->redirect('?controller=' . $this->resource . '&action=edit&id=' . $id);
            return;
        }

        if ($this->model->existsByPhone($phone)) {
            $phoneOwner = $this->model->readByPhone($phone)->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($phoneOwner as $c) {
                if ((int)$c['id'] !== $id && $c['phone'] === $phone) {
                    $this->setFlash('error', 'Số điện thoại đã tồn tại');
                    $this->redirect('?controller=' . $this->resource . '&action=edit&id=' . $id);
                    return;
                }
            }
        }

        if ($email !== '' && $this->model->existsByEmail($email)) {
            $emailOwner = $this->model->readByEmail($email)->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($emailOwner as $c) {
                if ((int)$c['id'] !== $id && $c['email'] === $email) {
                    $this->setFlash('error', 'Email đã tồn tại');
                    $this->redirect('?controller=' . $this->resource . '&action=edit&id=' . $id);
                    return;
                }
            }
        }

        $this->model->full_name = $fullName;
        $this->model->phone = $phone;
        $this->model->email = $email;
        $this->model->address = $address;
        $ok = $this->model->update($id);
        
        if ($ok) {
            $this->setFlash('success', 'Cập nhật khách hàng thành công');
            $this->redirect('?controller=' . $this->resource . '&action=index');
        } else {
            $this->setFlash('error', 'Cập nhật khách hàng thất bại');
            $this->redirect('?controller=' . $this->resource . '&action=edit&id=' . $id);
        }
    }
    public function destroy(int $id = 0): void
    {
        $ok = $this->model->delete($id);
        if ($ok) {
            $this->setFlash('success', 'Xóa khách hàng thành công');
        } else {
            $this->setFlash('error', 'Xóa khách hàng thất bại');
        }
        $this->redirect('?controller=customer&action=index');
    }
    public function search(): void
    {
        $query = $_GET ?? [];
        $full_name = $query['full_name'] ?? '';
        $email = $query['email'] ?? '';
        $phone = $query['phone'] ?? '';
        if($full_name){
            $customers = $this->model->readByName($full_name)->fetchAll(\PDO::FETCH_ASSOC);
        }elseif($email){
            $customers = $this->model->readByEmail($email)->fetchAll(\PDO::FETCH_ASSOC);
        }elseif($phone){
            $customers = $this->model->readByPhone($phone)->fetchAll(\PDO::FETCH_ASSOC);
        }else{
            $customers = [];
        }
        $this->json([
            'message' => "Search {$this->resource}",
            'data' => $customers,
        ]);
    }
    public function existsByEmail(): void
    {
        $query = $_GET ?? [];
        $email = $query['email'] ?? '';
        if($email){
            $exists = $this->model->existsByEmail($email);
            $this->json([
                'message' => "Check email exists",
                'data' => ['exists' => $exists],
            ]);
        }else{
            $this->json([
                'message' => "Email is required",
            ], 400);
        }
    }
    public function existsByPhone(): void
    {
        $query = $_GET ?? [];
        $phone = $query['phone'] ?? '';
        if($phone){
            $exists = $this->model->existsByPhone($phone);
            $this->json([
                'message' => "Check phone exists",
                'data' => ['exists' => $exists],
            ]);
        }else{
            $this->json([
                'message' => "Phone is required",
            ], 400);    
        }
    }
}
