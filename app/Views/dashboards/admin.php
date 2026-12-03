<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Aries Undangan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('css/dashboard.css') ?>">
</head>
<body>
    <main class="dashboard-shell">
        <aside class="dashboard-sidebar">
            <a class="dashboard-brand" href="<?= base_url('/') ?>">
                <span class="brand-mark"><i class="bi bi-stars"></i></span>
                <span>aries<small>undangan digital</small></span>
            </a>
            <nav class="dashboard-nav" aria-label="Navigasi admin">
                <a class="active" href="<?= base_url('admin/dashboard') ?>"><i class="bi bi-grid"></i> Dashboard</a>
                <a href="#"><i class="bi bi-people"></i> Customer</a>
                <a href="#"><i class="bi bi-envelope-heart"></i> Undangan</a>
                <a href="#"><i class="bi bi-credit-card"></i> Pembayaran</a>
                <?php if ($user->inGroup('superadmin')): ?>
                    <a href="#"><i class="bi bi-shield-lock"></i> Pengaturan</a>
                <?php endif ?>
            </nav>
            <a class="dashboard-logout" href="<?= url_to('logout') ?>"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </aside>
        <section class="dashboard-main">
            <header class="dashboard-header">
                <div>
                    <p>Sistem informasi</p>
                    <h1>Dashboard Admin</h1>
                </div>
                <span class="role-badge"><?= $user->inGroup('superadmin') ? 'Superadmin' : 'Admin' ?></span>
            </header>
            <div class="dashboard-stat-grid">
                <article><i class="bi bi-people"></i><span>Customer</span><strong>-</strong></article>
                <article><i class="bi bi-envelope-heart"></i><span>Undangan</span><strong>-</strong></article>
                <article><i class="bi bi-credit-card"></i><span>Pembayaran</span><strong>-</strong></article>
            </div>
        </section>
    </main>
</body>
</html>
