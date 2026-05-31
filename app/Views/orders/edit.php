<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Cập nhật đơn hàng</h2>
    <p class="muted">Mã đơn: <strong><?= htmlspecialchars((string)$item['order_code']) ?></strong></p>

    <form method="post" action="?controller=order&action=update&id=<?= (int)$item['id'] ?>">
        <div class="row">
            <div class="col-6">
                <label>Khách hàng</label>
                <select name="customer_id">
                    <option value="">Khách lẻ</option>
                    <?php foreach (($customers ?? []) as $customer): ?>
                        <option value="<?= (int)$customer['id'] ?>" <?= (string)$item['customer_id'] === (string)$customer['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string)$customer['full_name']) ?> - <?= htmlspecialchars((string)$customer['phone']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6">
                <label>Trạng thái đơn hàng</label>
                <select name="status">
                    <option value="pending" <?= $item['status'] === 'pending' ? 'selected' : '' ?>>Chờ xử lý</option>
                    <option value="confirmed" <?= $item['status'] === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
                    <option value="shipping" <?= $item['status'] === 'shipping' ? 'selected' : '' ?>>Đang giao</option>
                    <option value="completed" <?= $item['status'] === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
                    <option value="cancelled" <?= $item['status'] === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                </select>
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col">
                <label>Giảm giá đơn</label>
                <input type="number" name="discount_amount" value="<?= htmlspecialchars((string)$item['discount_amount']) ?>" min="0" step="1000">
            </div>
            <div class="col">
                <label>Phương thức thanh toán</label>
                <select name="payment_method">
                    <option value="cash" <?= $item['payment_method'] === 'cash' ? 'selected' : '' ?>>Tiền mặt</option>
                    <option value="bank_transfer" <?= $item['payment_method'] === 'bank_transfer' ? 'selected' : '' ?>>Chuyển khoản</option>
                    <option value="card" <?= $item['payment_method'] === 'card' ? 'selected' : '' ?>>Thẻ</option>
                    <option value="e_wallet" <?= $item['payment_method'] === 'e_wallet' ? 'selected' : '' ?>>Ví điện tử</option>
                </select>
            </div>
            <div class="col">
                <label>Trạng thái thanh toán</label>
                <select name="payment_status">
                    <option value="unpaid" <?= $item['payment_status'] === 'unpaid' ? 'selected' : '' ?>>Chưa thanh toán</option>
                    <option value="paid" <?= $item['payment_status'] === 'paid' ? 'selected' : '' ?>>Đã thanh toán</option>
                    <option value="refunded" <?= $item['payment_status'] === 'refunded' ? 'selected' : '' ?>>Đã hoàn tiền</option>
                </select>
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col-12">
                <label>Ghi chú</label>
                <textarea name="note"><?= htmlspecialchars((string)$item['note']) ?></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Cập nhật</button>
            <a class="btn secondary" href="?controller=order&action=index">Quay lại</a>
        </div>
    </form>
</section>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
