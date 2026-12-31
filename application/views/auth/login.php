<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sinar Jaya</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="login-page app-auth">
<div class="auth-shell">

    <section class="auth-hero">
        <div class="auth-brand">
            <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
            <span>
                Sinar Jaya
                <span class="brand-sub">Toko Elektronik</span>
            </span>
        </div>

        <div>
            <h1>Kelola toko elektronik dengan mudah.</h1>
            <p class="auth-desc">
                Satu panel untuk mengatur kategori dan produk. Data rapi, gambar produk tampil jelas,
                dan semua perubahan tercatat dengan aman.
            </p>

            <ul class="auth-features">
                <li>
                    <span class="feat-icon"><i class="bi bi-tags"></i></span>
                    Kelola kategori dan produk dalam satu tempat
                </li>
                <li>
                    <span class="feat-icon"><i class="bi bi-image"></i></span>
                    Unggah dan potong gambar produk dengan mudah
                </li>
                <li>
                    <span class="feat-icon"><i class="bi bi-shield-check"></i></span>
                    Login aman dengan password terenkripsi
                </li>
            </ul>
        </div>

        <div class="auth-foot">
            Tugas 4 Pemrograman Web &middot; CodeIgniter 3
        </div>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <div class="auth-logo-mobile">
                <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
                <span>Sinar Jaya</span>
            </div>

            <h2>Selamat datang</h2>
            <p class="auth-msg">Masuk untuk melanjutkan ke panel admin.</p>

            <?php if ($this->session->flashdata('error')) : ?>
                <div class="alert alert-danger d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= html_escape($this->session->flashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <?= form_open('auth/login') ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" autocomplete="username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" autocomplete="current-password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Masuk <i class="bi bi-arrow-right ms-1"></i>
                </button>
            <?= form_close() ?>
        </div>
    </section>

</div>
</body>
</html>
