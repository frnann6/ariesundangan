<?php
/**
 * @var array<string, mixed> $invitation
 * @var bool $hasEvent
 * @var array{title: string, date: string, time: string, venue: string, address: string|null, maps_url: string, has_data: bool} $akad
 * @var array{title: string, date: string, time: string, venue: string, address: string|null, maps_url: string, has_data: bool} $reception
 * @var list<array{url: string, caption: string, layout_class: string}> $galleryImages
 * @var list<array<string, mixed>> $stories
 * @var list<array<string, mixed>> $gifts
 * @var string $formattedMainEventDate
 * @var string $countdownTarget
 */

$slug = (string) ($invitation['slug'] ?? '');
$groomLabel = trim((string) ($invitation['groom_nickname'] ?? '')) ?: trim((string) ($invitation['groom_name'] ?? ''));
$brideLabel = trim((string) ($invitation['bride_nickname'] ?? '')) ?: trim((string) ($invitation['bride_name'] ?? ''));
$coverPhoto = trim((string) ($invitation['cover_photo'] ?? ''));
$coverPhotoUrl = $coverPhoto !== '' && $slug !== ''
    ? base_url('img/cover-photo/' . rawurlencode($slug) . '/' . rawurlencode(basename($coverPhoto)))
    : null;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc(trim($groomLabel . ' & ' . $brideLabel)) ?> | Undangan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('css/undangan-3/undangan-3.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/undangan-3/animate.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/undangan-3/responsive.css') ?>">
</head>

<body>
    <div class="cover" id="coverScreen"
        <?php if ($coverPhotoUrl): ?>
            style="--cover-photo: url('<?= esc($coverPhotoUrl, 'attr') ?>');"
        <?php endif; ?>>
        <img src="<?= base_url('img/undangan-3/dekorasi/top-flow.png') ?>" alt="" class="flower flower-top-left">
        <img src="<?= base_url('img/undangan-3/dekorasi/bottom-flow.png') ?>" alt="" class="flower flower-bottom">
        <img src="<?= base_url('img/undangan-3/dekorasi/bottom-flow-kiri.png') ?>" alt="" class="flower flower-bottom-left">
        <div class="text-center second-cover animate__animated animate__zoomIn animate__delay-1s">
            <span class="work-sans wedding-text animate__animated animate__zoomIn animate__delay-1s">THE WEDDING OF</span>
            <h1 class="great-vibes animate__animated animate__zoomIn animate__delay-1s"><?= esc($groomLabel) ?> &amp; <?= esc($brideLabel) ?></h1>
            <span class="work-sans kepada animate__animated animate__zoomIn animate__delay-1s">Kepada Bapak/Ibu/Saudara/i</span>
            <h4 id="namaTamu" class="work-sans animate__animated animate__zoomIn animate__delay-1s"></h4>
            <p id="btnOpen" class="work-sans animate__animated animate__zoomIn animate__delay-1s"><i class="bi bi-envelope-open-fill"></i> Buka Undangan</p>
        </div>
    </div>

    <div class="invitation" id="invitation">
        <button id="musicToggle" class="music-toggle" type="button" aria-label="Putar musik" aria-pressed="false"></button>
        <section class="save-date">
            <div class="ftl"><img src="<?= base_url('img/undangan-3/dekorasi/top-flow.png') ?>" alt="" class="flower flower-top-left"></div>
            <div class="fbr"><img src="<?= base_url('img/undangan-3/dekorasi/bottom-flow.png') ?>" alt="" class="flower flower-bottom"></div>
            <span class="wedding-text work-sans">THE WEDDING OF</span>
            <?php if ($coverPhotoUrl): ?>
                <img src="<?= esc($coverPhotoUrl, 'attr') ?>" class="foto" alt="<?= esc($groomLabel . ' dan ' . $brideLabel) ?>">
            <?php endif; ?>
            <h1 class="great-vibes"><?= esc($groomLabel) ?> &amp; <?= esc($brideLabel) ?></h1>
            <span class="paragph text-center work-sans"><?= esc($invitation['opening_text'] ?: 'Kami berharap Anda menjadi bagian dari hari istimewa kami.') ?></span>
            <p class="date text-center work-sans"><?= esc($formattedMainEventDate) ?></p>
            <a href="#date-locate" class="btn-save-date text-center">Save The Date</a>
        </section>
    </div>

    <audio id="weddingMusic" loop>
        <source src="<?= base_url('music/eren-mikasa/suratcintauntukstarlaa.wav') ?>" type="audio/wav">
    </audio>

    <script src="<?= base_url('js/undangan-3/undangan1.js') ?>"></script>
    <script src="<?= base_url('js/tamuLogic.js') ?>"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>AOS.init();</script>
</body>

</html>
