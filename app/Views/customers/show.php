<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2><?= htmlspecialchars((string)$item['full_name']) ?></h2>
    <p class="muted">Thông tin chi tiết khách hàng.</p>

    <div class="table-wrap">
        <table style="min-width:520px;">
            <tbody>
                <tr><th>ID</th><td><?= (int)$item['id'] ?></td></tr>
                <tr><th>Họ và tên</th><td><?= htmlspecialchars((string)$item['full_name']) ?></td></tr>
                <tr><th>Số điện thoại</th><td><?= htmlspecialchars((string)$item['phone']) ?></td></tr>
                <tr><th>Email</th><td><?= htmlspecialchars((string)$item['email']) ?></td></tr>
                <tr><th>Địa chỉ</th><td><?= htmlspecialchars((string)$item['address']) ?></td></tr>
                <tr><th>Ngày tạo</th><td><?= htmlspecialchars((string)$item['created_at']) ?></td></tr>
            </tbody>
        </table>
    </div>

    <div class="form-actions">
        <a class="btn" href="?controller=customer&action=edit&id=<?= (int)$item['id'] ?>">Sửa</a>
        <a class="btn danger" href="?controller=customer&action=delete&id=<?= (int)$item['id'] ?>">Xóa</a>
        <a class="btn secondary" href="?controller=customer&action=index">Quay lại</a>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
