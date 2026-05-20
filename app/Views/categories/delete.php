<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Xoa category</h2>
    <p>Ban co chac chan muon xoa category <strong><?= htmlspecialchars((string)$item['name']) ?></strong> (ID <?= htmlspecialchars((string)$item['id']) ?>)?</p>
    <form method="post" action="?controller=category&action=destroy&id=<?= $item['id'] ?>">
        <button type="submit" style="background:#dc2626;">Xoa</button>
        <a class="btn secondary" href="?controller=category&action=index">Huy</a>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
