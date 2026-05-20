<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Products</h2>
    <a class="btn" href="?controller=product&action=create">Them san pham</a>
    <table>
        <thead><tr><th>ID</th><th>Mã SP (SKU)</th><th>Tên sản phẩm</th><th>Giá bán</th><th>Tồn kho</th><th>Hành động</th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars((string)$item['id']) ?></td>
            <td><?= htmlspecialchars((string)$item['sku']) ?></td>
            <td><?= htmlspecialchars((string)$item['name']) ?></td>
            <td><?= htmlspecialchars((string)$item['price']) ?></td>
            <td><?= htmlspecialchars((string)$item['stock_qty']) ?></td>
            <td><a href="?controller=product&action=show&id=<?= $item['id'] ?>">Xem</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
