<?php require ROOT_PATH . '/app/Views/layouts/store_header.php'; ?>

<style>
    .cart-container {
        background: var(--card-bg);
        border-radius: 24px;
        padding: 40px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
    }

    h1 {
        font-size: 32px;
        font-weight: 300;
        margin-bottom: 30px;
        color: var(--text-color);
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border);
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cart-table th {
        text-align: left;
        color: #7A756D;
        font-weight: 500;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--border);
    }

    .cart-table td {
        padding: 20px 0;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }

    .cart-item-info {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .cart-item-img {
        width: 80px;
        height: 80px;
        background: #F0EFEB;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .cart-item-img img {
        max-width: 80%;
        max-height: 80%;
        object-fit: contain;
    }

    .cart-item-name {
        font-size: 18px;
        font-weight: 500;
        text-decoration: none;
        color: var(--text-color);
    }

    .cart-item-name:hover {
        color: var(--primary);
    }

    .cart-summary {
        margin-top: 40px;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        width: 300px;
        margin-bottom: 15px;
        font-size: 18px;
    }

    .summary-total {
        font-size: 24px;
        font-weight: 500;
        color: var(--text-color);
        padding-top: 15px;
        border-top: 1px solid var(--border);
        margin-bottom: 30px;
    }

    .checkout-btn {
        background: var(--text-color);
        color: #fff;
        padding: 16px 40px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 18px;
        font-weight: 500;
        transition: var(--transition);
        display: inline-block;
        text-align: center;
    }

    .checkout-btn:hover {
        background: #232220;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>

<div class="cart-container">
    <h1>Giỏ hàng của bạn</h1>

    <?php if (empty($cartItems)): ?>
        <div style="text-align: center; padding: 60px 0;">
            <p style="color: #7A756D; font-size: 18px; margin-bottom: 20px;">Giỏ hàng trống.</p>
            <a href="?controller=store&action=index" class="btn">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th style="text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td>
                            <div class="cart-item-info">
                                <div class="cart-item-img">
                                    <img src="<?= htmlspecialchars((string)$item['product']['image_url']) ?: 'https://images.unsplash.com/photo-1599839619722-39751411ea63?q=80&w=200&auto=format&fit=crop' ?>" alt="">
                                </div>
                                <a href="?controller=store&action=show&id=<?= $item['product']['id'] ?>" class="cart-item-name">
                                    <?= htmlspecialchars((string)$item['product']['name']) ?>
                                </a>
                            </div>
                        </td>
                        <td style="font-size: 16px;"><?= number_format($item['product']['price'], 0, ',', '.') ?>đ</td>
                        <td style="font-size: 16px; font-weight: 500;"><?= $item['quantity'] ?></td>
                        <td style="font-size: 18px; font-weight: 500;"><?= number_format($item['subtotal'], 0, ',', '.') ?>đ</td>
                        <td style="text-align: right;">
                            <a href="?controller=store&action=remove_from_cart&id=<?= $item['product']['id'] ?>" style="color: #dc2626; text-decoration: none; font-size: 14px; padding: 6px 12px; background: #FDEDED; border-radius: 6px; transition: all 0.2s;">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <div class="summary-row">
                <span style="color: #7A756D;">Tạm tính:</span>
                <span><?= number_format($total, 0, ',', '.') ?>đ</span>
            </div>
            <div class="summary-row summary-total">
                <span>Tổng cộng:</span>
                <span><?= number_format($total, 0, ',', '.') ?>đ</span>
            </div>
            <a href="?controller=dashboard&action=index" class="checkout-btn">Tiến hành đặt hàng</a>
            <p style="color: #7A756D; font-size: 14px; margin-top: 15px; text-align: right; max-width: 300px;">
                * Quá trình đặt hàng thực tế hiện đang được quản lý trên Dashboard nội bộ.
            </p>
        </div>
    <?php endif; ?>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/store_footer.php'; ?>
