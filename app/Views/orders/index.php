<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Orders</h2>
    <a class="btn" href="?controller=order&action=create">Tao don hang</a>
    <table>
        <thead><tr><th>ID</th><th>Mã Đơn Hàng</th><th>Mã Khách Hàng</th><th>Trạng thái</th><th>Tổng cộng</th><th>Hành động</th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars((string)$item['id']) ?></td>
            <td><?= htmlspecialchars((string)$item['order_code']) ?></td>
            <td><?= htmlspecialchars((string)$item['customer_id']) ?></td>
            <td><?= htmlspecialchars((string)$item['status']) ?></td>
            <td><?= htmlspecialchars((string)$item['total_amount']) ?></td>
            <td><a href="?controller=order&action=show&id=<?= $item['id'] ?>">Xem</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
