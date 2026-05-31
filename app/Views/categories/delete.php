<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Xóa danh mục</h2>
    <p>Bạn có chắc chắn muốn xóa danh mục <strong><?= htmlspecialchars((string)$item['name']) ?></strong>?</p>
    <p class="muted">Sản phẩm thuộc danh mục này sẽ được chuyển về trạng thái không có danh mục.</p>

    <form method="post" action="?controller=category&action=destroy&id=<?= (int)$item['id'] ?>">
        <div class="form-actions">
            <button class="btn danger" type="submit">Xóa danh mục</button>
            <a class="btn secondary" href="?controller=category&action=index">Hủy</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
