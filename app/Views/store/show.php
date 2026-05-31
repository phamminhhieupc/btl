<?php require ROOT_PATH . '/app/Views/layouts/store_header.php'; ?>

<?php
    $image = htmlspecialchars((string)($product['image_url'] ?: 'https://images.pexels.com/photos/4389919/pexels-photo-4389919.jpeg?auto=compress&cs=tinysrgb&w=900'));
    $warrantyBySku = [
        'KF-01' => 24,
        'KF-02' => 12,
        'KF-03' => 36,
        'KF-04' => 18,
        'KF-05' => 30,
        'KF-06' => 24,
        'KF-07' => 18,
        'KF-08' => 6,
        'KF-09' => 36,
        'KF-10' => 12,
        'KF-11' => 24,
        'KF-12' => 12,
    ];
    $warrantyMonths = $warrantyBySku[(string)($product['sku'] ?? '')] ?? 12;
?>

<style>
    .product-detail {
        display: grid;
        grid-template-columns: minmax(320px, 0.9fr) minmax(0, 1.1fr);
        gap: 42px;
        background: var(--card-bg);
        border-radius: 24px;
        padding: 34px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
    }

    .detail-image {
        min-height: 480px;
        position: relative;
        overflow: hidden;
        background:
            linear-gradient(180deg, rgba(255,255,255,0.30), rgba(15,23,42,0.30)),
            url("https://images.pexels.com/photos/10099328/pexels-photo-10099328.jpeg?auto=compress&cs=tinysrgb&w=1000") center/cover;
        border: 1px solid rgba(255,255,255,0.86);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 36px;
        perspective: 1000px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.82), 0 26px 60px rgba(15,23,42,0.12);
    }

    .detail-image::before {
        content: "";
        position: absolute;
        left: 12%;
        right: 12%;
        bottom: 42px;
        height: 58px;
        border-radius: 50%;
        background: rgba(0,0,0,0.26);
        filter: blur(18px);
        transform: rotateX(66deg);
    }

    .detail-image::after {
        content: "";
        position: absolute;
        width: 66%;
        aspect-ratio: 1 / .34;
        bottom: 34px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,255,255,0.88), rgba(255,255,255,0.22) 52%, transparent 70%);
        transform: rotateX(68deg);
    }

    .detail-image img {
        position: relative;
        z-index: 1;
        max-width: 100%;
        max-height: 430px;
        object-fit: contain;
        filter: drop-shadow(0 34px 28px rgba(0, 0, 0, 0.30));
        transform: rotateY(-10deg) translateZ(50px);
        animation: detailFanFloat 4.8s ease-in-out infinite;
    }

    @keyframes detailFanFloat {
        0%, 100% { transform: translateY(0) rotateY(-10deg) translateZ(50px); }
        50% { transform: translateY(-12px) rotateY(-4deg) translateZ(68px); }
    }

    .detail-content {
        display: flex;
        flex-direction: column;
    }

    .detail-brand {
        color: var(--primary);
        text-transform: uppercase;
        font-weight: 900;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .detail-title {
        font-size: clamp(34px, 4vw, 52px);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 16px;
    }

    .detail-price {
        font-size: 34px;
        font-weight: 900;
        color: #d00000;
        margin-bottom: 24px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--border);
    }

    .detail-description {
        color: var(--muted);
        margin-bottom: 24px;
        max-width: 620px;
    }

    .detail-specs {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 30px;
    }

    .spec-item {
        background: #fffaf4;
        border: 1px solid var(--border);
        padding: 16px;
        border-radius: 14px;
    }

    .spec-label {
        font-size: 13px;
        color: var(--muted);
        margin-bottom: 4px;
        font-weight: 700;
    }

    .spec-value {
        font-size: 17px;
        font-weight: 900;
    }

    .add-to-cart-form {
        margin-top: auto;
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    .qty-input {
        width: 92px;
        min-height: 48px;
        padding: 12px;
        border: 1px solid var(--border);
        border-radius: 12px;
        font: inherit;
        font-size: 16px;
        text-align: center;
    }

    .add-btn {
        flex: 1;
        min-width: 220px;
    }

    .detail-note {
        margin-top: 18px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .detail-note div {
        border-radius: 14px;
        background: #fffaf4;
        border: 1px solid var(--border);
        padding: 14px;
        font-weight: 800;
        color: var(--primary-dark);
    }

    @media (max-width: 900px) {
        .product-detail {
            grid-template-columns: 1fr;
            padding: 20px;
        }

        .detail-image { min-height: 340px; }
        .detail-note { grid-template-columns: 1fr; }
    }
</style>

<div class="product-detail">
    <div class="detail-image">
        <img src="<?= $image ?>" alt="<?= htmlspecialchars((string)$product['name']) ?>">
    </div>
    <div class="detail-content">
        <div class="detail-brand"><?= htmlspecialchars((string)($product['brand'] ?: 'Kimson')) ?></div>
        <h1 class="detail-title"><?= htmlspecialchars((string)$product['name']) ?></h1>
        <div class="detail-price"><?= number_format((float)$product['price'], 0, ',', '.') ?>đ</div>
        <p class="detail-description">
            Mẫu quạt phù hợp cho gia đình, văn phòng và cửa hàng. Thiết kế bền, dễ vệ sinh, vận hành ổn định và tiết kiệm điện.
        </p>

        <div class="detail-specs">
            <div class="spec-item">
                <div class="spec-label">Mã sản phẩm</div>
                <div class="spec-value"><?= htmlspecialchars((string)$product['sku']) ?></div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Tình trạng</div>
                <div class="spec-value" style="color: <?= $product['stock_qty'] > 0 ? '#15803d' : '#b91c1c' ?>">
                    <?= $product['stock_qty'] > 0 ? 'Còn ' . (int)$product['stock_qty'] . ' sản phẩm' : 'Hết hàng' ?>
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
            <div class="spec-item">
                <div class="spec-label">Bảo hành</div>
                <div class="spec-value"><?= $warrantyMonths ?> tháng</div>
            </div>
            <div class="spec-item">
                <div class="spec-label">Thanh toán</div>
                <div class="spec-value">COD / chuyển khoản</div>
            </div>
        </div>

        <?php if ($product['stock_qty'] > 0): ?>
            <form action="?controller=store&action=add_to_cart" method="post" class="add-to-cart-form">
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                <input type="number" name="quantity" value="1" min="1" max="<?= (int)$product['stock_qty'] ?>" class="qty-input">
                <button type="submit" class="btn add-btn">Thêm vào giỏ</button>
            </form>
        <?php else: ?>
            <div style="padding: 18px; background: #fff0ef; border: 1px solid #ffd0cc; border-radius: 14px; color: #b42318; font-weight: 800;">
                Sản phẩm hiện đang tạm hết hàng.
            </div>
        <?php endif; ?>

        <div class="detail-note">
            <div>Bảo hành <?= $warrantyMonths ?> tháng</div>
            <div>Giao nhanh toàn quốc</div>
            <div>Đổi trả trong 7 ngày</div>
        </div>
    </div>
</div>

<?php require ROOT_PATH . '/app/Views/layouts/store_footer.php'; ?>
