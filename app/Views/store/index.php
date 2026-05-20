<?php require ROOT_PATH . '/app/Views/layouts/store_header.php'; ?>

<div class="hero">
    <h1>Làn gió tự nhiên.</h1>
    <p>Khám phá bộ sưu tập quạt cao cấp với thiết kế tối giản, mang lại luồng gió êm ái và không gian thanh tịnh cho ngôi nhà của bạn.</p>
</div>

<style>
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
    }

    .product-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        transition: var(--transition);
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow);
    }

    .product-image {
        height: 250px;
        background: #F0EFEB;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }
    
    .product-image img {
        max-width: 80%;
        max-height: 80%;
        object-fit: contain;
        transition: var(--transition);
    }

    .product-card:hover .product-image img {
        transform: scale(1.05);
    }

    .product-info {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .product-brand {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--primary);
        margin-bottom: 8px;
    }

    .product-title {
        font-size: 20px;
        font-weight: 500;
        color: var(--text-color);
        text-decoration: none;
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .product-title:hover {
        color: var(--primary);
    }

    .product-bottom {
        margin-top: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 20px;
        border-top: 1px solid var(--border);
    }

    .product-price {
        font-size: 22px;
        font-weight: 400;
    }

    .badge {
        position: absolute;
        top: 16px;
        right: 16px;
        background: var(--text-color);
        color: #fff;
        font-size: 12px;
        padding: 4px 12px;
        border-radius: 20px;
    }
</style>

<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <a href="?controller=store&action=show&id=<?= $product['id'] ?>" class="product-image">
                <?php if ($product['stock_qty'] <= 0): ?>
                    <span class="badge" style="background:#dc2626;">Hết hàng</span>
                <?php endif; ?>
                <!-- Dummy image if not exists -->
                <img src="<?= htmlspecialchars((string)$product['image_url']) ?: 'https://images.unsplash.com/photo-1599839619722-39751411ea63?q=80&w=600&auto=format&fit=crop' ?>" alt="<?= htmlspecialchars((string)$product['name']) ?>">
            </a>
            <div class="product-info">
                <div class="product-brand"><?= htmlspecialchars((string)$product['brand']) ?: 'Kimson' ?></div>
                <a href="?controller=store&action=show&id=<?= $product['id'] ?>" class="product-title"><?= htmlspecialchars((string)$product['name']) ?></a>
                <div class="product-bottom">
                    <span class="product-price"><?= number_format($product['price'], 0, ',', '.') ?>đ</span>
                    <a href="?controller=store&action=show&id=<?= $product['id'] ?>" class="btn btn-outline" style="padding: 8px 16px;">Chi tiết</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    
    <?php if (empty($products)): ?>
        <p style="grid-column: 1/-1; text-align: center; color: #7A756D; padding: 50px 0;">Hiện chưa có sản phẩm nào.</p>
    <?php endif; ?>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/store_footer.php'; ?>
