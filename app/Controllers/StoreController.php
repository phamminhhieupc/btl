<?php

namespace App\Controllers;
use App\Models\ProductModel;

class StoreController extends BaseCrudController
{
    protected string $resource = 'store';
    protected array $publicActions = ['index', 'show', 'cart', 'add_to_cart', 'remove_from_cart'];
    protected array $permissionMap = [];
    
    private ProductModel $productModel;
    private \PDO $db;

    public function __construct()
    {
        $dbConnection = new \DatabaseConnection();
        $this->db = $dbConnection->connect();
        $this->productModel = new ProductModel($this->db);
    }

    public function index(): void
    {
        // For storefront we typically want only selling products, but readAll is fine for now
        $products = $this->productModel->readAll()->fetchAll(\PDO::FETCH_ASSOC);
        $this->render($this->resource . '/index', ['products' => $products]);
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
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $productId => $quantity) {
            $product = $this->productModel->readById($productId)->fetch(\PDO::FETCH_ASSOC);
            if ($product) {
                $subtotal = $product['price'] * $quantity;
                $total += $subtotal;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ];
            }
        }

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
}
