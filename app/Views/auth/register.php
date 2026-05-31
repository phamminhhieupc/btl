<?php require ROOT_PATH . '/app/Views/layouts/auth_header.php'; ?>

<h2>Tạo tài khoản khách hàng</h2>
<p class="muted">Tài khoản khách dùng để mua hàng. Tài khoản admin dùng riêng cho quản trị.</p>

<form method="post" action="?controller=auth&action=register">
    <div class="form-grid">
        <div>
            <label>Tên đăng nhập</label>
            <input type="text" name="username" required placeholder="khach_moi">
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" required placeholder="khach@example.com">
        </div>
        <div>
            <label>Họ và tên</label>
            <input type="text" name="full_name" required placeholder="Nguyễn Văn A">
        </div>
        <div>
            <label>Số điện thoại</label>
            <input type="text" name="phone" placeholder="0901234567">
        </div>
        <div>
            <label>Mật khẩu</label>
            <input type="password" name="password" required minlength="6">
        </div>
        <div>
            <label>Nhập lại mật khẩu</label>
            <input type="password" name="confirm_password" required minlength="6">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit">Tạo tài khoản</button>
        <a class="btn secondary" href="?controller=auth&action=login">Đã có tài khoản</a>
    </div>
</form>

<?php require ROOT_PATH . '/app/Views/layouts/auth_footer.php'; ?>
