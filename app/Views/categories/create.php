<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Them category</h2>
    <form method="post" action="?controller=category&action=store">
        <label>Tên Danh Mục</label>
        <input type="text" name="name" required>
        <label style="margin-top:10px;">Mô tả</label>
        <textarea name="description" rows="3"></textarea>
        <button type="submit" style="margin-top:12px;">Luu</button>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
