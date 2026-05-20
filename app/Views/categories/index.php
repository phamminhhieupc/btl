<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Categories</h2>
    <a class="btn" href="?controller=category&action=create">Them danh muc</a>
    <table>
        <thead><tr><th>ID</th><th>Tên Danh Mục</th><th>Mô tả</th><th>Hành động</th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars((string)$item['id']) ?></td>
            <td><?= htmlspecialchars((string)$item['name']) ?></td>
            <td><?= htmlspecialchars((string)$item['description']) ?></td>
            <td><a href="?controller=category&action=show&id=<?= $item['id'] ?>">Xem</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
