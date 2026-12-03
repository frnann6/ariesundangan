<?= $this->extend(config('Auth')->views['layout']) ?>
<?= $this->section('title') ?>Daftar<?= $this->endSection() ?>
<?= $this->section('main') ?>
<main class="auth-shell">
    <section class="auth-story" aria-label="Aries Undangan Digital">
        <a class="auth-brand" href="<?= base_url('/') ?>">
            <span class="brand-mark"><i class="bi bi-stars"></i></span>
            <span>aries<small>undangan digital</small></span>
        </a>
        <div class="auth-quote">
            <p class="auth-kicker"><span></span> Mulai perjalananmu</p>
            <h1>Buat undangan<br><em>penuh makna.</em></h1>
            <p>Satu akun untuk menyimpan, mengelola, dan membagikan momen paling berharga.</p>
        </div>
        <div class="auth-flower" aria-hidden="true">✦</div>
    </section>

    <section class="auth-panel">
        <a class="back-link" href="<?= base_url('/') ?>"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
        <div class="auth-card auth-card-register">
            <p class="auth-kicker"><span></span> Akun baru</p>
            <h2>Daftar</h2>
            <p class="auth-lead">Buat akun untuk mulai merayakan cerita Anda.</p>

            <?php if (session('error') !== null): ?>
                <div class="auth-alert auth-alert-error" role="alert"><?= esc(session('error')) ?></div>
            <?php elseif (session('errors') !== null): ?>
                <div class="auth-alert auth-alert-error" role="alert">
                    <?php foreach ((array) session('errors') as $error): ?><?= esc($error) ?><br><?php endforeach ?>
                </div>
            <?php endif ?>

            <form action="<?= url_to('register') ?>" method="post">
                <?= csrf_field() ?>
                <label for="email">Email</label>
                <div class="input-wrap"><i class="bi bi-envelope"></i><input id="email" type="email" name="email" value="<?= old('email') ?>" autocomplete="email" placeholder="nama@email.com" required></div>

                <label for="username">Nama pengguna</label>
                <div class="input-wrap"><i class="bi bi-person"></i><input id="username" type="text" name="username" value="<?= old('username') ?>" autocomplete="username" placeholder="nama_pengguna" required></div>

                <div class="password-grid">
                    <div>
                        <label for="password">Kata sandi</label>
                        <div class="input-wrap"><i class="bi bi-lock"></i><input id="password" type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required></div>
                    </div>
                    <div>
                        <label for="password_confirm">Ulangi kata sandi</label>
                        <div class="input-wrap"><i class="bi bi-shield-check"></i><input id="password_confirm" type="password" name="password_confirm" autocomplete="new-password" placeholder="Konfirmasi" required></div>
                    </div>
                </div>

                <button class="auth-button" type="submit">Buat akun <i class="bi bi-arrow-right"></i></button>
                <p class="auth-switch">Sudah punya akun? <a href="<?= url_to('login') ?>">Masuk di sini</a></p>
            </form>
        </div>
    </section>
</main>
<?= $this->endSection() ?>
