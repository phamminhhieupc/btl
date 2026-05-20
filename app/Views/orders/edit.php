<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Cap nhat order</h2>
    <form method="post" action="?controller=order&action=update&id=<?= (int)($item['id']) ?>">
        <label>Trạng thái</label>
        <select name="status">
            <option value="pending" <?= $item['status'] === 'pending' ? 'selected' : '' ?>>Chờ xử lý</option>
            <option value="confirmed" <?= $item['status'] === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
            <option value="shipping" <?= $item['status'] === 'shipping' ? 'selected' : '' ?>>Đang giao</option>
            <option value="completed" <?= $item['status'] === 'completed' ? 'selected' : '' ?>>Đã hoàn thành</option>
            <option value="cancelled" <?= $item['status'] === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
        </select>
        <label style="margin-top:10px;">Trạng thái thanh toán</label>
        <select name="payment_status">
            <option value="unpaid" <?= $item['payment_status'] === 'unpaid' ? 'selected' : '' ?>>Chưa thanh toán</option>
            <option value="paid" <?= $item['payment_status'] === 'paid' ? 'selected' : '' ?>>Đã thanh toán</option>
            <option value="refunded" <?= $item['payment_status'] === 'refunded' ? 'selected' : '' ?>>Đã hoàn tiền</option>
        </select>
        <button type="submit" style="margin-top:12px;">Cap nhat</button>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
