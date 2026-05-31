<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Thêm danh mục</h2>
    <p class="muted">Ví dụ: Quạt đứng, quạt để bàn, quạt trần, quạt treo tường.</p>

    <form method="post" action="?controller=category&action=store">
        <div class="row">
            <div class="col-6">
                <label>Tên danh mục</label>
                <input type="text" name="name" required placeholder="Quạt đứng">
            </div>
            <div class="col-6">
                <label>Mô tả</label>
                <input type="text" name="description" placeholder="Quạt cây dùng cho gia đình, văn phòng">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Lưu danh mục</button>
            <a class="btn secondary" href="?controller=category&action=index">Quay lại</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
