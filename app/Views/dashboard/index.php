<?php require ROOT_PATH . '/app/Views/layouts/header.php'; ?>
<section class="card">
    <h2>Dashboard</h2>
    <p class="muted">Trang tong quan he thong ban quat.</p>
</section>
<section class="row">
    <div class="col card">
        <h3>Products</h3>
        <p class="muted">Quan ly danh sach san pham.</p>
        <a class="btn" href="?controller=product&action=index">Mo module</a>
    </div>
    <div class="col card">
        <h3>Orders</h3>
        <p class="muted">Theo doi don hang va trang thai.</p>
        <a class="btn" href="?controller=order&action=index">Mo module</a>
    </div>
    <div class="col card">
        <h3>Customers</h3>
        <p class="muted">Thong tin khach hang.</p>
        <a class="btn" href="?controller=customer&action=index">Mo module</a>
    </div>
</section>
<?php require ROOT_PATH . '/app/Views/layouts/footer.php'; ?>
