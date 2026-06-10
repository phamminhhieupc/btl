<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kimson Fan Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f5f7fb;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --text: #172033;
            --muted: #667085;
            --primary: #9a6a32;
            --primary-dark: #785126;
            --primary-soft: #f4eadc;
            --border: #e6e9ef;
            --success: #15803d;
            --danger: #dc2626;
            --warning: #d97706;
            --shadow: 0 16px 40px rgba(23, 32, 51, 0.08);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: "Inter", "Outfit", Arial, sans-serif;
            line-height: 1.5;
            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; }

        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            background: #101828;
            color: #e4e7ec;
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 18px;
            text-decoration: none;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--primary), #d9b37d);
            color: #fff;
            font-weight: 800;
        }

        .brand strong {
            display: block;
            font-size: 18px;
        }

        .brand span {
            color: #98a2b3;
            font-size: 13px;
        }

        .nav-title {
            color: #98a2b3;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin: 18px 10px 8px;
        }

        .side-nav {
            display: grid;
            gap: 6px;
        }

        .side-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 42px;
            padding: 0 12px;
            border-radius: 10px;
            color: #d0d5dd;
            text-decoration: none;
            font-weight: 600;
            transition: .18s ease;
        }

        .side-nav a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            padding: 12px;
            color: #fff;
            font-size: 14px;
        }

        .logout-btn {
            width: 100%;
            margin-top: 10px;
            background: rgba(255, 255, 255, 0.08);
            border: 0;
            color: #fff;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
        }

        .main-area {
            min-width: 0;
        }

        .top-header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(245, 247, 251, 0.88);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            padding: 18px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
        }

        .page-title h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: -0.02em;
        }

        .page-title p {
            margin: 2px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .top-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 28px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(23, 32, 51, 0.04);
            margin-bottom: 18px;
        }

        .card h2,
        .card h3 {
            margin-top: 0;
            letter-spacing: -0.01em;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 16px;
        }

        .col {
            grid-column: span 4;
            min-width: 0;
        }

        .col-6 { grid-column: span 6; }
        .col-12 { grid-column: span 12; }

        label {
            display: block;
            margin-bottom: 7px;
            color: #344054;
            font-weight: 700;
            font-size: 14px;
        }

        input,
        select,
        textarea {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #d0d5dd;
            border-radius: 10px;
            background: #fff;
            color: var(--text);
            font: inherit;
            outline: none;
        }

        textarea { min-height: 100px; resize: vertical; }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(154, 106, 50, 0.14);
        }

        button,
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 14px;
            border: 0;
            border-radius: 10px;
            background: var(--primary);
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            transition: .18s ease;
        }

        button:hover,
        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn.secondary {
            background: #eef2f6;
            color: #344054;
        }

        .btn.secondary:hover { background: #dde3ea; }

        .btn.danger { background: var(--danger); }

        .btn.danger:hover { background: #b91c1c; }

        .muted {
            color: var(--muted);
            font-size: 14px;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        table {
            width: 100%;
            min-width: 780px;
            border-collapse: collapse;
            background: #fff;
        }

        th,
        td {
            padding: 13px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            background: var(--surface-soft);
            color: #475467;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        tr:last-child td { border-bottom: 0; }

        .badge {
            display: inline-flex;
            align-items: center;
            min-height: 24px;
            padding: 0 9px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary-dark);
            font-size: 12px;
            font-weight: 800;
        }

        .badge.success {
            background: #dcfce7;
            color: var(--success);
        }

        .badge.danger {
            background: #fee2e2;
            color: var(--danger);
        }

        .alert {
            padding: 13px 15px;
            margin-bottom: 18px;
            border-radius: 12px;
            font-weight: 700;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 10px 30px rgba(23, 32, 51, 0.04);
        }

        .stat-card span {
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .stat-card strong {
            display: block;
            margin-top: 8px;
            font-size: 30px;
            letter-spacing: -0.03em;
        }

        .product-thumb {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            background:
                radial-gradient(circle at 50% 78%, rgba(154,106,50,0.18), transparent 46%),
                linear-gradient(145deg, #ffffff, #eef2f6);
            object-fit: contain;
            border: 1px solid rgba(255,255,255,0.90);
            padding: 5px;
            box-shadow: 0 10px 20px rgba(23, 32, 51, 0.12);
            filter: drop-shadow(0 8px 8px rgba(23, 32, 51, 0.16));
            transform: rotateY(-8deg);
        }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        @media (max-width: 980px) {
            .app-shell { grid-template-columns: 1fr; }
            .sidebar { position: static; height: auto; }
            .side-nav { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .col, .col-6 { grid-column: span 12; }
        }

        @media (max-width: 640px) {
            .top-header { align-items: flex-start; flex-direction: column; }
            .container { padding: 18px; }
            .side-nav, .stat-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="?controller=dashboard&action=index">
            <span class="brand-mark">KF</span>
            <span>
                <strong>Kimson Fan</strong>
                <span>Admin panel</span>
            </span>
        </a>

        <div class="nav-title">Quản lý</div>
        <nav class="side-nav">
            <a href="?controller=dashboard&action=index">▣ Dashboard</a>
            <a href="?controller=product&action=index">☰ Sản phẩm</a>
            <a href="?controller=category&action=index">◇ Danh mục</a>
            <a href="?controller=customer&action=index">♙ Khách hàng</a>
            <a href="?controller=order&action=index">⇄ Đơn hàng</a>
            <a href="?controller=store&action=index">↗ Cửa hàng</a>
        </nav>

        <div class="sidebar-footer">
            <?php if (isset($_SESSION['auth_user'])): ?>
                <div class="user-box">
                    <strong><?= htmlspecialchars($_SESSION['auth_user']['username']) ?></strong>
                    <div style="color:#98a2b3;font-size:13px;"><?= htmlspecialchars($_SESSION['auth_user']['email'] ?? 'Admin') ?></div>
                    <form action="?controller=auth&action=logout" method="post">
                        <button class="logout-btn" type="submit">Đăng xuất</button>
                    </form>
                </div>
            <?php else: ?>
                <a class="btn" style="width:100%;" href="?controller=auth&action=login">Đăng nhập</a>
            <?php endif; ?>
        </div>
    </aside>

    <div class="main-area">
        <header class="top-header">
            <div class="page-title">
                <h1>Quản trị bán quạt</h1>
                <p>Theo dõi sản phẩm, khách hàng và đơn hàng trong hệ thống.</p>
            </div>
            <div class="top-actions">
                <a class="btn secondary" href="?controller=store&action=index">Xem cửa hàng</a>
                <a class="btn" href="?controller=product&action=create">Thêm sản phẩm</a>
            </div>
        </header>

        <main class="container">
            <?php if (isset($_SESSION['flash'])): ?>
                <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type']) ?>">
                    <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>
