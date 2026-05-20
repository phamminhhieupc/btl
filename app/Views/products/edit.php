<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Sua product</h2>
    <form method="post" action="?controller=product&action=update&id=<?= (int)($item['id']) ?>" enctype="multipart/form-data">
        <div class="row">
            <div class="col"><label>Mã SP (SKU)</label><input type="text" name="sku" value="<?= htmlspecialchars((string)$item['sku']) ?>" required></div>
            <div class="col"><label>Tên sản phẩm</label><input type="text" name="name" value="<?= htmlspecialchars((string)$item['name']) ?>" required></div>
            <div class="col"><label>Mã Danh Mục</label>
                <select name="category_id">
                    <option value="">Không có danh mục</option>
                    <?php if(isset($categories)): foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $item['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars((string)$cat['name']) ?></option>
                    <?php endforeach; endif; ?>
                </select>
            </div>
        </div>
        <div class="row" style="margin-top:10px;">
            <div class="col"><label>Giá bán</label><input type="number" name="price" value="<?= htmlspecialchars((string)$item['price']) ?>"></div>
            <div class="col"><label>Giá gốc</label><input type="number" name="cost_price" value="<?= htmlspecialchars((string)$item['cost_price']) ?>"></div>
            <div class="col"><label>Tồn kho</label><input type="number" name="stock_qty" value="<?= htmlspecialchars((string)$item['stock_qty']) ?>"></div>
        </div>
        <div class="row" style="margin-top:10px;">
            <div class="col">
                <label>Hình ảnh sản phẩm (để trống nếu không đổi)</label>
                <input type="file" name="image" accept="image/*" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 100%;">
                <?php if (!empty($item['image_url'])): ?>
                    <div style="margin-top: 10px;">
                        <img src="<?= htmlspecialchars((string)$item['image_url']) ?>" alt="Current Image" style="max-height: 100px; border-radius: 8px;">
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <button type="submit" style="margin-top:12px;">Cap nhat</button>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
