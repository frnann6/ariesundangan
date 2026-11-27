<?php
/**
 * @var array<string, mixed> $invitation
 * @var bool $hasEvent
 * @var string|null $eventPhotoUrl
 * @var array{title: string, date: string, time: string, venue: string, address: string|null, maps_url: string, has_data: bool} $akad
 * @var array{title: string, date: string, time: string, venue: string, address: string|null, maps_url: string, has_data: bool} $reception
 * @var list<array{url: string, caption: string, layout_class: string}> $galleryImages
 * @var string|null $storyPhotoUrl
 * @var list<array<string, mixed>> $stories
 * @var list<array<string, mixed>> $gifts
 * @var string $formattedMainEventDate
 * @var string $countdownTarget
 */

$slug = (string) ($invitation['slug'] ?? '');

$groomLabel = trim((string) ($invitation['groom_nickname'] ?? '')) ?: (string) ($invitation['groom_name'] ?? '');
$brideLabel = trim((string) ($invitation['bride_nickname'] ?? '')) ?: (string) ($invitation['bride_name'] ?? '');

$imageUrl = static function (?string $folder, ?string $file) use ($slug): ?string {
    $file = trim((string) $file);
    if ($file === '' || $slug === '') {
        return null;
    }

    return base_url($folder . rawurlencode($slug) . '/' . rawurlencode(basename($file)));
};

$coverPhotoUrl = $imageUrl('img/cover-photo/', $invitation['cover_photo'] ?? null);
$groomPhotoUrl = $imageUrl('img/couple/', $invitation['groom_photo'] ?? null);
$bridePhotoUrl = $imageUrl('img/couple/', $invitation['bride_photo'] ?? null);

$musicFile = trim((string) ($invitation['music'] ?? ''));
$defaultMusicFile = 'music/eren-mikasa/suratcintauntukstarlaa.wav';

if ($musicFile !== '' && $slug !== '') {
    $musicUrl = base_url('music/' . rawurlencode($slug) . '/' . rawurlencode(basename($musicFile)));
} elseif (is_file(FCPATH . $defaultMusicFile)) {
    // Fallback agar tombol musik tetap tampil bila kolom music belum diisi.
    $musicUrl = base_url($defaultMusicFile);
} else {
    $musicUrl = '';
}

$openingText = trim((string) ($invitation['opening_text'] ?? ''))
    ?: 'Kami berharap Anda menjadi bagian dari hari istimewa kami.';

