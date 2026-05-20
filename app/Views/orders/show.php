<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Chi tiet order</h2>
    <p><strong>ID:</strong> <?= htmlspecialchars((string)$item['id']) ?></p>
    <p><strong>Order code:</strong> <?= htmlspecialchars((string)$item['order_code']) ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars((string)$item['status']) ?></p>
    <p><strong>Total:</strong> <?= htmlspecialchars((string)$item['total_amount']) ?></p>
    <h3>Items:</h3>
    <ul>
    <?php foreach ($orderItems as $oi): ?>
        <li>Product ID: <?= $oi['product_id'] ?> | Qty: <?= $oi['quantity'] ?> | Line Total: <?= $oi['line_total'] ?></li>
    <?php endforeach; ?>
    </ul>
    <a class="btn" href="?controller=order&action=edit&id=<?= $item['id'] ?>">Sua</a>
    <a class="btn secondary" href="?controller=order&action=delete&id=<?= $item['id'] ?>">Xoa</a>
    <a class="btn secondary" href="?controller=order&action=index">Quay lai</a>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
