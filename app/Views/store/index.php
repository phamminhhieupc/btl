<?php require ROOT_PATH . '/app/Views/layouts/store_header.php'; ?>

<?php
    $defaultImage = 'https://images.pexels.com/photos/4389919/pexels-photo-4389919.jpeg?auto=compress&cs=tinysrgb&w=900';
    $searchKeyword = trim((string)($keyword ?? ($_GET['keyword'] ?? '')));
    $featuredProducts = array_slice($products, 0, 12);

    $onlineRooms = [
        'https://images.pexels.com/photos/10099328/pexels-photo-10099328.jpeg?auto=compress&cs=tinysrgb&w=1400',
        'https://images.pexels.com/photos/7601104/pexels-photo-7601104.jpeg?auto=compress&cs=tinysrgb&w=1400',
        'https://images.pexels.com/photos/8186479/pexels-photo-8186479.jpeg?auto=compress&cs=tinysrgb&w=1400',
        'https://images.pexels.com/photos/18692328/pexels-photo-18692328.jpeg?auto=compress&cs=tinysrgb&w=1400',
    ];

    $heroImage = $onlineRooms[0];
    $productBackdrops = [
        $onlineRooms[0],
        $onlineRooms[1],
        $onlineRooms[2],
        $onlineRooms[3],
    ];

    $categories = [
        ['code' => 'QD', 'name' => 'Quạt đứng', 'count' => 12, 'image' => 'https://images.pexels.com/photos/4389919/pexels-photo-4389919.jpeg?auto=compress&cs=tinysrgb&w=600'],
        ['code' => 'QB', 'name' => 'Quạt để bàn', 'count' => 10, 'image' => 'https://images.pexels.com/photos/8102643/pexels-photo-8102643.jpeg?auto=compress&cs=tinysrgb&w=600'],
        ['code' => 'QT', 'name' => 'Quạt trần', 'count' => 8, 'image' => 'https://images.pexels.com/photos/10099328/pexels-photo-10099328.jpeg?auto=compress&cs=tinysrgb&w=600'],
        ['code' => 'QW', 'name' => 'Quạt treo tường', 'count' => 6, 'image' => 'https://images.pexels.com/photos/3204515/pexels-photo-3204515.jpeg?auto=compress&cs=tinysrgb&w=600'],
        ['code' => 'KC', 'name' => 'Quạt không cánh', 'count' => 7, 'image' => 'https://images.pexels.com/photos/8423024/pexels-photo-8423024.jpeg?auto=compress&cs=tinysrgb&w=600'],
    ];

    $gallery = [
        ['title' => 'Showroom phòng khách', 'text' => 'Không gian sáng, thoáng, hợp quạt trần và quạt đứng.', 'image' => $onlineRooms[2]],
        ['title' => 'Góc làm việc mát êm', 'text' => 'Quạt bàn, quạt mini, quạt tháp cho bàn học và văn phòng.', 'image' => $onlineRooms[3]],
        ['title' => 'Nhà mới hiện đại', 'text' => 'Quạt tiết kiệm điện, màu trung tính, dễ phối nội thất.', 'image' => $onlineRooms[1]],
        ['title' => 'Trưng bày cao cấp', 'text' => 'Ảnh lớn, rõ sản phẩm, tạo cảm giác cửa hàng chuyên nghiệp.', 'image' => $onlineRooms[0]],
    ];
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

    $totalStock = array_sum(array_map(static fn($product) => (int)($product['stock_qty'] ?? 0), $products));
    $availableProducts = count(array_filter($products, static fn($product) => (int)($product['stock_qty'] ?? 0) > 0));
?>

