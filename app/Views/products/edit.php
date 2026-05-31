<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Sửa sản phẩm</h2>
    <p class="muted">Cập nhật thông tin sản phẩm #<?= (int)$item['id'] ?>.</p>

    <form method="post" action="?controller=product&action=update&id=<?= (int)$item['id'] ?>" enctype="multipart/form-data">
        <div class="row">
            <div class="col">
                <label>Mã SP (SKU)</label>
                <input type="text" name="sku" value="<?= htmlspecialchars((string)$item['sku']) ?>" required>
            </div>
            <div class="col">
                <label>Tên sản phẩm</label>
                <input type="text" name="name" value="<?= htmlspecialchars((string)$item['name']) ?>" required>
            </div>
            <div class="col">
                <label>Danh mục</label>
                <select name="category_id">
                    <option value="">Không có danh mục</option>
                    <?php if (isset($categories)): foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= (string)$item['category_id'] === (string)$cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string)$cat['name']) ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col">
                <label>Thương hiệu</label>
                <input type="text" name="brand" value="<?= htmlspecialchars((string)$item['brand']) ?>">
            </div>
            <div class="col">
                <label>Model</label>
                <input type="text" name="model" value="<?= htmlspecialchars((string)$item['model']) ?>">
            </div>
            <div class="col">
                <label>Trạng thái</label>
                <select name="status">
                    <option value="selling" <?= $item['status'] === 'selling' ? 'selected' : '' ?>>Đang bán</option>
                    <option value="hidden" <?= $item['status'] === 'hidden' ? 'selected' : '' ?>>Ẩn</option>
                </select>
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col">
                <label>Giá bán</label>
                <input type="number" name="price" min="0" step="1000" value="<?= htmlspecialchars((string)$item['price']) ?>">
            </div>
            <div class="col">
                <label>Giá gốc</label>
                <input type="number" name="cost_price" min="0" step="1000" value="<?= htmlspecialchars((string)$item['cost_price']) ?>">
            </div>
            <div class="col">
                <label>Tồn kho</label>
                <input type="number" name="stock_qty" min="0" value="<?= htmlspecialchars((string)$item['stock_qty']) ?>">
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col">
                <label>Công suất (W)</label>
                <input type="number" name="power_w" min="0" value="<?= htmlspecialchars((string)$item['power_w']) ?>">
            </div>
            <div class="col">
                <label>Cấp độ gió</label>
                <input type="number" name="wind_levels" min="0" value="<?= htmlspecialchars((string)$item['wind_levels']) ?>">
            </div>
            <div class="col">
                <label>URL hình ảnh</label>
                <input type="text" name="image_url" value="<?= htmlspecialchars((string)$item['image_url']) ?>">
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col-12">
                <label>Tải hình ảnh mới</label>
                <input type="file" name="image" accept="image/*">
                <?php if (!empty($item['image_url'])): ?>
                    <div style="display:flex;align-items:center;gap:12px;margin-top:12px;">
                        <img class="product-thumb" src="<?= htmlspecialchars((string)$item['image_url']) ?>" alt="">
                        <span class="muted">Để trống nếu không đổi hình.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Cập nhật</button>
            <a class="btn secondary" href="?controller=product&action=index">Quay lại</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
