<?php
    $menu_aktif   = $this->uri->segment(1);
    $nama_pengguna = $this->session->userdata('user_name');
    $inisial       = strtoupper(substr((string) $nama_pengguna, 0, 1));
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= html_escape($title) ?> | Sinar Jaya</title>

    <script>
        (function () {
            try {
                var t = localStorage.getItem('lte-theme');
                if (t === 'dark' || t === 'light') {
                    document.documentElement.setAttribute('data-bs-theme', t);
                    document.documentElement.style.colorScheme = t;
                }
            } catch (e) {}
        })();
    </script>

    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/dataTables.bootstrap5.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cropper.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/select2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/select2-bootstrap-5-theme.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/summernote-bs5.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary app-admin">

    <div class="app-wrapper">

        <!-- Navbar Atas -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link btn-sidebar-toggle" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka atau tutup sidebar">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>

                <div class="navbar-page-title d-none d-md-flex align-items-center gap-2 ms-2">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <span>Toko Elektronik Sinar Jaya</span>
                </div>

                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <div class="theme-toggle" role="group" aria-label="Mode tampilan">
                            <button type="button" class="btn-theme" data-bs-theme-value="light" title="Mode terang" aria-label="Mode terang">
                                <i class="bi bi-sun-fill"></i>
                            </button>
                            <button type="button" class="btn-theme" data-bs-theme-value="dark" title="Mode gelap" aria-label="Mode gelap">
                                <i class="bi bi-moon-stars-fill"></i>
                            </button>
                        </div>
                    </li>
                    <li class="nav-item d-none d-sm-block">
                        <span class="user-chip">
                            <span class="user-avatar"><?= html_escape($inisial) ?></span>
                            <span class="user-meta">
                                <span class="user-name"><?= html_escape($nama_pengguna) ?></span>
                                <span class="user-role">Administrator</span>
                            </span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('auth/logout') ?>" class="btn btn-sm btn-outline-danger btn-logout">
                            <i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Logout</span>
                        </a>
                    </li>
                </ul>

            </div>
        </nav>

        <!-- Sidebar Kiri -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

            <div class="sidebar-brand">
                <a href="<?= site_url('kategori') ?>" class="brand-link">
                    <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
                    <span class="brand-text-wrap">
                        <span class="brand-name">Sinar Jaya</span>
                        <span class="brand-sub">Toko Elektronik</span>
                    </span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">

                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview">

                        <li class="nav-header">Menu Utama</li>

                        <li class="nav-item">
                            <a href="<?= site_url('kategori') ?>" class="nav-link <?= $menu_aktif === 'kategori' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-tags"></i>
                                <p>Kategori</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= site_url('produk') ?>" class="nav-link <?= $menu_aktif === 'produk' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-box-seam"></i>
                                <p>Produk</p>
                            </a>
                        </li>

                    </ul>

                </nav>

                <div class="sidebar-foot">
                    <strong>Tugas 4 Pemrograman Web</strong>
                    CodeIgniter 3 &middot; AdminLTE 4
                </div>
            </div>

        </aside>

        <!-- Isi Halaman -->
        <main class="app-main">

            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <h3 class="page-title">
                            <?= html_escape($title) ?>
                        </h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="<?= site_url('kategori') ?>"><i class="bi bi-house-door me-1"></i>Admin</a>
                            </li>
                            <li class="breadcrumb-item active"><?= html_escape($title) ?></li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
