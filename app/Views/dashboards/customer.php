<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer | Aries Undangan Digital</title>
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
            <nav class="dashboard-nav" aria-label="Navigasi customer">
                <a class="active" href="<?= base_url('customer/dashboard') ?>"><i class="bi bi-grid"></i> Dashboard</a>
                <a href="<?= base_url('#katalog') ?>"><i class="bi bi-collection"></i> Pilih Katalog</a>
                <a href="#"><i class="bi bi-envelope-heart"></i> Undangan Saya</a>
                <a href="#"><i class="bi bi-receipt"></i> Pembayaran</a>
            </nav>
            <a class="dashboard-logout" href="<?= url_to('logout') ?>"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </aside>
        <section class="dashboard-main">
            <header class="dashboard-header">
                <div>
                    <p>Ruang customer</p>
                    <h1>Halo, <?= esc($user->username ?? 'Customer') ?></h1>
                </div>
                <span class="role-badge">Customer</span>
            </header>
            <div class="dashboard-welcome">
                <div>
                    <p class="dashboard-kicker">Mulai dari sini</p>
                    <h2>Ciptakan undangan yang<br><em>berkesan.</em></h2>
                    <p>Pilih katalog, lengkapi cerita dan detail acara, lalu lanjutkan pembayaran.</p>
                    <a class="dashboard-action" href="<?= base_url('#katalog') ?>">Pilih katalog <i class="bi bi-arrow-right"></i></a>
                </div>
                <i class="bi bi-envelope-paper-heart"></i>
            </div>
        </section>
    </main>
</body>
</html>
