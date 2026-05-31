<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Thêm sản phẩm</h2>
    <p class="muted">Nhập đầy đủ thông tin để sản phẩm hiển thị đẹp ở trang cửa hàng.</p>

    <form method="post" action="?controller=product&action=store" enctype="multipart/form-data">
        <div class="row">
            <div class="col">
                <label>Mã SP (SKU)</label>
                <input type="text" name="sku" required placeholder="KF-01">
            </div>
            <div class="col">
                <label>Tên sản phẩm</label>
                <input type="text" name="name" required placeholder="Quạt đứng Kimson KF-01">
            </div>
            <div class="col">
                <label>Danh mục</label>
                <select name="category_id">
                    <option value="">Không có danh mục</option>
                    <?php if (isset($categories)): foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars((string)$cat['name']) ?></option>
                    <?php endforeach; endif; ?>
                </select>
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col">
                <label>Thương hiệu</label>
                <input type="text" name="brand" value="Kimson">
            </div>
            <div class="col">
                <label>Model</label>
                <input type="text" name="model" placeholder="KF-01">
            </div>
            <div class="col">
                <label>Trạng thái</label>
                <select name="status">
                    <option value="selling">Đang bán</option>
                    <option value="hidden">Ẩn</option>
                </select>
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col">
                <label>Giá bán</label>
                <input type="number" name="price" min="0" step="1000">
            </div>
            <div class="col">
                <label>Giá gốc</label>
                <input type="number" name="cost_price" min="0" step="1000">
            </div>
            <div class="col">
                <label>Tồn kho</label>
                <input type="number" name="stock_qty" min="0">
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col">
                <label>Công suất (W)</label>
                <input type="number" name="power_w" min="0">
            </div>
            <div class="col">
                <label>Cấp độ gió</label>
                <input type="number" name="wind_levels" min="0">
            </div>
            <div class="col">
                <label>URL hình ảnh</label>
                <input type="text" name="image_url" placeholder="/BTLWeb/public/uploads/products/prod_...jpg">
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col-12">
                <label>Tải hình ảnh sản phẩm</label>
                <input type="file" name="image" accept="image/*">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Lưu sản phẩm</button>
            <a class="btn secondary" href="?controller=product&action=index">Quay lại</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
