<?php require ROOT_PATH . '/app/Views/layouts/store_header.php'; ?>

<style>
    .cart-container {
        background: var(--card-bg);
        border-radius: 24px;
        padding: 34px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
    }

    .cart-title {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        align-items: flex-start;
        margin-bottom: 24px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--border);
    }

    .cart-title h1 {
        font-size: 34px;
        margin: 0;
    }

    .cart-title p {
        color: var(--muted);
        margin-top: 4px;
    }

    .cart-table-wrap {
        overflow-x: auto;
    }

    .cart-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
    }

    .cart-table th {
        text-align: left;
        color: var(--muted);
        font-weight: 800;
        padding: 12px 0;
        border-bottom: 1px solid var(--border);
        font-size: 13px;
        text-transform: uppercase;
    }

    .cart-table td {
        padding: 18px 0;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }

    .cart-item-info {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .cart-item-img {
        width: 86px;
        height: 86px;
        position: relative;
        background:
            radial-gradient(circle at 50% 76%, rgba(168,121,59,0.20), transparent 42%),
            linear-gradient(145deg, rgba(255,255,255,0.96), rgba(238,242,246,0.90));
        border: 1px solid rgba(255,255,255,0.86);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex: 0 0 auto;
        box-shadow: 0 14px 26px rgba(15,23,42,0.12);
        perspective: 700px;
    }

    .cart-item-img::after {
        content: "";
        position: absolute;
        left: 22%;
        right: 22%;
        bottom: 9px;
        height: 13px;
        border-radius: 50%;
        background: rgba(15,23,42,0.24);
        filter: blur(5px);
    }

    .cart-item-img img {
        position: relative;
        z-index: 1;
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        filter: drop-shadow(0 12px 10px rgba(15,23,42,0.22));
        transform: rotateY(-8deg) translateZ(24px);
    }

    .cart-item-name {
        font-size: 18px;
        font-weight: 900;
        text-decoration: none;
        color: var(--text-color);
    }

    .cart-item-name:hover {
        color: var(--primary);
    }

    .remove-link {
        color: #dc2626;
        text-decoration: none;
        font-size: 14px;
        font-weight: 800;
        padding: 8px 12px;
        background: #fff0ef;
        border: 1px solid #ffd0cc;
        border-radius: 8px;
    }

    .cart-summary {
        margin-top: 30px;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        width: min(360px, 100%);
        margin-bottom: 14px;
        font-size: 18px;
    }

    .summary-total {
        font-size: 25px;
        font-weight: 900;
        color: var(--text-color);
        padding-top: 14px;
        border-top: 1px solid var(--border);
        margin-bottom: 22px;
    }

    .empty-cart {
        text-align: center;
        padding: 68px 0;
    }

    .empty-cart img {
        width: 190px;
        height: 190px;
        object-fit: contain;
        margin-bottom: 18px;
        padding: 18px;
        border-radius: 28px;
        background:
            radial-gradient(circle at 50% 78%, rgba(168,121,59,0.20), transparent 46%),
            linear-gradient(145deg, rgba(255,255,255,0.96), rgba(238,242,246,0.90));
        box-shadow: 0 24px 46px rgba(15,23,42,0.13);
        filter: drop-shadow(0 20px 18px rgba(15,23,42,0.18));
        transform: rotateY(-9deg);
    }

    .empty-cart p {
        color: var(--muted);
        font-size: 18px;
        margin-bottom: 20px;
    }
</style>

<div class="cart-container">
    <div class="cart-title">
        <div>
            <h1>Giỏ hàng của bạn</h1>
            <p>Kiểm tra sản phẩm trước khi chuyển sang trang quản trị để tạo đơn.</p>
        </div>
        <a href="?controller=store&action=index#products" class="btn btn-outline">Mua thêm</a>
    </div>

    <?php if (empty($cartItems)): ?>
        <div class="empty-cart">
            <img src="https://images.pexels.com/photos/4355932/pexels-photo-4355932.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Giỏ hàng trống">
            <p>Giỏ hàng đang trống.</p>
            <a href="?controller=store&action=index#products" class="btn">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <div class="cart-table-wrap">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th style="text-align: right;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <?php $image = htmlspecialchars((string)($item['product']['image_url'] ?: 'https://images.pexels.com/photos/4389919/pexels-photo-4389919.jpeg?auto=compress&cs=tinysrgb&w=600')); ?>
                        <tr>
                            <td>
                                <div class="cart-item-info">
                                    <div class="cart-item-img">
                                        <img src="<?= $image ?>" alt="">
                                    </div>
                                    <a href="?controller=store&action=show&id=<?= (int)$item['product']['id'] ?>" class="cart-item-name">
                                        <?= htmlspecialchars((string)$item['product']['name']) ?>
                                    </a>
                                </div>
                            </td>
                            <td><strong><?= number_format((float)$item['product']['price'], 0, ',', '.') ?>đ</strong></td>
                            <td><?= (int)$item['quantity'] ?></td>
                            <td><strong><?= number_format((float)$item['subtotal'], 0, ',', '.') ?>đ</strong></td>
                            <td style="text-align: right;">
                                <a href="?controller=store&action=remove_from_cart&id=<?= (int)$item['product']['id'] ?>" class="remove-link">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <div class="summary-row">
                <span style="color: var(--muted);">Tạm tính:</span>
                <span><?= number_format((float)$total, 0, ',', '.') ?>đ</span>
            </div>
            <div class="summary-row summary-total">
                <span>Tổng cộng:</span>
                <span><?= number_format((float)$total, 0, ',', '.') ?>đ</span>
            </div>
            <a href="?controller=store&action=checkout" class="btn">Thanh toán</a>
            <p style="color: var(--muted); font-size: 14px; margin-top: 12px; text-align: right; max-width: 360px;">
                Điền thông tin nhận hàng và chọn phương thức thanh toán ở bước tiếp theo.
            </p>
        </div>
    <?php endif; ?>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/store_footer.php'; ?>
