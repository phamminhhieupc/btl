<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<?php $searchKeyword = trim((string)($keyword ?? ($_GET['keyword'] ?? ''))); ?>

<section class="card">
    <div style="display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap;">
        <div>
            <h2>Quản lý sản phẩm</h2>
            <p class="muted">Danh sách quạt đang có trong kho và hiển thị trên cửa hàng.</p>
        </div>
        <a class="btn" href="?controller=product&action=create">Thêm sản phẩm</a>
    </div>

    <form method="get" action="" style="margin-top:18px;display:grid;grid-template-columns:minmax(220px,1fr) auto auto;gap:10px;align-items:end;">
        <input type="hidden" name="controller" value="product">
        <input type="hidden" name="action" value="index">
        <div>
            <label>Tìm kiếm sản phẩm</label>
            <input type="search" name="keyword" value="<?= htmlspecialchars($searchKeyword) ?>" placeholder="Nhập tên, SKU, thương hiệu hoặc model...">
        </div>
        <button type="submit">Tìm kiếm</button>
        <?php if ($searchKeyword !== ''): ?>
            <a class="btn secondary" href="?controller=product&action=index">Xóa lọc</a>
        <?php endif; ?>
    </form>

    <?php if ($searchKeyword !== ''): ?>
        <p class="muted" style="margin-top:12px;">Tìm thấy <?= count($items) ?> sản phẩm phù hợp với "<?= htmlspecialchars($searchKeyword) ?>".</p>
    <?php endif; ?>

    <div class="table-wrap" style="margin-top:16px;">
        <table>
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Thương hiệu</th>
                    <th>Thông số</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <img class="product-thumb" src="<?= htmlspecialchars((string)($item['image_url'] ?: 'https://images.pexels.com/photos/4389919/pexels-photo-4389919.jpeg?auto=compress&cs=tinysrgb&w=600')) ?>" alt="">
                            <div>
                                <strong><?= htmlspecialchars((string)$item['name']) ?></strong>
                                <div class="muted"><?= htmlspecialchars((string)$item['sku']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= htmlspecialchars((string)($item['brand'] ?: 'Kimson')) ?></td>
                    <td>
                        <span class="muted">
                            <?= htmlspecialchars((string)($item['power_w'] ?: 0)) ?>W,
                            <?= htmlspecialchars((string)($item['wind_levels'] ?: 0)) ?> cấp gió
                        </span>
                    </td>
                    <td><strong><?= number_format((float)$item['price'], 0, ',', '.') ?>đ</strong></td>
                    <td><?= (int)$item['stock_qty'] ?></td>
                    <td>
                        <span class="badge <?= $item['status'] === 'selling' ? 'success' : 'danger' ?>">
                            <?= $item['status'] === 'selling' ? 'Đang bán' : 'Ẩn' ?>
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                            <a class="btn secondary" href="?controller=product&action=show&id=<?= (int)$item['id'] ?>">Xem</a>
                            <a class="btn secondary" href="?controller=product&action=edit&id=<?= (int)$item['id'] ?>">Sửa</a>
                            <a class="btn danger" href="?controller=product&action=delete&id=<?= (int)$item['id'] ?>">Xóa</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($items)): ?>
                <tr><td colspan="7" class="muted">Không tìm thấy sản phẩm nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
