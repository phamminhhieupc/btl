<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Customers</h2>
    <a class="btn" href="?controller=customer&action=create">Them khach hang</a>
    <table>
        <thead><tr><th>ID</th><th>Họ và Tên</th><th>Số điện thoại</th><th>Email</th><th>Hành động</th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars((string)$item['id']) ?></td>
            <td><?= htmlspecialchars((string)$item['full_name']) ?></td>
            <td><?= htmlspecialchars((string)$item['phone']) ?></td>
            <td><?= htmlspecialchars((string)$item['email']) ?></td>
            <td><a href="?controller=customer&action=show&id=<?= $item['id'] ?>">Xem</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
