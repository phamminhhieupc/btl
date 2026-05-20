<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Sua customer</h2>
    <form method="post" action="?controller=customer&action=update&id=<?= (int)($item['id']) ?>">
        <label>Họ và Tên</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars((string)$item['full_name']) ?>" required>
        <label style="margin-top:10px;">Số điện thoại</label>
        <input type="text" name="phone" value="<?= htmlspecialchars((string)$item['phone']) ?>" required>
        <label style="margin-top:10px;">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars((string)$item['email']) ?>">
        <label style="margin-top:10px;">Địa chỉ</label>
        <textarea name="address" rows="3"><?= htmlspecialchars((string)$item['address']) ?></textarea>
        <button type="submit" style="margin-top:12px;">Cap nhat</button>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