$coupleTitle = trim($groomLabel . ' & ' . $brideLabel);
$pageTitle = in_array($coupleTitle, ['', '&'], true) ? 'Undangan' : $coupleTitle . ' | Undangan';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= esc($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Work+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('css/undangan-2/undangan-2.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/undangan-2/responsive.css') ?>">
</head>

<body>
    <div class="cover" id="coverScreen"
        <?php if ($coverPhotoUrl): ?>
            style="--cover-photo: url('<?= esc($coverPhotoUrl, 'attr') ?>');"
        <?php endif; ?>
    >
        <img src="<?= base_url('img/undangan-2/dekorasi/top-flow.png') ?>"
            alt="" class="flower flower-top-left">
        <img src="<?= base_url('img/undangan-2/dekorasi/bottom-flow.png') ?>"
            alt="" class="flower flower-bottom">
        <div class="text-center second-cover animate__animated animate__zoomIn animate__delay-1s">
            <span class="work-sans wedding-text animate__animated animate__zoomIn animate__delay-1s">THE WEDDING OF</span>
            <h1 class="great-vibes animate__animated animate__zoomIn animate__delay-1s">
                <?= esc($groomLabel) ?> &amp; <?= esc($brideLabel) ?></h1>
            <span class="work-sans kepada animate__animated animate__zoomIn animate__delay-1s">Kepada Bapak/Ibu/Saudara/i</span>
            <h4 id="namaTamu" class="work-sans animate__animated animate__zoomIn animate__delay-1s"></h4>
            <p id="btnOpen" class="work-sans animate__animated animate__zoomIn animate__delay-1s" tabindex="0"
                role="button">Buka Undangan</p>
        </div>
    </div>
    <div class="invitation" id="invitation">
        <!-- <button id="musicToggle" class="music-toggle" type="button" aria-label="Putar musik"
            aria-pressed="false"></button> -->
        <section class="save-date">
            <div class="ftl animate__animated animate__slideInLeft animate__delay-1s"><img
                    src="<?= base_url('img/undangan-2/dekorasi/top-flow.png') ?>"
                    alt="" class="flower flower-top-left"></div>
            <div class="fbr animate__animated animate__slideInRight animate__delay-1s"><img
                    src="<?= base_url('img/undangan-2/dekorasi/bottom-flow.png') ?>"
                    alt="" class="flower flower-bottom"></div>
            <span class="wedding-text work-sans animate__animated animate__zoomIn animate__delay-1s">THE WEDDING OF</span>
            <?php if ($coverPhotoUrl): ?>
                <img src="<?= esc($coverPhotoUrl, 'attr') ?>"
                    class="foto animate__animated animate__zoomIn animate__delay-1s"
                    alt="<?= esc(trim($groomLabel . ' dan ' . $brideLabel)) ?>">
            <?php endif; ?>
            <h1 class="great-vibes animate__animated animate__zoomIn animate__delay-1s">
                <?= esc($groomLabel) ?> &amp; <?= esc($brideLabel) ?></h1>
            <span class="paragph text-center work-sans animate__animated animate__zoomIn animate__delay-1s">
                <?= esc($openingText) ?></span>
            <p class="date text-center work-sans animate__animated animate__zoomIn animate__delay-1s">
                <?= esc($formattedMainEventDate) ?></p>
            <a href="#date-locate"
                class="btn-save-date text-center animate__animated animate__zoomIn animate__delay-1s">Save The
                Date</a>
        </section>
        <section class="opening-couple">
            <div class="card">
                <div class="container text-center">
                    <?php if (!empty($invitation['quote'])): ?>
                        <p class="work-sans" data-aos="zoom-in-up" data-aos-duration="1500" data-aos-delay="600"><i>
                                <?= nl2br(esc($invitation['quote'])) ?>
                                <?php if (!empty($invitation['quote_source'])): ?>
                                    <br><br>
                                    (<?= esc($invitation['quote_source']) ?>)
                                <?php endif; ?></i></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="content text-center">
                <div>
                    <p class="great-vibes" data-aos="zoom-in" data-aos-duration="1500" data-aos-delay="600">بِسْمِ ٱللَّهِ
                        ٱلرَّحْمَـٰنِ ٱلرَّحِيمِ</p>
                    <p class="salam-pembuka work-sans" data-aos="zoom-in" data-aos-duration="1500" data-aos-delay="800">
                        Tanpa mengurangi rasa hormat, kami mengundang Bapak/Ibu/Saudara/i
                        serta kerabat sekalian untuk menghadiri acara pernikahan kami.</p>
                </div>
                <div>
                    <?php if ($groomPhotoUrl): ?>
                        <img src="<?= esc($groomPhotoUrl, 'attr') ?>" alt="<?= esc($invitation['groom_name'] ?? '') ?>"
                            data-aos="zoom-in" data-aos-duration="1500" data-aos-delay="1000">
                    <?php endif; ?>
                    <h1 class="great-vibes" data-aos="zoom-in" data-aos-duration="1500" data-aos-delay="1100">
                        <?= esc($invitation['groom_name'] ?? '') ?></h1>
                    <span class="work-sans" data-aos="zoom-in" data-aos-duration="1800" data-aos-delay="1200">Putra
                        pertama dari <?= esc($invitation['groom_father'] ?? '') ?> <br>dan
                        <?= esc($invitation['groom_mother'] ?? '') ?></span>
                    <h1 class="great-vibes and" data-aos="zoom-in" data-aos-duration="1500" data-aos-delay="1300">
                        &amp;</h1>
                    <?php if ($bridePhotoUrl): ?>
                        <img src="<?= esc($bridePhotoUrl, 'attr') ?>" alt="<?= esc($invitation['bride_name'] ?? '') ?>"
                            data-aos="zoom-in" data-aos-duration="1500" data-aos-delay="1400">
                    <?php endif; ?>
                    <h1 class="great-vibes" data-aos="zoom-in" data-aos-duration="1500" data-aos-delay="1500">
                        <?= esc($invitation['bride_name'] ?? '') ?></h1>
                    <span class="work-sans" data-aos="zoom-in" data-aos-duration="1500" data-aos-delay="1600">Putri
                        pertama dari <?= esc($invitation['bride_father'] ?? '') ?> <br>dan
                        <?= esc($invitation['bride_mother'] ?? '') ?></span>
                </div>
            </div>
            <div class="wave-stack">
                <svg class="wave wave-back" viewBox="0 0 390 80" preserveAspectRatio="none">
                    <path d="M0,35 C40,50 70,55 110,48 C160,40 190,18 240,22 C290,26 330,48 390,40 L390,80 L0,80 Z" />
                </svg>
                <svg class="wave wave-front" viewBox="0 0 390 80" preserveAspectRatio="none">
                    <path d="M0,50 C45,65 90,68 140,58 C190,48 230,28 280,30 C330,32 360,52 390,48 L390,80 L0,80 Z" />
                </svg>
            </div>
        </section>
        <section id="date-locate" class="date-locate">
            <div class="text-center content">
                <h1 class="great-vibes" data-aos="zoom-in-up" data-aos-duration="1600" data-aos-delay="500">Save The
                    Date</h1>
                <div class="time work-sans" data-countdown-target="<?= esc($countdownTarget, 'attr') ?>"
                    data-aos="zoom-in-up" data-aos-duration="1600" data-aos-delay="600">
                    <div class="border">
                        <h1>00</h1>
                        <p>Hari</p>
                    </div>
                    <div class="border">
                        <h1>00</h1>
                        <p>Jam</p>
                    </div>
                    <div class="border">
                        <h1>00</h1>
                        <p>Menit</p>
                    </div>
                    <div class="border">
                        <h1>00</h1>
                        <p>Detik</p>
                    </div>
                </div>
                <div class="akad">
                    <?php if (!$hasEvent): ?>
                        <div class="card">
                            <p class="work-sans">Informasi acara belum tersedia.</p>
                        </div>
                    <?php else: ?>
                        <div class="card">
                            <?php if ($eventPhotoUrl): ?>
                                <img src="<?= esc($eventPhotoUrl, 'attr') ?>" alt="Dekorasi acara">
                            <?php endif; ?>
                            <div>
                                <h1 class="great-vibes" data-aos="zoom-in" data-aos-duration="1000">
                                    <?= esc($akad['title']) ?></h1>
                                <?php if ($akad['date'] !== ''): ?>
                                    <p class="date" data-aos="zoom-in" data-aos-duration="1000">
                                        <?= esc($akad['date']) ?></p>
                                <?php endif; ?>
                                <?php if ($akad['time'] !== ''): ?>
                                    <p class="time" data-aos="zoom-in" data-aos-duration="1000">Pukul:
                                        <?= esc($akad['time']) ?> WIB</p>
                                <?php endif; ?>
                                <p class="locate" data-aos="zoom-in" data-aos-duration="1000">Tempat:
                                    <strong><?= esc($akad['venue']) ?></strong>
                                    <?php if (!empty($akad['address'])): ?>
                                        <br><?= nl2br(esc($akad['address'])) ?>
                                    <?php endif; ?>
                                </p>
                                <?php if ($akad['maps_url'] !== ''): ?>
                                    <div class="save-locate"><a href="<?= esc($akad['maps_url'], 'attr') ?>"
                                            target="_blank" rel="noopener noreferrer"
                                            class="btn-save-locate text-center">Lihat Lokasi</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card resepsi">
                            <div class="clone">
                                <h1 class="great-vibes" data-aos="zoom-in" data-aos-duration="1000">
                                    <?= esc($reception['title']) ?></h1>
                                <?php if (!$reception['has_data']): ?>
                                    <p class="work-sans">Informasi resepsi belum tersedia.</p>
                                <?php else: ?>
                                    <?php if ($reception['date'] !== ''): ?>
                                        <p class="date" data-aos="zoom-in" data-aos-duration="1000">
                                            <?= esc($reception['date']) ?></p>
                                    <?php endif; ?>
                                    <?php if ($reception['time'] !== ''): ?>
                                        <p class="time" data-aos="zoom-in" data-aos-duration="1000">Pukul:
                                            <?= esc($reception['time']) ?> WIB</p>
                                    <?php endif; ?>
                                    <p class="locate" data-aos="zoom-in" data-aos-duration="1000">Tempat:
                                        <strong><?= esc($reception['venue']) ?></strong>
                                        <?php if (!empty($reception['address'])): ?>
                                            <br><?= nl2br(esc($reception['address'])) ?>
                                        <?php endif; ?>
                                    </p>
                                    <?php if ($reception['maps_url'] !== ''): ?>
                                        <div class="save-locate"><a href="<?= esc($reception['maps_url'], 'attr') ?>"
                                                target="_blank" rel="noopener noreferrer"
                                                class="btn-save-locate text-center">Lihat Lokasi</a>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <section class="gallery">
            <div class="text-center">
                <h1 class="great-vibes">Gallery</h1>
            </div>
            <div class="gallery-grid">
                <?php if (empty($galleryImages)): ?>
                    <p class="work-sans">Belum ada foto galeri.</p>
                <?php else: ?>
                    <?php foreach ($galleryImages as $galleryImage): ?>
                        <figure class="gallery-item <?= esc($galleryImage['layout_class'], 'attr') ?>">
                            <img src="<?= esc($galleryImage['url'], 'attr') ?>"
                                alt="<?= esc($galleryImage['caption'], 'attr') ?>" loading="lazy">
                        </figure>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
        <div class="divider-cont"></div>
        <section class="story">
            <div class="text-center">
                <h1 class="great-vibes">Love Story</h1>
            </div>
            <?php if ($storyPhotoUrl): ?>
                <img src="<?= esc($storyPhotoUrl, 'attr') ?>" alt="Kisah pasangan" loading="lazy">
            <?php endif; ?>
            <div class="story-timeline">
                <?php if (empty($stories)): ?>
                    <p class="work-sans">Belum ada kisah yang ditambahkan.</p>
                <?php else: ?>
                    <?php foreach ($stories as $story): ?>
                        <div class="story-item">
                            <div class="story-dot"></div>
                            <div class="story-card"><span class="story-year"><?= esc($story['year'] ?? '') ?></span>
                                <h3><?= esc($story['title'] ?? '') ?></h3>
                                <?php if (!empty($story['description'])): ?>
                                    <p><?= nl2br(esc($story['description'])) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
        <section class="gift">
            <div class="text-center card">
                <h1 class="great-vibes">Amplop Digital</h1>
                <p class="work-sans"><i>Doa restu Anda merupakan karunia yang sangat berarti bagi kami. Jika memberi
                        adalah ungkapan tanda kasih, Anda dapat memberi kado secara cashless.</i></p>
                <?php if (!empty($gifts)): ?>
                    <button class="btn" id="toggleBtn" type="button">Kirim Hadiah</button>
                <?php endif; ?>
            </div>
            <div class="accordion-content<?= !empty($gifts) ? '' : ' active' ?>" id="content">
                <div class="accordion-inner">
                    <?php if (empty($gifts)): ?>
                        <p class="gift-empty work-sans">Informasi amplop digital belum tersedia.</p>
                    <?php else: ?>
                        <div class="gift-cards">
                            <?php foreach ($gifts as $gift): ?>
                                <div class="gift-item">
                                    <div class="gift-item-top">
                                        <div class="gift-item-info"><span
                                                class="gift-provider work-sans"><?= esc($gift['display_name'] ?? '') ?></span><span
                                                class="gift-account-name work-sans"><?= esc($gift['account_name'] ?? '') ?></span>
                                        </div>
                                        <?php if (!empty($gift['logo_url'])): ?>
                                            <img class="gift-logo" src="<?= esc($gift['logo_url'], 'attr') ?>"
                                                alt="<?= esc($gift['display_name'] ?? '', 'attr') ?>" loading="lazy"
                                                onerror="this.style.display='none'">
                                        <?php endif; ?>
                                    </div>
                                    <div class="gift-account-row"><span class="gift-account-number work-sans"
                                            data-account="<?= esc($gift['account_number'] ?? '', 'attr') ?>"><?= esc($gift['account_number'] ?? '') ?></span><button
                                            type="button" class="gift-copy-btn work-sans"
                                            data-copy="<?= esc($gift['account_number'] ?? '', 'attr') ?>">Salin</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <section class="message">
            <div class="message-inner">
                <div class="text-center message-heading">
                    <h1 class="great-vibes">Kirim Pesan</h1>
                    <p class="work-sans">Tinggalkan doa dan pesan untuk kedua mempelai.</p>
                </div>
                <form id="messageForm" class="message-form"
                    data-message-endpoint="<?= esc(base_url('api/invitations/' . rawurlencode($slug) . '/messages'), 'attr') ?>">
                    <label class="work-sans" for="messageName">Nama</label><input id="messageName" name="name"
                        type="text" maxlength="60" placeholder="Nama Anda" required>
                    <label class="work-sans" for="messageText">Pesan</label><textarea id="messageText" name="message"
                        maxlength="500" rows="4" placeholder="Tulis ucapan dan doa Anda..." required></textarea>
                    <span class="attendance-label work-sans">Konfirmasi kehadiran</span>
                    <select class="attendance-select work-sans" name="attendance" required>
                        <option value="" selected disabled>Pilih konfirmasi kehadiran</option>
                        <option value="hadir">Hadir</option>
                        <option value="tidak_hadir">Tidak hadir</option>
                    </select>
                    <button class="message-submit work-sans" type="submit">Kirim Pesan</button>
                    <p id="messageStatus" class="message-status work-sans" role="status" aria-live="polite"></p>
                </form>
                <div id="messageList" class="message-list" aria-live="polite">
                    <p class="message-empty work-sans">Memuat pesan...</p>
                </div>
            </div>
        </section>
        <section class="closing"></section>
        <section class="thank-you">
            <div class="thank-you-inner">
                <div class="flower-dekorasi"><img
                        src="<?= base_url('img/undangan-2/dekorasi/bottom-flow.png') ?>"
                        alt="" class="flower flower-bottom"></div>
                <h1 class="great-vibes">Terima Kasih</h1>
                <p class="work-sans">Dengan penuh rasa hormat dan sukacita, kami berharap Bapak/Ibu/Saudara/i berkenan
                    meluangkan waktu untuk hadir serta memberikan doa restu. Kehadiran dan doa yang diberikan merupakan
                    kebahagiaan tersendiri bagi kami.</p>
            </div>
        </section>
        <footer>
            <p class="footer-text work-sans">made with ariesundangan.my.id</p>
        </footer>

        <?php if ($musicUrl !== ''): ?>
            <audio id="weddingMusic" loop>
                <source src="<?= esc($musicUrl, 'attr') ?>">
            </audio>
        <?php endif; ?>
    </div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script src="<?= base_url('js/undangan-2/undangan2.js') ?>"></script>
    <script src="<?= base_url('js/undangan-1/messages.js') ?>"></script>
</body>

</html>
