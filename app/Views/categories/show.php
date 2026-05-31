<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2><?= htmlspecialchars((string)$item['name']) ?></h2>
    <p class="muted"><?= htmlspecialchars((string)$item['description']) ?></p>

    <div class="table-wrap">
        <table style="min-width:520px;">
            <tbody>
                <tr><th>ID</th><td><?= (int)$item['id'] ?></td></tr>
                <tr><th>Tên danh mục</th><td><?= htmlspecialchars((string)$item['name']) ?></td></tr>
                <tr><th>Mô tả</th><td><?= htmlspecialchars((string)$item['description']) ?></td></tr>
            </tbody>
        </table>
    </div>

    <div class="form-actions">
        <a class="btn" href="?controller=category&action=edit&id=<?= (int)$item['id'] ?>">Sửa</a>
        <a class="btn danger" href="?controller=category&action=delete&id=<?= (int)$item['id'] ?>">Xóa</a>
        <a class="btn secondary" href="?controller=category&action=index">Quay lại</a>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
