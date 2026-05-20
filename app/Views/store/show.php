<?php require ROOT_PATH . '/app/Views/layouts/store_header.php'; ?>

<style>
    .product-detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        background: var(--card-bg);
        border-radius: 24px;
        padding: 40px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
    }
    
    @media (max-width: 768px) {
        .product-detail { grid-template-columns: 1fr; padding: 20px; }
    }

    .detail-image {
        background: #F0EFEB;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
    }

    .detail-image img {
        max-width: 100%;
        max-height: 500px;
        object-fit: contain;
    }

    .detail-content {
        display: flex;
        flex-direction: column;
    }

    .detail-brand {
        color: var(--primary);
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .detail-title {
        font-size: 42px;
        font-weight: 300;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .detail-price {
        font-size: 32px;
        font-weight: 400;
        color: var(--text-color);
        margin-bottom: 30px;
        padding-bottom: 30px;
        border-bottom: 1px solid var(--border);
    }

    .detail-specs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 40px;
    }

    .spec-item {
        background: #F9F8F6;
        padding: 16px;
        border-radius: 12px;
    }

    .spec-label {
        font-size: 13px;
        color: #7A756D;
        margin-bottom: 4px;
    }

    .spec-value {
        font-size: 16px;
        font-weight: 500;
    }

    .add-to-cart-form {
        margin-top: auto;
        display: flex;
        gap: 15px;
    }

    .qty-input {
        width: 80px;
        padding: 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-family: inherit;
        font-size: 16px;
        text-align: center;
    }
    
    .add-btn {
        flex-grow: 1;
        font-size: 18px;
        padding: 16px;
        display: flex;
        justify-content: center;
        align-items: center;
    }
</style>

<div class="product-detail">
    <div class="detail-image">
        <img src="<?= htmlspecialchars((string)$product['image_url']) ?: 'https://images.unsplash.com/photo-1599839619722-39751411ea63?q=80&w=800&auto=format&fit=crop' ?>" alt="<?= htmlspecialchars((string)$product['name']) ?>">
    </div>
    <div class="detail-content">
        <div class="detail-brand"><?= htmlspecialchars((string)$product['brand']) ?: 'Kimson' ?></div>
        <h1 class="detail-title"><?= htmlspecialchars((string)$product['name']) ?></h1>
        <div class="detail-price"><?= number_format($product['price'], 0, ',', '.') ?>đ</div>
        
        <div class="detail-specs">
            <div class="spec-item">
                <div class="spec-label">Mã sản phẩm (SKU)</div>
                <div class="spec-value"><?= htmlspecialchars((string)$product['sku']) ?></div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Tình trạng</div>
                <div class="spec-value" style="color: <?= $product['stock_qty'] > 0 ? '#1E4620' : '#991B1B' ?>">
                    <?= $product['stock_qty'] > 0 ? 'Còn ' . $product['stock_qty'] . ' sản phẩm' : 'Hết hàng' ?>
                </div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Công suất</div>
                <div class="spec-value"><?= htmlspecialchars((string)$product['power_w']) ?>W</div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Cấp độ gió</div>
                <div class="spec-value"><?= htmlspecialchars((string)$product['wind_levels']) ?> cấp</div>
            </div>
        </div>

        <?php if ($product['stock_qty'] > 0): ?>
            <form action="?controller=store&action=add_to_cart" method="post" class="add-to-cart-form">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock_qty'] ?>" class="qty-input">
                <button type="submit" class="btn add-btn">Thêm vào giỏ</button>
            </form>
        <?php else: ?>
            <div style="padding: 20px; background: #F9F8F6; text-align: center; border-radius: 12px; color: #7A756D;">
                Sản phẩm hiện đang tạm hết hàng.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/store_footer.php'; ?>
