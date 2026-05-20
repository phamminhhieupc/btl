<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card" style="max-width:480px;margin:0 auto;">
    <h2>Dang nhap</h2>
    <p class="muted">Nhap username hoac email de dang nhap.</p>
    <form method="post" action="?controller=auth&action=login">
        <label>Tên đăng nhập hoặc Email</label>
        <input type="text" name="login" placeholder="admin hoặc admin@example.com" required>
        <label style="margin-top:10px;">Mật khẩu</label>
        <input type="password" name="password" required>
        <button type="submit" style="margin-top:14px;">Dang nhap</button>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
