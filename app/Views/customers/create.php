<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Thêm khách hàng</h2>
    <p class="muted">Thông tin này dùng khi tạo đơn hàng và giao hàng.</p>

    <form method="post" action="?controller=customer&action=store">
        <div class="row">
            <div class="col-6">
                <label>Họ và tên</label>
                <input type="text" name="full_name" required placeholder="Nguyễn Văn An">
            </div>
            <div class="col-6">
                <label>Số điện thoại</label>
                <input type="text" name="phone" required placeholder="0901234567">
            </div>
            <div class="col-6">
                <label>Email</label>
                <input type="email" name="email" placeholder="khach@example.com">
            </div>
            <div class="col-6">
                <label>Địa chỉ</label>
                <input type="text" name="address" placeholder="Số nhà, đường, quận/huyện">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Lưu khách hàng</button>
            <a class="btn secondary" href="?controller=customer&action=index">Quay lại</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
