<?php require ROOT_PATH . '/app/Views/layouts/auth_header.php'; ?>

<h2>Đăng nhập</h2>
<p class="muted">Admin sẽ vào dashboard quản trị. Khách hàng sẽ về cửa hàng.</p>

<form method="post" action="?controller=auth&action=login">
    <label>Tên đăng nhập hoặc Email</label>
    <input type="text" name="login" placeholder="admin hoặc khach" required>

    <label>Mật khẩu</label>
    <input type="password" name="password" placeholder="123 hoặc khach123" required>

    <div class="form-actions">
        <button type="submit">Đăng nhập</button>
        <a class="btn secondary" href="?controller=store&action=index">Về cửa hàng</a>
    </div>
</form>

<div class="auth-links">
    <a href="?controller=auth&action=register">Tạo tài khoản khách</a>
    <a href="?controller=auth&action=forgotPassword">Quên mật khẩu?</a>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/auth_footer.php'; ?>
