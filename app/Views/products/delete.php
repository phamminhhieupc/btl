<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Xóa sản phẩm</h2>
    <p>Bạn có chắc chắn muốn xóa sản phẩm <strong><?= htmlspecialchars((string)$item['name']) ?></strong>?</p>
    <p class="muted">SKU: <?= htmlspecialchars((string)$item['sku']) ?>. Thao tác này không thể hoàn tác.</p>

    <form method="post" action="?controller=product&action=destroy&id=<?= (int)$item['id'] ?>">
        <div class="form-actions">
            <button class="btn danger" type="submit">Xóa sản phẩm</button>
            <a class="btn secondary" href="?controller=product&action=index">Hủy</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
