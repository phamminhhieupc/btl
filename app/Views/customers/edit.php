<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Sửa khách hàng</h2>
    <form method="post" action="?controller=customer&action=update&id=<?= (int)$item['id'] ?>">
        <div class="row">
            <div class="col-6">
                <label>Họ và tên</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars((string)$item['full_name']) ?>" required>
            </div>
            <div class="col-6">
                <label>Số điện thoại</label>
                <input type="text" name="phone" value="<?= htmlspecialchars((string)$item['phone']) ?>" required>
            </div>
            <div class="col-6">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars((string)$item['email']) ?>">
            </div>
            <div class="col-6">
                <label>Địa chỉ</label>
                <input type="text" name="address" value="<?= htmlspecialchars((string)$item['address']) ?>">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Cập nhật</button>
            <a class="btn secondary" href="?controller=customer&action=index">Quay lại</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
