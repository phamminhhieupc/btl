<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kimson Fan Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #fffdf9;
            --text-color: #15110c;
            --muted: #756c61;
            --primary: #a8793b;
            --primary-dark: #7e5528;
            --primary-soft: #f6efe6;
            --card-bg: #ffffff;
            --border: #eee4d8;
            --shadow: 0 18px 48px rgba(57, 39, 21, 0.09);
            --transition: all 0.22s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: "Outfit", "Inter", Arial, sans-serif;
            background:
                radial-gradient(circle at 8% 12%, rgba(168, 121, 59, 0.08), transparent 28%),
                radial-gradient(circle at 92% 18%, rgba(214, 184, 139, 0.18), transparent 30%),
                var(--bg-color);
            color: var(--text-color);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; }

        .top-bar {
            background: linear-gradient(90deg, #f7efe5, #fffaf3);
            border-bottom: 1px solid var(--border);
            color: #745124;
            font-size: 13px;
        }

        .top-bar-inner {
            max-width: 1440px;
            margin: 0 auto;
            padding: 10px 28px;
            display: grid;
            grid-template-columns: repeat(3, 1fr) auto;
            gap: 18px;
            align-items: center;
        }

        .top-item {
            display: flex;
            align-items: center;
            gap: 9px;
            white-space: nowrap;
            font-weight: 600;
        }

        .top-social {
            display: flex;
            gap: 14px;
            color: #15110c;
            font-weight: 800;
        }

        header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 253, 249, 0.94);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(238, 228, 216, 0.72);
        }

        .header-inner {
            max-width: 1440px;
            margin: 0 auto;
            padding: 20px 28px;
            display: grid;
            grid-template-columns: auto minmax(280px, 1fr) auto auto;
            gap: 28px;
            align-items: center;
        }

        .logo {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1.4px;
            text-decoration: none;
            white-space: nowrap;
        }

        .logo span { color: var(--primary); }

        .search-box {
            max-width: 420px;
            width: 100%;
            justify-self: center;
            display: flex;
            border: 1px solid var(--border);
            border-radius: 999px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 12px 28px rgba(64, 42, 20, 0.05);
        }

        .search-box input {
            width: 100%;
            border: 0;
            outline: 0;
            padding: 15px 20px;
            font: inherit;
            color: var(--text-color);
            background: transparent;
        }

        .search-box button {
            width: 56px;
            border: 0;
            background: var(--primary);
            color: #fff;
            font-size: 20px;
            cursor: pointer;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
        }

        .nav-links a {
            text-decoration: none;
            padding: 8px 0;
            transition: var(--transition);
        }

        .nav-links a:hover,
        .nav-links .active {
            color: var(--primary);
        }

        .nav-links .active {
            border-bottom: 2px solid var(--primary);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            padding: 0 18px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: #fff;
            text-decoration: none;
            font-weight: 800;
            transition: var(--transition);
        }

        .pill-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(57, 39, 21, 0.08);
        }

        .cart-btn {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .cart-btn:hover { background: var(--primary-dark); }

        .container {
            max-width: 1440px;
            margin: 0 auto;
            padding: 26px 28px 44px;
            min-height: 70vh;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin: 0 0 20px;
            font-weight: 700;
        }

        .alert-success {
            background: #eef8ee;
            color: #1e6b26;
            border: 1px solid #cae8ca;
        }

        .alert-error {
            background: #fff0ef;
            color: #b42318;
            border: 1px solid #ffd0cc;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 46px;
            padding: 0 26px;
            border-radius: 13px;
            border: 1px solid var(--primary);
            background: var(--primary);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 800;
            text-decoration: none;
            transition: var(--transition);
        }

        .btn:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-outline {
            background: rgba(255, 255, 255, 0.78);
            color: var(--text-color);
            border-color: #dccdbc;
        }

        .btn-outline:hover {
            background: #fff;
            color: var(--primary-dark);
            border-color: var(--primary);
        }

        @media (max-width: 1120px) {
            .top-bar-inner {
                grid-template-columns: 1fr 1fr;
            }

            .top-social { display: none; }

            .header-inner {
                grid-template-columns: 1fr auto;
                gap: 16px;
            }

            .search-box,
            .nav-links {
                grid-column: 1 / -1;
                max-width: none;
            }

            .nav-links {
                overflow-x: auto;
                padding-bottom: 4px;
            }
        }

        @media (max-width: 720px) {
            .top-bar { display: none; }

            .header-inner,
            .container {
                padding-left: 16px;
                padding-right: 16px;
            }

            .header-inner {
                display: flex;
                flex-direction: column;
                align-items: stretch;
            }

            .header-actions {
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <div class="top-bar-inner">
            <div class="top-item">Giao hàng miễn phí cho đơn từ 1.000.000đ</div>
            <div class="top-item">Bảo hành chính hãng đến 24 tháng</div>
            <div class="top-item">Hỗ trợ 24/7: 0123 456 789</div>
            <div class="top-social"><span>FB</span><span>IG</span><span>TT</span></div>
        </div>
    </div>

    <header>
        <div class="header-inner">
            <a href="?controller=store&action=index" class="logo">Kimson Fan<span>.</span></a>

            <form class="search-box" action="?controller=store&action=index" method="get">
                <input type="hidden" name="controller" value="store">
                <input type="hidden" name="action" value="index">
                <input type="search" name="keyword" placeholder="Tìm kiếm quạt, thương hiệu..." value="<?= htmlspecialchars((string)($_GET['keyword'] ?? '')) ?>">
                <button type="submit" aria-label="Tìm kiếm">⌕</button>
            </form>

            <nav class="nav-links">
                <a href="?controller=store&action=index" class="active">Trang chủ</a>
                <a href="?controller=store&action=index#products">Sản phẩm</a>
                <a href="?controller=store&action=index#gallery">Bộ sưu tập</a>
                <a href="?controller=store&action=index#about">Giới thiệu</a>
                <a href="?controller=store&action=index#contact">Liên hệ</a>
            </nav>

            <div class="header-actions">
                <a href="?controller=dashboard&action=index" class="pill-btn">Admin</a>
                <?php
                    $cartCount = 0;
                    if (isset($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $qty) {
                            $cartCount += (int) $qty;
                        }
                    }
                ?>
                <a href="?controller=store&action=cart" class="pill-btn cart-btn">Giỏ hàng (<?= $cartCount ?>)</a>
            </div>
        </div>
    </header>

    <main class="container">
        <?php if (isset($_SESSION['flash'])): ?>
            <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type']) ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>
