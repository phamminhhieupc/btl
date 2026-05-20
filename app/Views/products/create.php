<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Them product</h2>
    <form method="post" action="?controller=product&action=store" enctype="multipart/form-data">
        <div class="row">
            <div class="col"><label>Mã SP (SKU)</label><input type="text" name="sku" required></div>
            <div class="col"><label>Tên sản phẩm</label><input type="text" name="name" required></div>
            <div class="col"><label>Mã Danh Mục</label>
                <select name="category_id">
                    <option value="">Không có danh mục</option>
                    <?php if(isset($categories)): foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars((string)$cat['name']) ?></option>
                    <?php endforeach; endif; ?>
                </select>
            </div>
        </div>
        <div class="row" style="margin-top:10px;">
            <div class="col"><label>Giá bán</label><input type="number" name="price"></div>
            <div class="col"><label>Giá gốc</label><input type="number" name="cost_price"></div>
            <div class="col"><label>Tồn kho</label><input type="number" name="stock_qty"></div>
        </div>
        <div class="row" style="margin-top:10px;">
            <div class="col">
                <label>Hình ảnh sản phẩm</label>
                <input type="file" name="image" accept="image/*" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 100%;">
            </div>
        </div>
        <button type="submit" style="margin-top:12px;">Luu</button>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
