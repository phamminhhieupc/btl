<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Xoa customer</h2>
    <p>Ban co chac chan muon xoa customer <strong><?= htmlspecialchars((string)$item['full_name']) ?></strong> (ID <?= htmlspecialchars((string)$item['id']) ?>)?</p>
    <form method="post" action="?controller=customer&action=destroy&id=<?= $item['id'] ?>">
        <button type="submit" style="background:#dc2626;">Xoa</button>
        <a class="btn secondary" href="?controller=customer&action=index">Huy</a>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