<style>
    body {
        background:
            radial-gradient(circle at 12% 8%, rgba(22, 163, 184, 0.16), transparent 28%),
            radial-gradient(circle at 88% 10%, rgba(255, 180, 80, 0.18), transparent 30%),
            linear-gradient(180deg, #fffaf2 0%, #f3f8fb 46%, #fffaf6 100%);
    }

    .store-3d {
        perspective: 1200px;
    }

    .hero-3d {
        min-height: 540px;
        position: relative;
        overflow: hidden;
        border-radius: 30px;
        border: 1px solid rgba(255, 255, 255, 0.72);
        background:
            linear-gradient(90deg, rgba(15, 23, 42, 0.74), rgba(15, 23, 42, 0.16)),
            url("<?= htmlspecialchars($heroImage) ?>") center/cover;
        box-shadow: 0 34px 80px rgba(15, 23, 42, 0.18);
        display: grid;
        grid-template-columns: minmax(0, 0.95fr) minmax(430px, 1.05fr);
        isolation: isolate;
    }

    .hero-3d::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(120deg, rgba(255,255,255,0.08), transparent 38%),
            repeating-linear-gradient(90deg, rgba(255,255,255,0.06) 0 1px, transparent 1px 78px);
        pointer-events: none;
        z-index: -1;
    }

    .hero-copy {
        padding: 78px 0 72px 76px;
        color: #fff;
        align-self: center;
    }

    .eyebrow-3d {
        display: inline-flex;
        align-items: center;
        min-height: 34px;
        padding: 0 16px;
        border-radius: 999px;
        border: 1px solid rgba(255,255,255,0.34);
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(10px);
        font-size: 13px;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .hero-copy h1 {
        max-width: 680px;
        font-size: clamp(46px, 5.4vw, 86px);
        line-height: 0.98;
        font-weight: 900;
        margin-bottom: 20px;
        text-shadow: 0 18px 34px rgba(0,0,0,0.26);
    }

    .hero-copy h1 span {
        color: #ffd08a;
    }

    .hero-copy p {
        max-width: 560px;
        color: rgba(255,255,255,0.86);
        font-size: 18px;
        margin-bottom: 30px;
    }

    .hero-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    .hero-actions .btn {
        box-shadow: 0 18px 34px rgba(0,0,0,0.18);
    }

    .hero-stage {
        position: relative;
        min-height: 540px;
        transform-style: preserve-3d;
    }

    .stage-ring {
        position: absolute;
        right: 76px;
        bottom: 58px;
        width: min(74%, 500px);
        aspect-ratio: 1 / 0.55;
        border-radius: 50%;
        background:
            radial-gradient(circle, rgba(255,255,255,0.92), rgba(255,255,255,0.26) 48%, transparent 70%);
        transform: rotateX(68deg) rotateZ(-8deg);
        box-shadow: 0 34px 60px rgba(0,0,0,0.28);
    }

    .hero-fan-main {
        position: absolute;
        right: 142px;
        bottom: 82px;
        width: min(58%, 420px);
        height: 420px;
        object-fit: contain;
        filter: drop-shadow(0 36px 28px rgba(0,0,0,0.32));
        transform: translateZ(90px) rotateY(-12deg);
        animation: floatFan 4.8s ease-in-out infinite;
    }

    .hero-fan-side {
        position: absolute;
        right: 32px;
        top: 58px;
        width: 180px;
        height: 180px;
        object-fit: contain;
        padding: 18px;
        border-radius: 26px;
        background: rgba(255,255,255,0.82);
        border: 1px solid rgba(255,255,255,0.9);
        box-shadow: 0 24px 50px rgba(0,0,0,0.18);
        transform: rotateY(-18deg) rotateX(8deg);
    }

    .floating-stat {
        position: absolute;
        left: 30px;
        bottom: 76px;
        width: 230px;
        padding: 20px;
        border-radius: 22px;
        color: #0f172a;
        background: rgba(255,255,255,0.84);
        border: 1px solid rgba(255,255,255,0.94);
        box-shadow: 0 24px 54px rgba(0,0,0,0.16);
        transform: rotateY(18deg) translateZ(46px);
    }

    .floating-stat strong {
        display: block;
        font-size: 34px;
        color: #a8793b;
        line-height: 1;
    }

    .floating-stat span {
        color: #475569;
        font-size: 13px;
        font-weight: 800;
    }

    @keyframes floatFan {
        0%, 100% { transform: translateY(0) translateZ(90px) rotateY(-12deg); }
        50% { transform: translateY(-14px) translateZ(90px) rotateY(-8deg); }
    }

    .category-strip-3d {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 16px;
        margin: 26px 0 34px;
    }

    .category-card-3d {
        min-height: 132px;
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        background: rgba(255,255,255,0.86);
        border: 1px solid rgba(255,255,255,0.82);
        box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px;
        transform-style: preserve-3d;
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .category-card-3d:hover {
        transform: translateY(-8px) rotateX(4deg);
        box-shadow: 0 28px 56px rgba(15, 23, 42, 0.14);
    }

    .category-card-3d img {
        width: 76px;
        height: 76px;
        object-fit: contain;
        filter: drop-shadow(0 15px 15px rgba(15,23,42,0.16));
    }

    .category-card-3d strong {
        display: block;
        font-size: 17px;
        line-height: 1.15;
    }

    .category-card-3d span {
        color: var(--muted);
        font-size: 13px;
        font-weight: 700;
    }

    .section-head-3d {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 18px;
        margin: 34px 2px 18px;
    }

    .section-head-3d h2 {
        font-size: clamp(28px, 3vw, 42px);
        color: #1f2937;
        line-height: 1.08;
    }

    .section-head-3d p {
        max-width: 620px;
        color: var(--muted);
        margin-top: 8px;
    }

    .view-all {
        color: #a8793b;
        text-decoration: none;
        font-weight: 900;
        white-space: nowrap;
    }

    .product-grid-3d {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .product-card-3d {
        position: relative;
        min-height: 430px;
        border-radius: 26px;
        padding: 14px;
        background: rgba(255,255,255,0.88);
        border: 1px solid rgba(255,255,255,0.92);
        box-shadow: 0 20px 44px rgba(15, 23, 42, 0.09);
        transform-style: preserve-3d;
        transition: transform .24s ease, box-shadow .24s ease;
    }

    .product-card-3d:hover {
        transform: translateY(-10px) rotateX(4deg) rotateY(-3deg);
        box-shadow: 0 32px 70px rgba(15, 23, 42, 0.16);
    }

    .product-scene {
        height: 210px;
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        background-size: cover;
        background-position: center;
        display: grid;
        place-items: center;
        isolation: isolate;
    }

    .product-scene::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(255,255,255,0.28), rgba(15,23,42,0.34));
        z-index: -1;
    }

    .product-scene::after {
        content: "";
        position: absolute;
        left: 16%;
        right: 16%;
        bottom: 18px;
        height: 28px;
        border-radius: 50%;
        background: rgba(0,0,0,0.28);
        filter: blur(12px);
        z-index: -1;
    }

    .product-scene img {
        max-width: 88%;
        max-height: 190px;
        object-fit: contain;
        filter: drop-shadow(0 24px 22px rgba(0,0,0,0.32));
        transition: transform .24s ease;
    }

    .product-card-3d:hover .product-scene img {
        transform: translateY(-8px) scale(1.06);
    }

    .product-badge {
        position: absolute;
        top: 24px;
        left: 24px;
        z-index: 2;
        min-height: 28px;
        padding: 0 11px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        background: #fff0ef;
        color: #d20d0d;
        border: 1px solid #ffc7c2;
        font-size: 12px;
        font-weight: 900;
    }

    .product-badge.new {
        background: #ebfff3;
        color: #15803d;
        border-color: #b7efc8;
    }

    .favorite {
        position: absolute;
        top: 22px;
        right: 22px;
        z-index: 2;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,0.76);
        background: rgba(255,255,255,0.78);
        font-size: 20px;
        cursor: pointer;
    }

    .product-body {
        padding: 16px 4px 0;
    }

    .product-title {
        min-height: 42px;
        display: block;
        color: var(--text-color);
        text-decoration: none;
        text-align: center;
        font-size: 17px;
        font-weight: 900;
        line-height: 1.24;
        margin-bottom: 12px;
    }

    .price-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 6px;
    }

    .product-price {
        color: #e00000;
        font-size: 20px;
        font-weight: 900;
    }

    .old-price {
        color: #8e8984;
        text-decoration: line-through;
        font-size: 13px;
    }

    .rating {
        text-align: center;
        color: #ffad00;
        font-size: 14px;
        margin-bottom: 12px;
    }

    .rating span {
        color: #6f6861;
        margin-left: 4px;
        font-size: 12px;
    }

    .product-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        margin: 0 0 12px;
    }

    .meta-chip {
        min-height: 34px;
        padding: 7px 9px;
        border-radius: 11px;
        background: #fffaf4;
        border: 1px solid var(--border);
        color: #5b3718;
        font-size: 12px;
        font-weight: 900;
        text-align: center;
    }

    .meta-chip.stock-ok {
        background: #ecfdf3;
        border-color: #bbf7d0;
        color: #15803d;
    }

    .meta-chip.stock-out {
        background: #fff0ef;
        border-color: #fecaca;
        color: #b42318;
    }

    .add-cart {
        width: 100%;
        min-height: 42px;
        border: 0;
        border-radius: 13px;
        background: linear-gradient(135deg, #a8793b, #d49a4e);
        color: #fff;
        font: inherit;
        font-size: 14px;
        font-weight: 900;
        cursor: pointer;
        box-shadow: 0 12px 24px rgba(168, 121, 59, 0.28);
        transition: transform .2s ease, filter .2s ease;
    }

    .add-cart:hover {
        transform: translateY(-2px);
        filter: brightness(0.95);
    }

    .gallery-3d {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr 0.8fr;
        grid-auto-rows: 230px;
        gap: 20px;
        margin-top: 18px;
    }

    .gallery-tile-3d {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        background: #111827;
        box-shadow: 0 24px 54px rgba(15, 23, 42, 0.14);
        color: #fff;
        transform-style: preserve-3d;
        transition: transform .24s ease, box-shadow .24s ease;
    }

    .gallery-tile-3d:first-child {
        grid-row: span 2;
    }

    .gallery-tile-3d:hover {
        transform: translateY(-8px) rotateX(3deg);
        box-shadow: 0 34px 72px rgba(15, 23, 42, 0.2);
    }

    .gallery-tile-3d img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.82;
        transition: transform .4s ease;
    }

    .gallery-tile-3d:hover img {
        transform: scale(1.06);
    }

    .gallery-copy {
        position: absolute;
        left: 22px;
        right: 22px;
        bottom: 22px;
        padding: 16px;
        border-radius: 18px;
        background: rgba(15, 23, 42, 0.62);
        border: 1px solid rgba(255,255,255,0.18);
        backdrop-filter: blur(12px);
    }

    .gallery-copy h3 {
        font-size: 20px;
        margin-bottom: 6px;
    }

    .gallery-copy p {
        color: rgba(255,255,255,0.8);
        font-size: 14px;
    }

    .benefits-3d {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-top: 28px;
    }

    .benefit-3d {
        padding: 22px;
        border-radius: 22px;
        background: rgba(255,255,255,0.9);
        border: 1px solid rgba(255,255,255,0.9);
        box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
    }

    .benefit-3d strong {
        display: block;
        font-size: 16px;
        margin-bottom: 4px;
    }

    .benefit-3d span {
        color: var(--muted);
        font-size: 13px;
    }

    .about-detail {
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(360px, .9fr);
        gap: 22px;
        margin-top: 24px;
    }

    .about-panel,
    .contact-panel {
        border-radius: 28px;
        background: rgba(255,255,255,0.92);
        border: 1px solid rgba(255,255,255,0.9);
        box-shadow: 0 24px 54px rgba(15, 23, 42, 0.10);
        padding: 28px;
    }

    .about-panel h2,
    .contact-panel h2 {
        margin: 0 0 10px;
        font-size: clamp(28px, 3vw, 42px);
        color: #1f2937;
    }

    .about-panel > p,
    .contact-panel > p {
        margin: 0 0 20px;
        color: var(--muted);
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .detail-box {
        min-height: 126px;
        padding: 18px;
        border-radius: 18px;
        background: #fffaf4;
        border: 1px solid var(--border);
    }

    .detail-box strong {
        display: block;
        margin-bottom: 7px;
        color: #5b3718;
        font-size: 17px;
    }

    .detail-box span {
        color: var(--muted);
        font-size: 14px;
    }

    .contact-list {
        display: grid;
        gap: 12px;
        margin: 18px 0 22px;
    }

    .contact-item {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        padding: 14px 16px;
        border-radius: 16px;
        background: #fffaf4;
        border: 1px solid var(--border);
        font-weight: 900;
    }

    .contact-item span {
        color: var(--muted);
        font-weight: 700;
    }

    .admin-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .order-detail-section {
        margin-top: 24px;
        border-radius: 28px;
        background: linear-gradient(135deg, rgba(255,255,255,0.94), rgba(255,250,244,0.88));
        border: 1px solid rgba(255,255,255,0.9);
        box-shadow: 0 24px 54px rgba(15, 23, 42, 0.10);
        padding: 28px;
    }

    .order-detail-section h2 {
        margin: 0 0 8px;
        font-size: clamp(28px, 3vw, 42px);
        color: #1f2937;
    }

    .order-detail-section > p {
        margin: 0 0 18px;
        color: var(--muted);
    }

    .order-flow {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .order-step {
        padding: 18px;
        border-radius: 18px;
        background: #fff;
        border: 1px solid var(--border);
        min-height: 142px;
    }

    .order-step em {
        display: inline-grid;
        place-items: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--primary);
        color: #fff;
        font-style: normal;
        font-weight: 900;
        margin-bottom: 10px;
    }

    .order-step strong {
        display: block;
        margin-bottom: 6px;
        font-size: 16px;
    }

    .order-step span {
        color: var(--muted);
        font-size: 14px;
    }

    .empty-state {
        grid-column: 1/-1;
        text-align: center;
        color: var(--muted);
        padding: 46px 16px;
        border: 1px dashed var(--border);
        border-radius: 18px;
        background: #fff;
    }

    @media (max-width: 1180px) {
        .hero-3d {
            grid-template-columns: 1fr;
        }

        .hero-copy {
            padding: 54px 38px 24px;
        }

        .hero-stage {
            min-height: 360px;
        }

        .category-strip-3d,
        .product-grid-3d,
        .benefits-3d,
        .about-detail,
        .order-flow {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .gallery-3d {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 720px) {
        .hero-3d {
            min-height: auto;
            border-radius: 22px;
        }

        .hero-copy {
            padding: 36px 22px 24px;
        }

        .hero-stage {
            min-height: 300px;
        }

        .hero-fan-main {
            right: 50%;
            transform: translateX(50%);
            width: 270px;
            height: 270px;
        }

        .hero-fan-side,
        .floating-stat {
            display: none;
        }

        .category-strip-3d,
        .product-grid-3d,
        .benefits-3d,
        .gallery-3d,
        .about-detail,
        .detail-grid,
        .order-flow {
            grid-template-columns: 1fr;
        }

        .gallery-3d {
            grid-auto-rows: 260px;
        }

        .gallery-tile-3d:first-child {
            grid-row: auto;
        }

        .section-head-3d {
            align-items: start;
            flex-direction: column;
        }
    }
</style>

<div class="store-3d">
    <section class="hero-3d">
        <div class="hero-copy">
            <div class="eyebrow-3d">Bộ sưu tập quạt 3D 2026</div>
            <h1>Không gian mát hơn, <span>nhìn đã hơn.</span></h1>
            <p>Kimson Fan bán đủ loại quạt đứng, quạt bàn, quạt trần, quạt treo tường, quạt không cánh và quạt điều hòa. Giao diện mới dùng nhiều ảnh showroom online để sản phẩm nhìn thật và hiện đại hơn.</p>
            <div class="hero-actions">
                <a href="#products" class="btn">Mua ngay</a>
                <a href="#gallery" class="btn btn-outline">Xem ảnh trưng bày</a>
            </div>
        </div>
        <div class="hero-stage">
            <div class="stage-ring"></div>
            <img class="hero-fan-main" src="<?= htmlspecialchars((string)($featuredProducts[0]['image_url'] ?? $defaultImage)) ?>" alt="Quạt Kimson">
            <img class="hero-fan-side" src="https://images.pexels.com/photos/8423024/pexels-photo-8423024.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Quạt không cánh Kimson">
            <div class="floating-stat">
                <strong><?= count($products) ?>+</strong>
                <span>Mẫu quạt đang bán, có tìm kiếm, chi tiết và thêm giỏ hàng.</span>
            </div>
        </div>
    </section>

    <section class="category-strip-3d" aria-label="Danh mục quạt">
        <?php foreach ($categories as $category): ?>
            <a href="#products" class="category-card-3d">
                <img src="<?= htmlspecialchars($category['image']) ?>" alt="<?= htmlspecialchars($category['name']) ?>">
                <span>
                    <strong><?= htmlspecialchars($category['name']) ?></strong>
                    <span><?= $category['count'] ?> sản phẩm</span>
                </span>
            </a>
        <?php endforeach; ?>
    </section>

    <section id="products">
        <div class="section-head-3d">
            <div>
                <h2><?= $searchKeyword !== '' ? 'Kết quả tìm kiếm' : 'Sản phẩm nổi bật' ?></h2>
                <p>
                    <?php if ($searchKeyword !== ''): ?>
                        Tìm thấy <?= count($featuredProducts) ?> sản phẩm phù hợp với "<?= htmlspecialchars($searchKeyword) ?>".
                        <a href="?controller=store&action=index#products" style="color: var(--primary); font-weight: 900;">Xóa lọc</a>
                    <?php else: ?>
                        Mỗi sản phẩm được đặt trong khung 3D với nền ảnh nội thất online, nhìn giống một gian hàng thật hơn.
                    <?php endif; ?>
                </p>
            </div>
            <a class="view-all" href="#products">Xem tất cả</a>
        </div>

        <div class="product-grid-3d">
            <?php foreach ($featuredProducts as $index => $product): ?>
                <?php
                    $discount = [10, 0, 15, 0, 8, 12, 0, 6, 18, 0, 5, 9][$index % 12];
                    $price = (float) $product['price'];
                    $oldPrice = $discount > 0 ? $price / (1 - ($discount / 100)) : 0;
                    $image = htmlspecialchars((string)($product['image_url'] ?: $defaultImage));
                    $backdrop = htmlspecialchars($productBackdrops[$index % count($productBackdrops)]);
                    $warrantyMonths = $warrantyBySku[(string)($product['sku'] ?? '')] ?? [12, 18, 24, 30, 36][$index % 5];
                ?>
                <article class="product-card-3d">
                    <?php if ((int)$product['stock_qty'] <= 0): ?>
                        <span class="product-badge">Hết</span>
                    <?php elseif ($discount > 0): ?>
                        <span class="product-badge">-<?= $discount ?>%</span>
                    <?php else: ?>
                        <span class="product-badge new">Mới</span>
                    <?php endif; ?>
                    <button class="favorite" type="button" aria-label="Yêu thích">♡</button>

                    <a href="?controller=store&action=show&id=<?= (int)$product['id'] ?>" class="product-scene" style="background-image: url('<?= $backdrop ?>');">
                        <img src="<?= $image ?>" alt="<?= htmlspecialchars((string)$product['name']) ?>">
                    </a>

                    <div class="product-body">
                        <a href="?controller=store&action=show&id=<?= (int)$product['id'] ?>" class="product-title">
                            <?= htmlspecialchars((string)$product['name']) ?>
                        </a>
                        <div class="price-row">
                            <span class="product-price"><?= number_format($price, 0, ',', '.') ?>đ</span>
                            <?php if ($oldPrice > 0): ?>
                                <span class="old-price"><?= number_format($oldPrice, 0, ',', '.') ?>đ</span>
                            <?php endif; ?>
                        </div>
                        <div class="rating">★★★★★<span>(<?= [54, 32, 28, 18, 41, 25, 16, 63, 21, 37, 44, 29][$index % 12] ?>)</span></div>

                        <div class="product-meta">
                            <span class="meta-chip">Bảo hành <?= $warrantyMonths ?> tháng</span>
                            <?php if ((int)$product['stock_qty'] > 0): ?>
                                <span class="meta-chip stock-ok">Còn <?= (int)$product['stock_qty'] ?> sản phẩm</span>
                            <?php else: ?>
                                <span class="meta-chip stock-out">Hết hàng</span>
                            <?php endif; ?>
                        </div>

                        <?php if ((int)$product['stock_qty'] > 0): ?>
                            <form action="?controller=store&action=add_to_cart" method="post">
                                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="add-cart">Thêm vào giỏ</button>
                            </form>
                        <?php else: ?>
                            <button class="add-cart" type="button" disabled>Hết hàng</button>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>

            <?php if (empty($featuredProducts)): ?>
                <p class="empty-state">Hiện chưa có sản phẩm nào.</p>
            <?php endif; ?>
        </div>
    </section>

    <section id="gallery">
        <div class="section-head-3d">
            <div>
                <h2>Ảnh showroom online</h2>
                <p>Thêm nhiều ảnh không gian thật trên mạng để trang bán quạt có cảm giác đầy đủ, hiện đại và dễ hình dung khi đặt trong phòng.</p>
            </div>
        </div>
        <div class="gallery-3d">
            <?php foreach ($gallery as $item): ?>
                <article class="gallery-tile-3d">
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                    <div class="gallery-copy">
                        <h3><?= htmlspecialchars($item['title']) ?></h3>
                        <p><?= htmlspecialchars($item['text']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="benefits-3d" id="about">
        <div class="benefit-3d"><strong>Giao hàng miễn phí</strong><span>Cho đơn từ 1.000.000đ, giao nhanh toàn quốc.</span></div>
        <div class="benefit-3d"><strong>Bảo hành chính hãng</strong><span>Hỗ trợ bảo hành lên đến 24 tháng.</span></div>
        <div class="benefit-3d"><strong>Đổi trả dễ dàng</strong><span>Đổi trả trong 7 ngày nếu sản phẩm lỗi.</span></div>
        <div class="benefit-3d"><strong>Hỗ trợ 24/7</strong><span>Hotline: 0123 456 789.</span></div>
    </section>

    <section class="about-detail">
        <div class="about-panel">
            <h2>Giới thiệu & chính sách bán hàng</h2>
            <p>Kimson Fan bán các loại quạt gia dụng, quạt văn phòng và quạt công nghiệp. Thông tin đơn hàng, bảo hành, số lượng tồn kho được hiển thị rõ để khách dễ kiểm tra trước khi thanh toán.</p>

            <div class="detail-grid">
                <div class="detail-box">
                    <strong>Chi tiết đơn hàng</strong>
                    <span>Giỏ hàng hiển thị tên sản phẩm, đơn giá, số lượng, thành tiền, tổng cộng, thông tin nhận hàng và phương thức thanh toán.</span>
                </div>
                <div class="detail-box">
                    <strong>Bảo hành</strong>
                    <span>Thời hạn bảo hành thay đổi theo từng dòng quạt: 6, 12, 18, 24, 30 hoặc 36 tháng. Khách giữ mã đơn để đối chiếu.</span>
                </div>
                <div class="detail-box">
                    <strong>Số lượng</strong>
                    <span>Hiện có <?= (int)$availableProducts ?> mẫu còn hàng với tổng <?= (int)$totalStock ?> sản phẩm trong kho.</span>
                </div>
                <div class="detail-box">
                    <strong>Còn hàng hay không</strong>
                    <span>Nếu hết hàng, nút thêm giỏ sẽ bị khóa. Nếu còn hàng, khách có thể thêm vào giỏ và thanh toán.</span>
                </div>
            </div>
        </div>

        <div class="contact-panel" id="contact">
            <h2>Liên hệ admin</h2>
            <p>Cần hỏi về đơn hàng, bảo hành, tồn kho hoặc muốn đổi thông tin giao hàng thì liên hệ quản trị cửa hàng.</p>

            <div class="contact-list">
                <div class="contact-item"><span>Hotline</span><strong>0123 456 789</strong></div>
                <div class="contact-item"><span>Email</span><strong>admin@kimsonfan.vn</strong></div>
                <div class="contact-item"><span>Thời gian</span><strong>08:00 - 21:00</strong></div>
                <div class="contact-item"><span>Địa chỉ</span><strong>Kimson Fan Store</strong></div>
            </div>

            <div class="admin-actions">
                <a class="btn" href="tel:0123456789">Gọi admin</a>
                <a class="btn btn-outline" href="mailto:admin@kimsonfan.vn">Gửi email</a>
                <a class="btn btn-outline" href="?controller=auth&action=login">Đăng nhập admin</a>
            </div>
        </div>
    </section>

    <section class="order-detail-section">
        <h2>Chi tiết đơn hàng khi thanh toán</h2>
        <p>Khách hàng có thể kiểm tra lại toàn bộ đơn trước khi đặt. Sau khi xác nhận, đơn chuyển sang trạng thái chờ admin xử lý.</p>

        <div class="order-flow">
            <div class="order-step">
                <em>1</em>
                <strong>Kiểm tra giỏ hàng</strong>
                <span>Xem sản phẩm, số lượng, đơn giá, thành tiền và tổng cộng trước khi thanh toán.</span>
            </div>
            <div class="order-step">
                <em>2</em>
                <strong>Nhập thông tin nhận hàng</strong>
                <span>Họ tên, số điện thoại, email, địa chỉ và ghi chú giao hàng được lưu cùng đơn.</span>
            </div>
            <div class="order-step">
                <em>3</em>
                <strong>Chọn thanh toán</strong>
                <span>Hỗ trợ thanh toán khi nhận hàng, chuyển khoản, thẻ ngân hàng hoặc ví điện tử.</span>
            </div>
            <div class="order-step">
                <em>4</em>
                <strong>Theo dõi bảo hành</strong>
                <span>Mỗi sản phẩm có thời hạn bảo hành riêng, admin tra cứu bằng mã đơn khi khách cần hỗ trợ.</span>
            </div>
        </div>
    </section>
</div>

<span id="news"></span>

<?php require ROOT_PATH . '/app/Views/layouts/store_footer.php'; ?>
