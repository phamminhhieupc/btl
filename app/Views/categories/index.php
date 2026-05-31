<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <div style="display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap;">
        <div>
            <h2>Danh mục quạt</h2>
            <p class="muted">Phân nhóm sản phẩm để cửa hàng dễ tìm kiếm và quản lý.</p>
        </div>
        <a class="btn" href="?controller=category&action=create">Thêm danh mục</a>
    </div>

    <div class="table-wrap" style="margin-top:16px;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= (int)$item['id'] ?></td>
                    <td><strong><?= htmlspecialchars((string)$item['name']) ?></strong></td>
                    <td class="muted"><?= htmlspecialchars((string)$item['description']) ?></td>
                    <td>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                            <a class="btn secondary" href="?controller=category&action=show&id=<?= (int)$item['id'] ?>">Xem</a>
                            <a class="btn secondary" href="?controller=category&action=edit&id=<?= (int)$item['id'] ?>">Sửa</a>
                            <a class="btn danger" href="?controller=category&action=delete&id=<?= (int)$item['id'] ?>">Xóa</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($items)): ?>
                <tr><td colspan="4" class="muted">Chưa có danh mục nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
