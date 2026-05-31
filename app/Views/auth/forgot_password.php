<?php require ROOT_PATH . '/app/Views/layouts/auth_header.php'; ?>

<h2>Quên mật khẩu</h2>
<p class="muted">Nhập username hoặc email đã đăng ký, sau đó đặt mật khẩu mới. Đây là luồng demo vì project chưa có gửi email.</p>

<form method="post" action="?controller=auth&action=forgotPassword">
    <label>Tên đăng nhập hoặc Email</label>
    <input type="text" name="login" required placeholder="admin hoặc khach">

    <label>Mật khẩu mới</label>
    <input type="password" name="password" required minlength="6">

    <label>Nhập lại mật khẩu mới</label>
    <input type="password" name="confirm_password" required minlength="6">

    <div class="form-actions">
        <button type="submit">Đặt lại mật khẩu</button>
        <a class="btn secondary" href="?controller=auth&action=login">Quay lại đăng nhập</a>
    </div>
</form>

<?php require ROOT_PATH . '/app/Views/layouts/auth_footer.php'; ?>
