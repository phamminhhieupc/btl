<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="stat-grid">
    <div class="stat-card">
        <span>Sản phẩm</span>
        <strong><?= number_format((int)($stats['products'] ?? 0)) ?></strong>
    </div>
    <div class="stat-card">
        <span>Danh mục</span>
        <strong><?= number_format((int)($stats['categories'] ?? 0)) ?></strong>
    </div>
    <div class="stat-card">
        <span>Khách hàng</span>
        <strong><?= number_format((int)($stats['customers'] ?? 0)) ?></strong>
    </div>
    <div class="stat-card">
        <span>Đơn hàng</span>
        <strong><?= number_format((int)($stats['orders'] ?? 0)) ?></strong>
    </div>
</section>

<section class="row" style="margin-top:18px;">
    <div class="col-6 card">
        <h2>Thao tác nhanh</h2>
        <p class="muted">Các chức năng quản trị thường dùng cho cửa hàng bán quạt.</p>
        <div class="form-actions">
            <a class="btn" href="?controller=product&action=create">Thêm sản phẩm</a>
            <a class="btn secondary" href="?controller=order&action=create">Tạo đơn hàng</a>
            <a class="btn secondary" href="?controller=customer&action=create">Thêm khách hàng</a>
        </div>
    </div>

    <div class="col-6 card">
        <h2>Tình trạng kho</h2>
        <p class="muted">Ưu tiên nhập thêm các sản phẩm có tồn kho thấp để trang bán hàng luôn có hàng.</p>
        <div class="table-wrap">
            <table style="min-width:520px;">
                <thead>
                    <tr><th>Chỉ số</th><th>Giá trị</th></tr>
                </thead>
                <tbody>
                    <tr><td>Sản phẩm còn bán</td><td><span class="badge success"><?= (int)($stats['selling_products'] ?? 0) ?></span></td></tr>
                    <tr><td>Sản phẩm hết hàng</td><td><span class="badge danger"><?= (int)($stats['out_of_stock'] ?? 0) ?></span></td></tr>
                    <tr><td>Tổng tồn kho</td><td><span class="badge"><?= number_format((int)($stats['stock_total'] ?? 0)) ?></span></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="card">
    <h2>Sản phẩm mới</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Thương hiệu</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (($latestProducts ?? []) as $product): ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <img class="product-thumb" src="<?= htmlspecialchars((string)($product['image_url'] ?: 'https://images.pexels.com/photos/4389919/pexels-photo-4389919.jpeg?auto=compress&cs=tinysrgb&w=600')) ?>" alt="">
                            <div>
                                <strong><?= htmlspecialchars((string)$product['name']) ?></strong>
                                <div class="muted"><?= htmlspecialchars((string)$product['sku']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= htmlspecialchars((string)$product['brand']) ?></td>
                    <td><strong><?= number_format((float)$product['price'], 0, ',', '.') ?>đ</strong></td>
                    <td><?= (int)$product['stock_qty'] ?></td>
                    <td><span class="badge <?= $product['status'] === 'selling' ? 'success' : 'danger' ?>"><?= htmlspecialchars((string)$product['status']) ?></span></td>
                    <td><a class="btn secondary" href="?controller=product&action=show&id=<?= (int)$product['id'] ?>">Xem</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($latestProducts)): ?>
                <tr><td colspan="6" class="muted">Chưa có sản phẩm nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
