<?php require ROOT_PATH . '/app/Views/layouts/auth_header.php'; ?>

<h2>Quên mật khẩu</h2>
<p class="muted">Nhập tài khoản (hoặc email) và <strong>số điện thoại đã đăng ký</strong> để xác minh danh tính.</p>

<form method="post" action="?controller=auth&action=forgotPassword">
    <input type="hidden" name="step" value="verify">

    <label for="fp-login">Tên đăng nhập hoặc Email</label>
    <input id="fp-login" type="text" name="login" required placeholder="Nhập tài khoản hoặc email"
           value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">

    <label for="fp-phone">Số điện thoại đã đăng ký</label>
    <input id="fp-phone" type="tel" name="phone" required placeholder="Ví dụ: 0901234567"
           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">

    <div class="form-actions">
        <button type="submit">Xác minh danh tính</button>
        <a class="btn secondary" href="?controller=auth&action=login">Quay lại đăng nhập</a>
    </div>
</form>

<?php require ROOT_PATH . '/app/Views/layouts/auth_footer.php'; ?>
