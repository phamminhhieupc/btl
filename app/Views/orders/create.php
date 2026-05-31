<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>

<section class="card">
    <h2>Tạo đơn hàng</h2>
    <p class="muted">Chọn khách hàng và sản phẩm để tạo đơn bán quạt. Form hỗ trợ một dòng sản phẩm cho bài demo.</p>

    <form method="post" action="?controller=order&action=store">
        <div class="row">
            <div class="col-6">
                <label>Mã đơn hàng</label>
                <input type="text" name="order_code" placeholder="Để trống để tự tạo">
            </div>
            <div class="col-6">
                <label>Khách hàng</label>
                <select name="customer_id">
                    <option value="">Khách lẻ</option>
                    <?php foreach (($customers ?? []) as $customer): ?>
                        <option value="<?= (int)$customer['id'] ?>"><?= htmlspecialchars((string)$customer['full_name']) ?> - <?= htmlspecialchars((string)$customer['phone']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col-6">
                <label>Sản phẩm</label>
                <select name="items[0][product_id]" id="order-product" required>
                    <option value="">Chọn sản phẩm</option>
                    <?php foreach (($products ?? []) as $product): ?>
                        <option value="<?= (int)$product['id'] ?>" data-price="<?= (float)$product['price'] ?>">
                            <?= htmlspecialchars((string)$product['name']) ?> - <?= number_format((float)$product['price'], 0, ',', '.') ?>đ
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col">
                <label>Số lượng</label>
                <input type="number" name="items[0][quantity]" value="1" min="1" required>
            </div>
            <div class="col">
                <label>Đơn giá</label>
                <input type="number" name="items[0][unit_price]" id="order-unit-price" min="0" step="1000" required>
            </div>
            <div class="col">
                <label>Giảm giá dòng</label>
                <input type="number" name="items[0][discount_amount]" value="0" min="0" step="1000">
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col">
                <label>Giảm giá đơn</label>
                <input type="number" name="discount_amount" value="0" min="0" step="1000">
            </div>
            <div class="col">
                <label>Phương thức thanh toán</label>
                <select name="payment_method">
                    <option value="cash">Tiền mặt</option>
                    <option value="bank_transfer">Chuyển khoản</option>
                    <option value="card">Thẻ</option>
                    <option value="e_wallet">Ví điện tử</option>
                </select>
            </div>
            <div class="col">
                <label>Trạng thái thanh toán</label>
                <select name="payment_status">
                    <option value="unpaid">Chưa thanh toán</option>
                    <option value="paid">Đã thanh toán</option>
                </select>
            </div>
        </div>

        <div class="row" style="margin-top:16px;">
            <div class="col-12">
                <label>Ghi chú</label>
                <textarea name="note" placeholder="Ghi chú giao hàng, bảo hành, màu sắc..."></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Tạo đơn</button>
            <a class="btn secondary" href="?controller=order&action=index">Quay lại</a>
        </div>
    </form>
</section>

<script>
    const productSelect = document.getElementById('order-product');
    const unitPriceInput = document.getElementById('order-unit-price');
    productSelect?.addEventListener('change', () => {
        const price = productSelect.selectedOptions[0]?.dataset.price || '';
        unitPriceInput.value = price ? Math.round(Number(price)) : '';
    });
</script>

<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
