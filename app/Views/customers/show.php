<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Chi tiet customer</h2>
    <p><strong>ID:</strong> <?= htmlspecialchars((string)$item['id']) ?></p>
    <p><strong>Full name:</strong> <?= htmlspecialchars((string)$item['full_name']) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars((string)$item['phone']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars((string)$item['email']) ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars((string)$item['address']) ?></p>
    <a class="btn" href="?controller=customer&action=edit&id=<?= $item['id'] ?>">Sua</a>
    <a class="btn secondary" href="?controller=customer&action=delete&id=<?= $item['id'] ?>">Xoa</a>
    <a class="btn secondary" href="?controller=customer&action=index">Quay lai</a>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
