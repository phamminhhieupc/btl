<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Chi tiet category</h2>
    <p><strong>ID:</strong> <?= htmlspecialchars((string)$item['id']) ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars((string)$item['name']) ?></p>
    <p><strong>Description:</strong> <?= htmlspecialchars((string)$item['description']) ?></p>
    <a class="btn" href="?controller=category&action=edit&id=<?= $item['id'] ?>">Sua</a>
    <a class="btn secondary" href="?controller=category&action=delete&id=<?= $item['id'] ?>">Xoa</a>
    <a class="btn secondary" href="?controller=category&action=index">Quay lai</a>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
