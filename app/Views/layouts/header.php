<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BTLWeb</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f7f7f8; color: #1f2937; }
        header { background: #0f172a; color: #fff; padding: 16px 20px; }
        h1 { margin: 0 0 10px; font-size: 24px; }
        nav a { color: #cbd5e1; text-decoration: none; margin-right: 12px; }
        nav a:hover { color: #fff; }
        .container { max-width: 1100px; margin: 20px auto; padding: 0 16px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px; margin-bottom: 14px; }
        .row { display: flex; gap: 12px; flex-wrap: wrap; }
        .col { flex: 1; min-width: 220px; }
        input, select, textarea { width: 100%; box-sizing: border-box; padding: 9px; border: 1px solid #d1d5db; border-radius: 8px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        button, .btn { display: inline-block; background: #0f172a; color: #fff; border: 0; border-radius: 8px; padding: 9px 14px; text-decoration: none; cursor: pointer; }
        .btn.secondary { background: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; font-size: 14px; }
        th { background: #f8fafc; }
        .muted { color: #64748b; font-size: 14px; }
        .alert { padding: 12px; margin-bottom: 14px; border-radius: 8px; font-weight: bold; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>
<header>
    <h1>BTLWeb</h1>
    <nav>
        <a href="?controller=dashboard&action=index">Dashboard</a>
        <a href="?controller=product&action=index">Products</a>
        <a href="?controller=category&action=index">Categories</a>
        <a href="?controller=customer&action=index">Customers</a>
        <a href="?controller=order&action=index">Orders</a>
        <?php if (isset($_SESSION['auth_user'])): ?>
            <span style="color: #94a3b8; margin-right: 12px;">Hi, <?= htmlspecialchars($_SESSION['auth_user']['username']) ?></span>
            <form action="?controller=auth&action=logout" method="post" style="display:inline;">
                <button type="submit" style="background:none;border:none;color:#cbd5e1;padding:0;font:inherit;cursor:pointer;text-decoration:none;">Logout</button>
            </form>
        <?php else: ?>
            <a href="?controller=auth&action=login">Login</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type']) ?>">
            <?= htmlspecialchars($_SESSION['flash']['message']) ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
