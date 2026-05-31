<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <div style="display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap;">
        <div>
            <h2>Khách hàng</h2>
            <p class="muted">Quản lý thông tin người mua và địa chỉ giao quạt.</p>
        </div>
        <a class="btn" href="?controller=customer&action=create">Thêm khách hàng</a>
    </div>

    <div class="table-wrap" style="margin-top:16px;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ và tên</th>
                    <th>Số điện thoại</th>
                    <th>Email</th>
                    <th>Địa chỉ</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= (int)$item['id'] ?></td>
                    <td><strong><?= htmlspecialchars((string)$item['full_name']) ?></strong></td>
                    <td><?= htmlspecialchars((string)$item['phone']) ?></td>
                    <td><?= htmlspecialchars((string)$item['email']) ?></td>
                    <td class="muted"><?= htmlspecialchars((string)$item['address']) ?></td>
                    <td>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                            <a class="btn secondary" href="?controller=customer&action=show&id=<?= (int)$item['id'] ?>">Xem</a>
                            <a class="btn secondary" href="?controller=customer&action=edit&id=<?= (int)$item['id'] ?>">Sửa</a>
                            <a class="btn danger" href="?controller=customer&action=delete&id=<?= (int)$item['id'] ?>">Xóa</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($items)): ?>
                <tr><td colspan="6" class="muted">Chưa có khách hàng nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
