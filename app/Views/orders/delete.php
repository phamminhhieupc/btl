<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Xóa đơn hàng</h2>
    <p>Bạn có chắc chắn muốn xóa đơn hàng <strong><?= htmlspecialchars((string)$item['order_code']) ?></strong>?</p>
    <p class="muted">Nên hủy đơn trước khi xóa nếu cần hoàn lại tồn kho.</p>

    <form method="post" action="?controller=order&action=destroy&id=<?= (int)$item['id'] ?>">
        <div class="form-actions">
            <button class="btn danger" type="submit">Xóa đơn hàng</button>
            <a class="btn secondary" href="?controller=order&action=index">Hủy</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
