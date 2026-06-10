<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kimson Fan - Tài khoản</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #fffaf3;
            --text: #17120c;
            --muted: #72685c;
            --primary: #a8793b;
            --primary-dark: #7e5528;
            --border: #eadfd1;
            --surface: #ffffff;
            --soft: #f6efe6;
            --danger: #b42318;
            --success: #15803d;
            --shadow: 0 22px 60px rgba(57, 39, 21, 0.10);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Inter", "Outfit", Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 10% 8%, rgba(34, 211, 238, 0.14), transparent 30%),
                radial-gradient(circle at 88% 14%, rgba(246, 191, 112, 0.24), transparent 32%),
                linear-gradient(180deg, #fffaf3 0%, #f6fbff 54%, #fff8ed 100%);
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; }

        .auth-top {
            max-width: 1180px;
            margin: 0 auto;
            padding: 22px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .auth-logo {
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -1px;
            text-decoration: none;
        }

        .auth-logo span { color: var(--primary); }

        .auth-nav {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .auth-shell {
            max-width: 1180px;
            margin: 20px auto 44px;
            padding: 0 24px;
            display: grid;
            grid-template-columns: minmax(0, 0.95fr) minmax(360px, 0.75fr);
            gap: 28px;
            align-items: stretch;
            perspective: 1300px;
        }

        .auth-hero {
            min-height: 560px;
            border-radius: 26px;
            border: 1px solid rgba(255,255,255,0.78);
            background:
                linear-gradient(135deg, rgba(255,255,255,0.92), rgba(247,238,226,0.70)),
                url("https://images.pexels.com/photos/7601104/pexels-photo-7601104.jpeg?auto=compress&cs=tinysrgb&w=1200") center/cover;
            box-shadow: 0 34px 82px rgba(57, 39, 21, 0.14);
            padding: 44px;
            overflow: hidden;
            position: relative;
            transform-style: preserve-3d;
            isolation: isolate;
        }

        .auth-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(255,250,243,0.94), rgba(255,250,243,0.64) 48%, rgba(255,255,255,0.16)),
                repeating-linear-gradient(90deg, rgba(168,121,59,0.08) 0 1px, transparent 1px 74px);
            z-index: -1;
        }

        .auth-hero::after {
            content: "";
            position: absolute;
            left: 9%;
            right: 9%;
            bottom: 28px;
            height: 115px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(168,121,59,0.22), transparent 66%);
            filter: blur(10px);
            transform: rotateX(68deg);
            z-index: -1;
        }

        .auth-hero h1 {
            max-width: 560px;
            font-size: clamp(40px, 5vw, 68px);
            line-height: 1.05;
            margin: 0 0 16px;
            letter-spacing: -1.5px;
            text-shadow: 0 12px 28px rgba(255,255,255,0.72);
        }

        .auth-hero p {
            max-width: 520px;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.6;
            margin: 0;
        }

        .auth-fans {
            position: absolute;
            inset: auto 26px 18px 26px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            align-items: end;
            transform-style: preserve-3d;
        }

        .auth-fan-card {
            min-height: 200px;
            position: relative;
            border-radius: 26px;
            border: 1px solid rgba(255,255,255,0.84);
            background:
                linear-gradient(180deg, rgba(255,255,255,0.88), rgba(241,245,249,0.76)),
                radial-gradient(circle at 50% 82%, rgba(168,121,59,0.20), transparent 44%);
            box-shadow:
                inset 0 1px 0 rgba(255,255,255,0.86),
                0 26px 46px rgba(15,23,42,0.13);
            display: grid;
            place-items: center;
            overflow: hidden;
            transform-style: preserve-3d;
            transition: transform .24s ease, box-shadow .24s ease;
        }

        .auth-fan-card:nth-child(1) { transform: rotateY(14deg) rotateX(3deg) translateZ(16px); }
        .auth-fan-card:nth-child(2) { transform: translateY(-22px) translateZ(42px); }
        .auth-fan-card:nth-child(3) { transform: rotateY(-14deg) rotateX(3deg) translateZ(16px); }

        .auth-fan-card:hover {
            box-shadow: 0 36px 70px rgba(15,23,42,0.20);
        }

        .auth-fan-card:nth-child(1):hover { transform: rotateY(8deg) rotateX(2deg) translateY(-10px) translateZ(40px); }
        .auth-fan-card:nth-child(2):hover { transform: translateY(-34px) translateZ(68px); }
        .auth-fan-card:nth-child(3):hover { transform: rotateY(-8deg) rotateX(2deg) translateY(-10px) translateZ(40px); }

        .auth-fan-card::before {
            content: "";
            position: absolute;
            inset: 14px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(255,255,255,0.64), transparent 44%);
            pointer-events: none;
        }

        .auth-fan-card::after {
            content: "";
            position: absolute;
            left: 24%;
            right: 24%;
            bottom: 16px;
            height: 22px;
            border-radius: 50%;
            background: rgba(15,23,42,0.22);
            filter: blur(8px);
        }

        .auth-fan-card img {
            width: 88%;
            max-height: 210px;
            object-fit: contain;
            filter: drop-shadow(0 24px 22px rgba(15,23,42,.22));
            transform: translateZ(52px);
            animation: authFanFloat 4.6s ease-in-out infinite;
            z-index: 1;
        }

        .auth-fan-card:nth-child(2) img {
            width: 94%;
            max-height: 238px;
            animation-delay: .4s;
        }

        .auth-fan-card:nth-child(3) img {
            animation-delay: .8s;
        }

        @keyframes authFanFloat {
            0%, 100% { transform: translateY(0) translateZ(52px) rotateY(-4deg); }
            50% { transform: translateY(-9px) translateZ(66px) rotateY(4deg); }
        }

        .auth-card {
            align-self: center;
            background: rgba(255,255,255,0.88);
            border: 1px solid rgba(255,255,255,0.86);
            border-radius: 22px;
            padding: 30px;
            box-shadow: 0 28px 70px rgba(57, 39, 21, 0.13);
            backdrop-filter: blur(14px);
            transform: rotateY(-3deg);
            transform-style: preserve-3d;
        }

        .auth-card h2 {
            margin: 0 0 8px;
            font-size: 30px;
            letter-spacing: -0.5px;
        }

        .muted {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .auth-card form { margin-top: 22px; }

        label {
            display: block;
            margin: 14px 0 7px;
            font-weight: 800;
            font-size: 14px;
        }

        input {
            width: 100%;
            min-height: 46px;
            border: 1px solid #d8cbbb;
            border-radius: 12px;
            padding: 11px 13px;
            font: inherit;
            outline: none;
            background: #fff;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(168, 121, 59, 0.14);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 14px;
        }

        .btn,
        button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 18px;
            border-radius: 12px;
            border: 0;
            background: var(--primary);
            color: #fff;
            font: inherit;
            font-weight: 900;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover,
        button:hover { background: var(--primary-dark); }

        .btn.secondary {
            background: #eef2f6;
            color: #344054;
        }

        .btn.secondary:hover { background: #dde3ea; }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .auth-links {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .auth-links a {
            color: var(--primary-dark);
            font-weight: 900;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-weight: 800;
        }

        .alert-success {
            background: #dcfce7;
            color: var(--success);
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: var(--danger);
            border: 1px solid #fecaca;
        }

        @media (max-width: 900px) {
            .auth-shell { grid-template-columns: 1fr; }
            .auth-hero { min-height: 360px; }
            .auth-card { transform: none; }
            .auth-fan-card { min-height: 150px; }
            .auth-fan-card img { max-height: 140px; }
        }

        @media (max-width: 620px) {
            .auth-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .auth-shell { padding: 0 16px; }
            .auth-hero, .auth-card { padding: 22px; }
            .form-grid { grid-template-columns: 1fr; }
            .auth-fans { display: none; }
            .auth-hero { min-height: auto; }
        }
    </style>
</head>
<body>
    <div class="auth-top">
        <a class="auth-logo" href="?controller=store&action=index">Kimson Fan<span>.</span></a>
        <nav class="auth-nav">
            <a class="btn secondary" href="?controller=store&action=index">Cửa hàng</a>
            <a class="btn" href="?controller=auth&action=login">Đăng nhập</a>
        </nav>
    </div>

    <main class="auth-shell">
        <section class="auth-hero">
            <h1>Tài khoản Kimson Fan</h1>
            <p>Khách hàng đăng nhập để mua quạt. Admin đăng nhập để quản lý sản phẩm, danh mục, khách hàng và đơn hàng.</p>
            <div class="auth-fans">
                <div class="auth-fan-card">
                    <img src="https://images.pexels.com/photos/4389919/pexels-photo-4389919.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Quạt đứng 3D">
                </div>
                <div class="auth-fan-card">
                    <img src="https://images.pexels.com/photos/8423024/pexels-photo-8423024.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Quạt không cánh 3D">
                </div>
                <div class="auth-fan-card">
                    <img src="https://images.pexels.com/photos/8102643/pexels-photo-8102643.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Quạt để bàn 3D">
                </div>
            </div>
        </section>

        <section class="auth-card">
            <?php if (isset($_SESSION['flash'])): ?>
                <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type']) ?>">
                    <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>
