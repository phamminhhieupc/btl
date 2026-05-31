<?php require ROOT_PATH . '/app/Views/layouts/store_header.php'; ?>

<style>
    .success-wrap {
        max-width: 980px;
        margin: 0 auto;
        background: rgba(255,255,255,0.94);
        border: 1px solid rgba(255,255,255,0.9);
        border-radius: 28px;
        padding: 34px;
        box-shadow: 0 28px 70px rgba(15,23,42,0.12);
    }

    .success-head {
        display: grid;
        grid-template-columns: 72px minmax(0, 1fr);
        gap: 18px;
        align-items: center;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--border);
        margin-bottom: 24px;
    }

    .success-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #dcfce7;
        color: #15803d;
        display: grid;
        place-items: center;
        font-size: 34px;
        font-weight: 900;
    }

    .success-head h1 {
        margin: 0 0 6px;
        font-size: clamp(32px, 4vw, 48px);
    }

    .success-head p {
        margin: 0;
        color: var(--muted);
    }

    .order-info {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .info-box {
        padding: 16px;
        border-radius: 16px;
        background: #fffaf4;
        border: 1px solid var(--border);
    }

    .info-box span {
        display: block;
        color: var(--muted);
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .info-box strong {
        font-size: 18px;
    }

    .success-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 16px;
    }

    .success-table th,
    .success-table td {
        padding: 13px 0;
        border-bottom: 1px solid var(--border);
        text-align: left;
    }

    .success-table th {
        color: var(--muted);
        font-size: 13px;
        text-transform: uppercase;
    }

    .success-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 26px;
    }

    @media (max-width: 720px) {
        .success-head,
        .order-info {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="success-wrap">
    <div class="success-head">
        <div class="success-icon">✓</div>
        <div>
            <h1>Đặt hàng thành công</h1>
            <p>Cảm ơn bạn đã mua quạt tại Kimson Fan. Đơn hàng đã được lưu vào hệ thống để nhân viên xử lý.</p>
        </div>
    </div>

    <div class="order-info">
        <div class="info-box">
            <span>Mã đơn</span>
            <strong><?= htmlspecialchars((string)$order['order_code']) ?></strong>
        </div>
        <div class="info-box">
            <span>Trạng thái</span>
            <strong>Chờ xác nhận</strong>
        </div>
        <div class="info-box">
            <span>Tổng tiền</span>
            <strong><?= number_format((float)$order['total_amount'], 0, ',', '.') ?>đ</strong>
        </div>
    </div>

    <h2>Sản phẩm đã đặt</h2>
    <table class="success-table">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orderItems as $item): ?>
                <?php $product = $productsById[(int)$item['product_id']] ?? null; ?>
                <tr>
                    <td><?= htmlspecialchars((string)($product['name'] ?? 'Sản phẩm')) ?></td>
                    <td><?= (int)$item['quantity'] ?></td>
                    <td><strong><?= number_format((float)$item['line_total'], 0, ',', '.') ?>đ</strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="success-actions">
        <a href="?controller=store&action=index" class="btn">Tiếp tục mua hàng</a>
        <a href="?controller=store&action=cart" class="btn btn-outline">Xem giỏ hàng</a>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/store_footer.php'; ?>
