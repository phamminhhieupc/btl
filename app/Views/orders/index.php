<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<?php
$statusLabels = [
    'pending' => 'Chờ xử lý',
    'confirmed' => 'Đã xác nhận',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
];
$paymentLabels = [
    'unpaid' => 'Chưa thanh toán',
    'paid' => 'Đã thanh toán',
    'refunded' => 'Đã hoàn tiền',
];
?>

<section class="card">
    <div style="display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap;">
        <div>
            <h2>Đơn hàng</h2>
            <p class="muted">Theo dõi đơn bán quạt, thanh toán và trạng thái giao hàng.</p>
        </div>
        <a class="btn" href="?controller=order&action=create">Tạo đơn hàng</a>
    </div>

    <div class="table-wrap" style="margin-top:16px;">
        <table>
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Trạng thái</th>
                    <th>Thanh toán</th>
                    <th>Tổng tiền</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><strong><?= htmlspecialchars((string)$item['order_code']) ?></strong></td>
                    <td><?= htmlspecialchars((string)($item['customer_id'] ?: 'Khách lẻ')) ?></td>
                    <td class="muted"><?= htmlspecialchars((string)$item['order_date']) ?></td>
                    <td><span class="badge <?= $item['status'] === 'cancelled' ? 'danger' : 'success' ?>"><?= $statusLabels[$item['status']] ?? $item['status'] ?></span></td>
                    <td><span class="badge"><?= $paymentLabels[$item['payment_status']] ?? $item['payment_status'] ?></span></td>
                    <td><strong><?= number_format((float)$item['total_amount'], 0, ',', '.') ?>đ</strong></td>
                    <td>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                            <a class="btn secondary" href="?controller=order&action=show&id=<?= (int)$item['id'] ?>">Xem</a>
                            <a class="btn secondary" href="?controller=order&action=edit&id=<?= (int)$item['id'] ?>">Sửa</a>
                            <a class="btn danger" href="?controller=order&action=delete&id=<?= (int)$item['id'] ?>">Xóa</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($items)): ?>
                <tr><td colspan="7" class="muted">Chưa có đơn hàng nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
