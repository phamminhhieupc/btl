<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Chi tiet product</h2>
    <p><strong>ID:</strong> <?= htmlspecialchars((string)$item['id']) ?></p>
    <p><strong>SKU:</strong> <?= htmlspecialchars((string)$item['sku']) ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars((string)$item['name']) ?></p>
    <p><strong>Price:</strong> <?= htmlspecialchars((string)$item['price']) ?></p>
    <p><strong>Cost Price:</strong> <?= htmlspecialchars((string)$item['cost_price']) ?></p>
    <p><strong>Stock:</strong> <?= htmlspecialchars((string)$item['stock_qty']) ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars((string)$item['status']) ?></p>
    <a class="btn" href="?controller=product&action=edit&id=<?= $item['id'] ?>">Sua</a>
    <a class="btn secondary" href="?controller=product&action=delete&id=<?= $item['id'] ?>">Xoa</a>
    <a class="btn secondary" href="?controller=product&action=index">Quay lai</a>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
