<?php require ROOT_PATH . '/app/Views/layouts/store_header.php'; ?>

<?php
    $currentUser = $currentUser ?? null;
    $prefillName = (string)($currentUser['full_name'] ?? '');
    $prefillEmail = (string)($currentUser['email'] ?? '');
?>

<style>
    .checkout-page {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 420px;
        gap: 24px;
        align-items: start;
    }

    .checkout-card {
        background: rgba(255,255,255,0.92);
        border: 1px solid rgba(255,255,255,0.9);
        border-radius: 24px;
        padding: 28px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.10);
    }

    .checkout-card h1,
    .checkout-card h2 {
        margin: 0 0 8px;
        letter-spacing: -0.03em;
    }

    .checkout-card h1 { font-size: clamp(34px, 4vw, 50px); }
    .checkout-card h2 { font-size: 26px; }

    .checkout-card p {
        color: var(--muted);
        margin: 0 0 22px;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .field-full { grid-column: 1 / -1; }

    .checkout-card label {
        display: block;
        margin-bottom: 7px;
        font-size: 14px;
        font-weight: 900;
    }

    .checkout-card input,
    .checkout-card select,
    .checkout-card textarea {
        width: 100%;
        min-height: 48px;
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 12px 14px;
        font: inherit;
        outline: none;
        background: #fff;
    }

    .checkout-card textarea {
        min-height: 96px;
        resize: vertical;
    }

    .checkout-card input:focus,
    .checkout-card select:focus,
    .checkout-card textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(168, 121, 59, 0.14);
    }

    .summary-list {
        display: grid;
        gap: 14px;
        margin-top: 18px;
    }

    .summary-item {
        display: grid;
        grid-template-columns: 76px minmax(0, 1fr);
        gap: 12px;
        align-items: center;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--border);
    }

    .summary-item img {
        width: 76px;
        height: 76px;
        object-fit: cover;
        border-radius: 14px;
        box-shadow: 0 12px 24px rgba(15,23,42,0.12);
    }

    .summary-item strong {
        display: block;
        line-height: 1.25;
    }

    .summary-item span {
        color: var(--muted);
        font-size: 13px;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid var(--border);
        font-size: 26px;
        font-weight: 900;
    }

    .checkout-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 22px;
    }

    @media (max-width: 980px) {
        .checkout-page { grid-template-columns: 1fr; }
    }

    @media (max-width: 640px) {
        .checkout-grid { grid-template-columns: 1fr; }
        .checkout-card { padding: 20px; }
    }
</style>

<div class="checkout-page">
    <section class="checkout-card">
        <h1>Thanh toán</h1>
        <p>Nhập thông tin nhận hàng. Sau khi đặt hàng, đơn sẽ được lưu vào hệ thống admin để xử lý.</p>

        <form method="post" action="?controller=store&action=place_order">
            <div class="checkout-grid">
                <div>
                    <label>Họ và tên</label>
                    <input type="text" name="full_name" required value="<?= htmlspecialchars($prefillName) ?>" placeholder="Nguyễn Văn A">
                </div>
                <div>
                    <label>Số điện thoại</label>
                    <input type="text" name="phone" required placeholder="0901234567">
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" required value="<?= htmlspecialchars($prefillEmail) ?>" placeholder="khach@example.com">
                </div>
                <div>
                    <label>Phương thức thanh toán</label>
                    <select name="payment_method" required>
                        <option value="cash">Thanh toán khi nhận hàng</option>
                        <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                        <option value="card">Thẻ ngân hàng</option>
                        <option value="e_wallet">Ví điện tử</option>
                    </select>
                </div>
                <div class="field-full">
                    <label>Địa chỉ nhận hàng</label>
                    <input type="text" name="address" required placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành">
                </div>
                <div class="field-full">
                    <label>Ghi chú</label>
                    <textarea name="note" placeholder="Ví dụ: giao giờ hành chính, gọi trước khi giao..."></textarea>
                </div>
            </div>

            <div class="checkout-actions">
                <button type="submit" class="btn">Đặt hàng</button>
                <a href="?controller=store&action=cart" class="btn btn-outline">Quay lại giỏ hàng</a>
            </div>
        </form>
    </section>

    <aside class="checkout-card">
        <h2>Đơn hàng</h2>
        <p><?= count($cartItems) ?> sản phẩm trong giỏ.</p>

        <div class="summary-list">
            <?php foreach ($cartItems as $item): ?>
                <?php $product = $item['product']; ?>
                <div class="summary-item">
                    <img src="<?= htmlspecialchars((string)$product['image_url']) ?>" alt="">
                    <div>
                        <strong><?= htmlspecialchars((string)$product['name']) ?></strong>
                        <span>Số lượng: <?= (int)$item['quantity'] ?></span><br>
                        <span><?= number_format((float)$item['subtotal'], 0, ',', '.') ?>đ</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="summary-total">
            <span>Tổng cộng</span>
            <span><?= number_format((float)$total, 0, ',', '.') ?>đ</span>
        </div>
    </aside>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/store_footer.php'; ?>
