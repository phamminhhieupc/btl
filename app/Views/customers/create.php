<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Them customer</h2>
    <form method="post" action="?controller=customer&action=store">
        <label>Họ và Tên</label>
        <input type="text" name="full_name" required>
        <label style="margin-top:10px;">Số điện thoại</label>
        <input type="text" name="phone" required>
        <label style="margin-top:10px;">Email</label>
        <input type="email" name="email">
        <label style="margin-top:10px;">Địa chỉ</label>
        <textarea name="address" rows="3"></textarea>
        <button type="submit" style="margin-top:12px;">Luu</button>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
