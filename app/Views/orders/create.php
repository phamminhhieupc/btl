<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Tao order</h2>
    <p class="muted">Test form (mặc định tạo 1 sản phẩm nội bộ vì form động cần JS).</p>
    <form method="post" action="?controller=order&action=store">
        <label>Mã Đơn Hàng</label>
        <input type="text" name="order_code" placeholder="Để trống để tự động tạo">
        <div class="row" style="margin-top:10px;">
            <div class="col"><label>Mã Khách Hàng</label><input type="number" name="customer_id"></div>
            <div class="col"><label>Giảm giá</label><input type="number" name="discount_amount"></div>
        </div>
        <button type="submit" style="margin-top:12px;">Tao don</button>
    </form>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
