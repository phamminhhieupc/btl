<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Xoa product</h2>
    <p>Ban co chac chan muon xoa product <strong><?= htmlspecialchars((string)$item['name']) ?></strong> (SKU: <?= htmlspecialchars((string)$item['sku']) ?>)?</p>
    <form method="post" action="?controller=product&action=destroy&id=<?= $item['id'] ?>">
        <button type="submit" style="background:#dc2626;">Xoa</button>
        <a class="btn secondary" href="?controller=product&action=index">Huy</a>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
