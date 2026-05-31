<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Xóa khách hàng</h2>
    <p>Bạn có chắc chắn muốn xóa khách hàng <strong><?= htmlspecialchars((string)$item['full_name']) ?></strong>?</p>
    <p class="muted">Nếu khách hàng đã có đơn hàng, thao tác có thể bị ràng buộc bởi cơ sở dữ liệu.</p>

    <form method="post" action="?controller=customer&action=destroy&id=<?= (int)$item['id'] ?>">
        <div class="form-actions">
            <button class="btn danger" type="submit">Xóa khách hàng</button>
            <a class="btn secondary" href="?controller=customer&action=index">Hủy</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
