<?php

namespace App\Controllers;
use App\Models\CustomerModel;
use App\Models\InventoryTransactionModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;

class StoreController extends BaseCrudController
{
    protected string $resource = 'store';
    protected array $publicActions = ['index', 'show', 'cart', 'add_to_cart', 'remove_from_cart', 'checkout', 'place_order', 'order_success'];
    protected array $permissionMap = [];
    
    private ProductModel $productModel;
    private OrderModel $orderModel;
    private OrderItemModel $orderItemModel;
    private CustomerModel $customerModel;
    private InventoryTransactionModel $inventoryModel;
    private \PDO $db;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $this->db = $dbConnection->connect();
        $this->productModel = new ProductModel($this->db);
        $this->orderModel = new OrderModel($this->db);
        $this->orderItemModel = new OrderItemModel($this->db);
        $this->customerModel = new CustomerModel($this->db);
        $this->inventoryModel = new InventoryTransactionModel($this->db);
    }

    public function index(): void
    {
        $keyword = trim((string)($_GET['keyword'] ?? ''));
        if ($keyword !== '') {
            $products = $this->productModel->searchByKeyword($keyword, 'selling')->fetchAll(\PDO::FETCH_ASSOC);
        } else {
            $products = $this->productModel->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        }

        $this->render($this->resource . '/index', [
            'products' => $products,
            'keyword' => $keyword,
        ]);
    }

    public function show(int $id = 0): void
    {
        $product = $this->productModel->readById($id)->fetch(\PDO::FETCH_ASSOC);
        if (!$product) {
            $this->setFlash('error', 'Sản phẩm không tồn tại.');
            $this->redirect('?controller=store&action=index');
            return;
        }
        $this->render($this->resource . '/show', ['product' => $product]);
    }

    public function cart(): void
    {
        [$cartItems, $total] = $this->buildCartItems();

        $this->render($this->resource . '/cart', [
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }

    public function add_to_cart(): void
    {
        $payload = $this->requestData();
        $productId = (int)($payload['product_id'] ?? 0);
        $quantity = (int)($payload['quantity'] ?? 1);
        
        if ($productId > 0 && $quantity > 0) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId] += $quantity;
            } else {
                $_SESSION['cart'][$productId] = $quantity;
            }
            $this->setFlash('success', 'Đã thêm sản phẩm vào giỏ hàng.');
        } else {
            $this->setFlash('error', 'Lỗi khi thêm sản phẩm.');
        }
        $this->redirect('?controller=store&action=cart');
    }

    public function remove_from_cart(int $id = 0): void
    {
        if ($id > 0 && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            $this->setFlash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }
        $this->redirect('?controller=store&action=cart');
    }

    public function checkout(): void
    {
        [$cartItems, $total] = $this->buildCartItems();
        if (empty($cartItems)) {
            $this->setFlash('error', 'Giỏ hàng đang trống, vui lòng chọn sản phẩm trước khi thanh toán.');
            $this->redirect('?controller=store&action=index#products');
        }

        $this->render($this->resource . '/checkout', [
            'cartItems' => $cartItems,
            'total' => $total,
            'currentUser' => $_SESSION['auth_user'] ?? null,
        ]);
    }

    public function place_order(): void
    {
        [$cartItems, $total] = $this->buildCartItems();
        if (empty($cartItems)) {
            $this->setFlash('error', 'Giỏ hàng đang trống, không thể thanh toán.');
            $this->redirect('?controller=store&action=index#products');
        }

        $payload = $this->requestData();
        $fullName = trim((string)($payload['full_name'] ?? ''));
        $phone = trim((string)($payload['phone'] ?? ''));
        $email = trim((string)($payload['email'] ?? ''));
        $address = trim((string)($payload['address'] ?? ''));
        $paymentMethod = trim((string)($payload['payment_method'] ?? 'cash'));
        $note = trim((string)($payload['note'] ?? ''));

        if ($fullName === '' || $phone === '' || $email === '' || $address === '') {
            $this->setFlash('error', 'Vui lòng nhập đầy đủ họ tên, số điện thoại, email và địa chỉ nhận hàng.');
            $this->redirect('?controller=store&action=checkout');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Email không hợp lệ.');
            $this->redirect('?controller=store&action=checkout');
        }

        if (!in_array($paymentMethod, ['cash', 'bank_transfer', 'card', 'e_wallet'], true)) {
            $this->setFlash('error', 'Phương thức thanh toán không hợp lệ.');
            $this->redirect('?controller=store&action=checkout');
        }

        $normalizedItems = [];
        foreach ($cartItems as $item) {
            $product = $item['product'];
            if ((int)$product['stock_qty'] < (int)$item['quantity']) {
                $this->setFlash('error', 'Sản phẩm "' . $product['name'] . '" không đủ tồn kho.');
                $this->redirect('?controller=store&action=cart');
            }

            $normalizedItems[] = [
                'product_id' => (int)$product['id'],
                'quantity' => (int)$item['quantity'],
                'unit_price' => (float)$product['price'],
                'discount_amount' => 0,
                'line_total' => (float)$item['subtotal'],
            ];
        }

        $createdBy = (int)($_SESSION['auth_user']['id'] ?? 1);
        $orderCode = $this->generateStoreOrderCode();
        $shippingNote = "Khách đặt hàng từ cửa hàng\nĐịa chỉ: {$address}";
        if ($note !== '') {
            $shippingNote .= "\nGhi chú: {$note}";
        }

        try {
            $this->db->beginTransaction();

            $customerId = $this->findOrCreateCustomer($fullName, $phone, $email, $address);

            $this->orderModel->order_code = $orderCode;
            $this->orderModel->customer_id = $customerId;
            $this->orderModel->created_by = $createdBy;
            $this->orderModel->order_date = date('Y-m-d H:i:s');
            $this->orderModel->status = 'pending';
            $this->orderModel->subtotal = $total;
            $this->orderModel->discount_amount = 0;
            $this->orderModel->total_amount = $total;
            $this->orderModel->payment_method = $paymentMethod;
            $this->orderModel->payment_status = 'unpaid';
            $this->orderModel->note = $shippingNote;

            if (!$this->orderModel->create()) {
                throw new \RuntimeException('Tạo đơn hàng thất bại.');
            }

            $orderId = $this->orderModel->getLastInsertId();
            if (!$this->orderItemModel->createMany($orderId, $normalizedItems)) {
                throw new \RuntimeException('Tạo chi tiết đơn hàng thất bại.');
            }

            foreach ($normalizedItems as $item) {
                if (!$this->productModel->decreaseStock($item['product_id'], $item['quantity'])) {
                    throw new \RuntimeException('Sản phẩm không đủ tồn kho.');
                }

                if (!$this->inventoryModel->create($item['product_id'], 'export', $item['quantity'], $createdBy, 'order', $orderId, 'Xuất kho theo đơn ' . $orderCode)) {
                    throw new \RuntimeException('Ghi nhận xuất kho thất bại.');
                }
            }

            $this->db->commit();
            $_SESSION['cart'] = [];
            $_SESSION['last_order_id'] = $orderId;
            $this->redirect('?controller=store&action=order_success&id=' . $orderId);
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $this->setFlash('error', $e->getMessage());
            $this->redirect('?controller=store&action=checkout');
        }
    }

    public function order_success(int $id = 0): void
    {
        $orderId = $id > 0 ? $id : (int)($_SESSION['last_order_id'] ?? 0);
        $order = $orderId > 0 ? $this->orderModel->readById($orderId)->fetch(\PDO::FETCH_ASSOC) : null;
        if (!$order) {
            $this->setFlash('error', 'Không tìm thấy đơn hàng.');
            $this->redirect('?controller=store&action=index');
        }

        $orderItems = $this->orderItemModel->readByOrderId($orderId)->fetchAll(\PDO::FETCH_ASSOC);
        $productsById = [];
        foreach ($this->productModel->readAll()->fetchAll(\PDO::FETCH_ASSOC) as $product) {
            $productsById[(int)$product['id']] = $product;
        }

        $this->render($this->resource . '/order_success', [
            'order' => $order,
            'orderItems' => $orderItems,
            'productsById' => $productsById,
        ]);
    }

    private function buildCartItems(): array
    {
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $total = 0.0;

        foreach ($cart as $productId => $quantity) {
            $product = $this->productModel->readById((int)$productId)->fetch(\PDO::FETCH_ASSOC);
            if (!$product) {
                continue;
            }

            $quantity = max(1, (int)$quantity);
            $subtotal = (float)$product['price'] * $quantity;
            $total += $subtotal;
            $cartItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        return [$cartItems, $total];
    }

    private function findOrCreateCustomer(string $fullName, string $phone, string $email, string $address): int
    {
        $stmt = $this->db->prepare('SELECT id FROM customers WHERE email = :email LIMIT 1');
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        $existingId = $stmt->fetchColumn();
        if ($existingId) {
            $update = $this->db->prepare('UPDATE customers SET full_name = :full_name, phone = :phone, address = :address WHERE id = :id');
            $update->bindValue(':full_name', $fullName);
            $update->bindValue(':phone', $phone);
            $update->bindValue(':address', $address);
            $update->bindValue(':id', (int)$existingId, \PDO::PARAM_INT);
            $update->execute();
            return (int)$existingId;
        }

        $this->customerModel->full_name = $fullName;
        $this->customerModel->phone = $phone;
        $this->customerModel->email = $email;
        $this->customerModel->address = $address;
        if (!$this->customerModel->create()) {
            throw new \RuntimeException('Lưu thông tin khách hàng thất bại.');
        }

        return (int)$this->db->lastInsertId();
    }

    private function generateStoreOrderCode(): string
    {
        do {
            $code = 'WEB-' . date('YmdHis') . '-' . random_int(100, 999);
        } while ($this->orderModel->readByOrderCode($code)->fetch(\PDO::FETCH_ASSOC));

        return $code;
    }
}
