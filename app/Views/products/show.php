<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="row">
    <div class="col-6 card">
        <h2><?= htmlspecialchars((string)$item['name']) ?></h2>
        <p class="muted">SKU: <?= htmlspecialchars((string)$item['sku']) ?></p>
        <div style="background:#f8fafc;border:1px solid var(--border);border-radius:16px;padding:20px;text-align:center;">
            <img src="<?= htmlspecialchars((string)($item['image_url'] ?: 'https://images.pexels.com/photos/4389919/pexels-photo-4389919.jpeg?auto=compress&cs=tinysrgb&w=900')) ?>" alt="" style="max-width:100%;max-height:320px;object-fit:contain;">
        </div>
    </div>

    <div class="col-6 card">
        <h2>Thông tin sản phẩm</h2>
        <div class="table-wrap">
            <table style="min-width:520px;">
                <tbody>
                    <tr><th>ID</th><td><?= (int)$item['id'] ?></td></tr>
                    <tr><th>Thương hiệu</th><td><?= htmlspecialchars((string)$item['brand']) ?></td></tr>
                    <tr><th>Model</th><td><?= htmlspecialchars((string)$item['model']) ?></td></tr>
                    <tr><th>Giá bán</th><td><strong><?= number_format((float)$item['price'], 0, ',', '.') ?>đ</strong></td></tr>
                    <tr><th>Giá gốc</th><td><?= number_format((float)$item['cost_price'], 0, ',', '.') ?>đ</td></tr>
                    <tr><th>Tồn kho</th><td><?= (int)$item['stock_qty'] ?></td></tr>
                    <tr><th>Công suất</th><td><?= htmlspecialchars((string)$item['power_w']) ?>W</td></tr>
                    <tr><th>Cấp độ gió</th><td><?= htmlspecialchars((string)$item['wind_levels']) ?> cấp</td></tr>
                    <tr><th>Trạng thái</th><td><span class="badge <?= $item['status'] === 'selling' ? 'success' : 'danger' ?>"><?= $item['status'] === 'selling' ? 'Đang bán' : 'Ẩn' ?></span></td></tr>
                </tbody>
            </table>
        </div>
        <div class="form-actions">
            <a class="btn" href="?controller=product&action=edit&id=<?= (int)$item['id'] ?>">Sửa</a>
            <a class="btn danger" href="?controller=product&action=delete&id=<?= (int)$item['id'] ?>">Xóa</a>
            <a class="btn secondary" href="?controller=product&action=index">Quay lại</a>
        </div>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
