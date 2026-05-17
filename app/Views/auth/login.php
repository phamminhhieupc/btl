<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<h2>Dang nhap</h2>
<form method="post" action="?controller=auth&action=login">
    <label>Tai khoan</label><br>
    <input type="text" name="username"><br>
    <label>Mat khau</label><br>
    <input type="password" name="password"><br><br>
    <button type="submit">Dang nhap</button>
</form>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
