<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kimson Fan Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #F9F8F6;
            --text-color: #3C3A36;
            --primary: #A39171;
            --primary-hover: #8F7D5E;
            --card-bg: #FFFFFF;
            --border: #E8E5DF;
            --shadow: 0 10px 30px rgba(60, 58, 54, 0.05);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        /* Header */
        header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-color);
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-color);
            text-decoration: none;
            font-weight: 400;
            font-size: 16px;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .cart-btn {
            background: var(--primary);
            color: #fff !important;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
        }

        .cart-btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            min-height: 70vh;
        }

        /* Alerts */
        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 30px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success {
            background: #EDF7ED;
            color: #1E4620;
            border: 1px solid #C5E1A5;
        }
        .alert-error {
            background: #FDEDED;
            color: #5F2120;
            border: 1px solid #EF9A9A;
        }

        /* Button global */
        .btn {
            display: inline-block;
            background: var(--text-color);
            color: #fff;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 16px;
            font-weight: 500;
            transition: var(--transition);
            text-align: center;
        }
        .btn:hover {
            background: #232220;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-outline {
            background: transparent;
            color: var(--text-color);
            border: 1px solid var(--border);
        }
        .btn-outline:hover {
            background: var(--border);
            color: var(--text-color);
            box-shadow: none;
        }

        /* Hero */
        .hero {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, #EBE6E0 0%, #F9F8F6 100%);
            border-radius: 20px;
            margin-bottom: 50px;
        }
        .hero h1 {
            font-size: 48px;
            font-weight: 300;
            margin-bottom: 15px;
            color: var(--text-color);
        }
        .hero p {
            font-size: 18px;
            color: #7A756D;
            max-width: 600px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-inner">
            <a href="?controller=store&action=index" class="logo">Kimson Fan.</a>
            <div class="nav-links">
                <a href="?controller=store&action=index">Sản phẩm</a>
                <a href="?controller=dashboard&action=index" style="font-size: 14px; opacity: 0.6;">Admin</a>
                <?php 
                    $cartCount = 0;
                    if(isset($_SESSION['cart'])) {
                        foreach($_SESSION['cart'] as $qty) { $cartCount += $qty; }
                    }
                ?>
                <a href="?controller=store&action=cart" class="cart-btn">Giỏ hàng (<?= $cartCount ?>)</a>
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
