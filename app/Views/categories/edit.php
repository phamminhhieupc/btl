<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Sửa danh mục</h2>
    <form method="post" action="?controller=category&action=update&id=<?= (int)$item['id'] ?>">
        <div class="row">
            <div class="col-6">
                <label>Tên danh mục</label>
                <input type="text" name="name" value="<?= htmlspecialchars((string)$item['name']) ?>" required>
            </div>
            <div class="col-6">
                <label>Mô tả</label>
                <input type="text" name="description" value="<?= htmlspecialchars((string)$item['description']) ?>">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit">Cập nhật</button>
            <a class="btn secondary" href="?controller=category&action=index">Quay lại</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
