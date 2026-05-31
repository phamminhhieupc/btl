<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<?php
$statusLabels = [
    'pending' => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
];
?>

<section class="card">
    <h2>Chi tiết đơn hàng <?= htmlspecialchars((string)$item['order_code']) ?></h2>

    <div class="row">
        <div class="col">
            <span class="muted">Trạng thái</span>
            <h3><span class="badge <?= $item['status'] === 'cancelled' ? 'danger' : 'success' ?>"><?= $statusLabels[$item['status']] ?? $item['status'] ?></span></h3>
        </div>
        <div class="col">
            <span class="muted">Tổng tiền</span>
            <h3><?= number_format((float)$item['total_amount'], 0, ',', '.') ?>đ</h3>
        </div>
        <div class="col">
            <span class="muted">Ngày đặt</span>
            <h3><?= htmlspecialchars((string)$item['order_date']) ?></h3>
        </div>
    </div>

    <div class="table-wrap" style="margin-top:16px;">
        <table>
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Giảm giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orderItems as $oi): ?>
                <?php $product = $productsById[(int)$oi['product_id']] ?? null; ?>
                <tr>
                    <td><?= htmlspecialchars((string)($product['name'] ?? ('#' . $oi['product_id']))) ?></td>
                    <td><?= (int)$oi['quantity'] ?></td>
                    <td><?= number_format((float)$oi['unit_price'], 0, ',', '.') ?>đ</td>
                    <td><?= number_format((float)$oi['discount_amount'], 0, ',', '.') ?>đ</td>
                    <td><strong><?= number_format((float)$oi['line_total'], 0, ',', '.') ?>đ</strong></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($orderItems)): ?>
                <tr><td colspan="5" class="muted">Đơn hàng chưa có sản phẩm.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="form-actions">
        <a class="btn" href="?controller=order&action=edit&id=<?= (int)$item['id'] ?>">Sửa</a>
        <a class="btn danger" href="?controller=order&action=delete&id=<?= (int)$item['id'] ?>">Xóa</a>
        <a class="btn secondary" href="?controller=order&action=index">Quay lại</a>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
