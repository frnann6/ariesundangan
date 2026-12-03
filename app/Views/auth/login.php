<?= $this->extend(config('Auth')->views['layout']) ?>
<?= $this->section('title') ?>Masuk<?= $this->endSection() ?>
<?= $this->section('main') ?>
<main class="auth-shell">
    <section class="auth-story" aria-label="Aries Undangan Digital">
        <a class="auth-brand" href="<?= base_url('/') ?>">
            <span class="brand-mark"><i class="bi bi-stars"></i></span>
            <span>aries<small>undangan digital</small></span>
        </a>
        <div class="auth-quote">
            <p class="auth-kicker"><span></span> Selamat datang kembali</p>
            <h1>Kisah indahmu<br><em>selalu dekat.</em></h1>
            <p>Masuk untuk mengelola undangan dan momen istimewa bersama orang-orang tercinta.</p>
        </div>
        <div class="auth-flower" aria-hidden="true">✦</div>
    </section>

    <section class="auth-panel">
        <a class="back-link" href="<?= base_url('/') ?>"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
        <div class="auth-card">
            <p class="auth-kicker"><span></span> Akun Aries</p>
            <h2>Masuk</h2>
            <p class="auth-lead">Silakan masuk menggunakan akun Anda.</p>

            <?php if (session('error') !== null): ?>
                <div class="auth-alert auth-alert-error" role="alert"><?= esc(session('error')) ?></div>
            <?php elseif (session('errors') !== null): ?>
                <div class="auth-alert auth-alert-error" role="alert">
                    <?php foreach ((array) session('errors') as $error): ?><?= esc($error) ?><br><?php endforeach ?>
                </div>
            <?php endif ?>
            <?php if (session('message') !== null): ?>
                <div class="auth-alert auth-alert-success" role="alert"><?= esc(session('message')) ?></div>
            <?php endif ?>

            <form action="<?= url_to('login') ?>" method="post">
                <?= csrf_field() ?>
                <label for="email">Email</label>
                <div class="input-wrap"><i class="bi bi-envelope"></i><input id="email" type="email" name="email" value="<?= old('email') ?>" autocomplete="email" placeholder="nama@email.com" required></div>

                <label for="password">Kata sandi</label>
                <div class="input-wrap"><i class="bi bi-lock"></i><input id="password" type="password" name="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required></div>

                <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
                    <label class="remember"><input type="checkbox" name="remember" <?= old('remember') ? 'checked' : '' ?>> <span>Ingat saya</span></label>
                <?php endif ?>

                <button class="auth-button" type="submit">Masuk <i class="bi bi-arrow-right"></i></button>

                <?php if (setting('Auth.allowMagicLinkLogins')): ?>
                    <a class="auth-alt" href="<?= url_to('magic-link') ?>">Masuk tanpa kata sandi</a>
                <?php endif ?>
                <?php if (setting('Auth.allowRegistration')): ?>
                    <p class="auth-switch">Belum punya akun? <a href="<?= url_to('register') ?>">Daftar sekarang</a></p>
                <?php endif ?>
            </form>
        </div>
    </section>
</main>
<?= $this->endSection() ?>
