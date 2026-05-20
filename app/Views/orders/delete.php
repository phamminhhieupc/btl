<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Xoa order</h2>
    <p>Ban co chac chan muon xoa order <strong><?= htmlspecialchars((string)$item['order_code']) ?></strong> (ID <?= htmlspecialchars((string)$item['id']) ?>)?</p>
    <form method="post" action="?controller=order&action=destroy&id=<?= $item['id'] ?>">
        <button type="submit" style="background:#dc2626;">Xoa</button>
        <a class="btn secondary" href="?controller=order&action=index">Huy</a>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
