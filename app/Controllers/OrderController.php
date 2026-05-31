<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\InventoryTransactionModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;

class OrderController extends BaseCrudController
{
    protected string $resource = 'orders';
    protected array $publicActions = [];
    protected array $permissionMap = [
        'index' => 'order.view',
        'show' => 'order.view',
        'store' => 'order.create',
        'update' => 'order.update',
        'destroy' => 'order.cancel',
    ];

    private OrderModel $model;
    private OrderItemModel $orderItemModel;
    private ProductModel $productModel;
    private CustomerModel $customerModel;
    private InventoryTransactionModel $inventoryModel;
    private \PDO $db;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $this->db = $dbConnection->connect();
        $this->model = new OrderModel($this->db);
        $this->orderItemModel = new OrderItemModel($this->db);
        $this->productModel = new ProductModel($this->db);
        $this->customerModel = new CustomerModel($this->db);
        $this->inventoryModel = new InventoryTransactionModel($this->db);
    }

    public function index(): void
    {
        $orders = $this->model->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        $this->render($this->resource . '/index', ['items' => $orders]);
    }

    public function show(int $id = 0): void
    {
        $order = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$order) {
            $this->setFlash('error', 'Không tìm thấy đơn hàng');
            $this->redirect('?controller=order&action=index');
        }

        $orderItems = $this->orderItemModel->readByOrderId($id)->fetchAll(\PDO::FETCH_ASSOC);
        $productsById = [];
        foreach ($this->productModel->readAll()->fetchAll(\PDO::FETCH_ASSOC) as $product) {
            $productsById[(int)$product['id']] = $product;
        }

        $this->render($this->resource . '/show', [
            'item' => $order,
            'orderItems' => $orderItems,
            'productsById' => $productsById,
        ]);
    }

    public function create(): void
    {
        $customers = $this->customerModel->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        $products = $this->productModel->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        $this->render($this->resource . '/create', [
            'customers' => $customers,
            'products' => $products,
        ]);
    }

    public function edit(int $id = 0): void
    {
        $order = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$order) {
            $this->setFlash('error', 'Không tìm thấy đơn hàng');
            $this->redirect('?controller=order&action=index');
        }

        $customers = $this->customerModel->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        $this->render($this->resource . '/edit', [
            'item' => $order,
            'customers' => $customers,
        ]);
    }

    public function delete(int $id = 0): void
    {
        $order = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$order) {
            $this->setFlash('error', 'Không tìm thấy đơn hàng');
            $this->redirect('?controller=order&action=index');
        }

        $this->render($this->resource . '/delete', ['item' => $order]);
    }

    public function store(): void
    {
        $payload = $this->requestData();
        $items = $payload['items'] ?? [];

        if (!is_array($items) || count($items) === 0) {
            $this->setFlash('error', 'Vui lòng chọn ít nhất một sản phẩm');
            $this->redirect('?controller=order&action=create');
        }

        $normalizedItems = [];
        $subtotal = 0.0;
        foreach ($items as $item) {
            $productId = (int)($item['product_id'] ?? 0);
            $quantity = (int)($item['quantity'] ?? 0);
            $unitPrice = (float)($item['unit_price'] ?? 0);
            $discountAmount = (float)($item['discount_amount'] ?? 0);

            if ($productId <= 0 || $quantity <= 0 || $unitPrice < 0 || $discountAmount < 0) {
                $this->setFlash('error', 'Thông tin sản phẩm trong đơn không hợp lệ');
                $this->redirect('?controller=order&action=create');
            }

            $lineTotal = ($quantity * $unitPrice) - $discountAmount;
            if ($lineTotal < 0) {
                $this->setFlash('error', 'Thành tiền không được âm');
                $this->redirect('?controller=order&action=create');
            }

            $subtotal += $lineTotal;
            $normalizedItems[] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'discount_amount' => $discountAmount,
                'line_total' => $lineTotal,
            ];
        }

        $orderDiscount = (float)($payload['discount_amount'] ?? 0);
        $totalAmount = $subtotal - $orderDiscount;
        if ($totalAmount < 0) {
            $this->setFlash('error', 'Tổng tiền không được âm');
            $this->redirect('?controller=order&action=create');
        }

        $this->model->order_code = trim((string)($payload['order_code'] ?? '')) ?: $this->generateOrderCode();
        $this->model->customer_id = isset($payload['customer_id']) && $payload['customer_id'] !== '' ? (int)$payload['customer_id'] : null;
        $this->model->created_by = (int)($_SESSION['auth_user']['id'] ?? 1);
        $this->model->order_date = trim((string)($payload['order_date'] ?? date('Y-m-d H:i:s')));
        $this->model->status = trim((string)($payload['status'] ?? 'pending'));
        $this->model->subtotal = $subtotal;
        $this->model->discount_amount = $orderDiscount;
        $this->model->total_amount = $totalAmount;
        $this->model->payment_method = trim((string)($payload['payment_method'] ?? 'cash'));
        $this->model->payment_status = trim((string)($payload['payment_status'] ?? 'unpaid'));
        $this->model->note = trim((string)($payload['note'] ?? ''));

        if (!$this->validateOrderEnums($this->model->status, $this->model->payment_method, $this->model->payment_status, '?controller=order&action=create')) {
            return;
        }

        if ($this->model->readByOrderCode($this->model->order_code)->fetch(\PDO::FETCH_ASSOC)) {
            $this->setFlash('error', 'Mã đơn hàng đã tồn tại');
            $this->redirect('?controller=order&action=create');
        }

        try {
            $this->db->beginTransaction();

            if (!$this->model->create()) {
                throw new \RuntimeException('Tạo đơn hàng thất bại');
            }

            $orderId = $this->model->getLastInsertId();
            if (!$this->orderItemModel->createMany($orderId, $normalizedItems)) {
                throw new \RuntimeException('Tạo chi tiết đơn hàng thất bại');
            }

            foreach ($normalizedItems as $item) {
                if (!$this->productModel->decreaseStock($item['product_id'], $item['quantity'])) {
                    throw new \RuntimeException('Sản phẩm không đủ tồn kho hoặc không tồn tại');
                }

                if (!$this->inventoryModel->create($item['product_id'], 'export', $item['quantity'], $this->model->created_by, 'order', $orderId, 'Xuất kho theo đơn ' . $this->model->order_code)) {
                    throw new \RuntimeException('Ghi nhận xuất kho thất bại');
                }
            }

            $this->db->commit();
            $this->setFlash('success', 'Tạo đơn hàng thành công');
            $this->redirect('?controller=order&action=index');
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $this->setFlash('error', $e->getMessage());
            $this->redirect('?controller=order&action=create');
        }
    }

    public function update(int $id = 0): void
    {
        $order = $this->model->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$order) {
            $this->setFlash('error', 'Không tìm thấy đơn hàng');
            $this->redirect('?controller=order&action=index');
        }

        $payload = $this->requestData();
        $newStatus = trim((string)($payload['status'] ?? $order['status']));
        $paymentMethod = trim((string)($payload['payment_method'] ?? $order['payment_method']));
        $paymentStatus = trim((string)($payload['payment_status'] ?? $order['payment_status']));

        if (!$this->validateOrderEnums($newStatus, $paymentMethod, $paymentStatus, '?controller=order&action=edit&id=' . $id)) {
            return;
        }

        $this->model->customer_id = array_key_exists('customer_id', $payload) && $payload['customer_id'] !== '' ? (int)$payload['customer_id'] : $order['customer_id'];
        $this->model->status = $newStatus;
        $this->model->discount_amount = (float)($payload['discount_amount'] ?? $order['discount_amount']);
        $this->model->payment_method = $paymentMethod;
        $this->model->payment_status = $paymentStatus;
        $this->model->note = trim((string)($payload['note'] ?? $order['note']));

        try {
            $this->db->beginTransaction();
            if (!$this->model->update($id)) {
                throw new \RuntimeException('Cập nhật đơn hàng thất bại');
            }

            if ((string)$order['status'] !== 'cancelled' && $newStatus === 'cancelled') {
                $items = $this->orderItemModel->readByOrderId($id)->fetchAll(\PDO::FETCH_ASSOC);
                foreach ($items as $item) {
                    if (!$this->productModel->increaseStock((int)$item['product_id'], (int)$item['quantity'])) {
                        throw new \RuntimeException('Hoàn kho thất bại khi hủy đơn');
                    }
                    if (!$this->inventoryModel->create((int)$item['product_id'], 'import', (int)$item['quantity'], (int)$order['created_by'], 'order', $id, 'Hoàn kho do hủy đơn ' . $order['order_code'])) {
                        throw new \RuntimeException('Ghi nhận nhập kho thất bại');
                    }
                }
            }

            $this->db->commit();
            $this->setFlash('success', 'Cập nhật đơn hàng thành công');
            $this->redirect('?controller=order&action=index');
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $this->setFlash('error', $e->getMessage());
            $this->redirect('?controller=order&action=edit&id=' . $id);
        }
    }

    public function destroy(int $id = 0): void
    {
        $ok = $this->model->delete($id);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Xóa đơn hàng thành công' : 'Xóa đơn hàng thất bại');
        $this->redirect('?controller=order&action=index');
    }

    private function validateOrderEnums(string $status, string $paymentMethod, string $paymentStatus, string $redirectUrl): bool
    {
        if (!in_array($status, ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'], true)) {
            $this->setFlash('error', 'Trạng thái đơn hàng không hợp lệ');
            $this->redirect($redirectUrl);
            return false;
        }
        if (!in_array($paymentMethod, ['cash', 'bank_transfer', 'card', 'e_wallet'], true)) {
            $this->setFlash('error', 'Phương thức thanh toán không hợp lệ');
            $this->redirect($redirectUrl);
            return false;
        }
        if (!in_array($paymentStatus, ['unpaid', 'paid', 'refunded'], true)) {
            $this->setFlash('error', 'Trạng thái thanh toán không hợp lệ');
            $this->redirect($redirectUrl);
            return false;
        }

        return true;
    }

    private function generateOrderCode(): string
    {
        return 'DH-' . date('YmdHis') . '-' . random_int(100, 999);
    }
}
