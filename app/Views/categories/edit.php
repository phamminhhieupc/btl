<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Sua category</h2>
    <form method="post" action="?controller=category&action=update&id=<?= (int)($item['id']) ?>">
        <label>Tên Danh Mục</label>
        <input type="text" name="name" value="<?= htmlspecialchars((string)$item['name']) ?>" required>
        <label style="margin-top:10px;">Mô tả</label>
        <textarea name="description" rows="3"><?= htmlspecialchars((string)$item['description']) ?></textarea>
        <button type="submit" style="margin-top:12px;">Cap nhat</button>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
