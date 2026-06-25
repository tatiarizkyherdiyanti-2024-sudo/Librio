<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Librio</title>

    <link rel="stylesheet"
          href="<?= base_url('adminlte/plugins/fontawesome-free/css/all.min.css') ?>">

    <link rel="stylesheet"
          href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">

    <style>

    .brand-link{
        text-align:center;
        font-size:22px;
        font-weight:bold;
    }

    .user-panel{
        border-radius:10px;
        background:rgba(255,255,255,.08);
        padding:10px;
    }

    .nav-sidebar .nav-link{
        border-radius:8px;
        margin-bottom:4px;
    }

    .nav-sidebar .nav-link:hover{
        background:#0d6efd;
    }

    .nav-header{
        color:#adb5bd;
        font-weight:bold;
        letter-spacing:1px;
    }

    .small-box{
        border-radius:15px;
        overflow:hidden;
    }

    .card{
        border-radius:15px;
    }

    .btn-lg{
        border-radius:12px;
    }

    .bg-gradient-primary{
        background:linear-gradient(
            135deg,
            #4e73df,
            #224abe
        );
    }

    </style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <ul class="navbar-nav">

            <li class="nav-item">

                <a class="nav-link"
                   data-widget="pushmenu"
                   href="#"
                   role="button">

                    <i class="fas fa-bars"></i>

                </a>

            </li>

        </ul>

        <ul class="navbar-nav ml-auto">

            <li class="nav-item">

                <a href="<?= base_url('logout') ?>"
                   class="nav-link"
                   onclick="return confirm('Yakin ingin logout?')">

                    <i class="fas fa-sign-out-alt"></i>

                </a>

            </li>

        </ul>

    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="<?= base_url('/') ?>"
           class="brand-link">

            <span class="brand-text">
                📚 LIBRIO
            </span>

        </a>

        <div class="sidebar">

            <!-- User Panel -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">

                <div class="image">

                    <i class="fas fa-user-circle fa-2x text-white"></i>

                </div>

                <div class="info">

                    <a href="#"
                       class="d-block">

                        <?= session('nama') ?? 'Guest' ?>

                    </a>

                    <small class="text-light">

                        <?= ucfirst(session('role') ?? 'guest') ?>

                    </small>

                </div>

            </div>

            <nav class="mt-2">

                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu">

                <?php if(session()->get('role') == 'admin'): ?>

                    <li class="nav-header">
                        ADMINISTRATOR
                    </li>

                    <li class="nav-item">

                        <a href="<?= base_url('dashboard') ?>"
                           class="nav-link">

                            <i class="nav-icon fas fa-tachometer-alt"></i>

                            <p>Dashboard</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="<?= base_url('buku') ?>"
                           class="nav-link">

                            <i class="nav-icon fas fa-book"></i>

                            <p>Kelola Buku</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="<?= base_url('kategori') ?>"
                           class="nav-link">

                            <i class="nav-icon fas fa-tags"></i>

                            <p>Kategori</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="<?= base_url('anggota') ?>"
                           class="nav-link">

                            <i class="nav-icon fas fa-id-card"></i>

                            <p>Anggota</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="<?= base_url('user') ?>"
                           class="nav-link">

                            <i class="nav-icon fas fa-user-cog"></i>

                            <p>Kelola User</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="<?= base_url('peminjaman') ?>"
                           class="nav-link">

                            <i class="nav-icon fas fa-handshake"></i>

                            <p>Peminjaman</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="<?= base_url('pengembalian') ?>"
                           class="nav-link">

                            <i class="nav-icon fas fa-undo"></i>

                            <p>Pengembalian</p>
                            <li class="nav-item">

<a href="<?= base_url('pengumuman') ?>"
   class="nav-link">

<i class="nav-icon fas fa-bullhorn"></i>

<p>Pengumuman</p>

</a>

</li>

                        </a>

                    </li>

<?php elseif(session()->get('role') == 'member'): ?>

    <li class="nav-header">
        MEMBER AREA
    </li>

    <li class="nav-item">

        <a href="<?= base_url('member/dashboard') ?>"
           class="nav-link">

            <i class="nav-icon fas fa-home"></i>

            <p>Dashboard Saya</p>

        </a>

    </li>

    <li class="nav-item">

        <a href="<?= base_url('katalog') ?>"
           class="nav-link">

            <i class="nav-icon fas fa-search"></i>

            <p>Katalog Buku</p>

        </a>

    </li>
    <li class="nav-item">

    <a href="<?= base_url('member/buku-saya') ?>"
       class="nav-link">

        <i class="nav-icon fas fa-book-reader"></i>

        <p>Buku Saya</p>

    </a>

</li>

    <li class="nav-item">

        <a href="<?= base_url('member/riwayat') ?>"
           class="nav-link">

            <i class="nav-icon fas fa-history"></i>

            <p>Riwayat Pinjam</p>

        </a>

    </li>

    <li class="nav-item">

        <a href="<?= base_url('member/kartu') ?>"
   class="nav-link">

    <i class="nav-icon fas fa-id-badge"></i>

    <p>Kartu Anggota</p>

</a>

    </li>

    <li class="nav-item">

        <a href="<?= base_url('member/profil') ?>"
           class="nav-link">

            <i class="nav-icon fas fa-user-edit"></i>

            <p>Profil Saya</p>

        </a>

    </li>

<?php endif; ?>

                </ul>

            </nav>

        </div>

    </aside>

    <!-- Content -->
    <div class="content-wrapper">

        <section class="content pt-3">

            <div class="container-fluid">

                <?= $this->renderSection('content') ?>

            </div>

        </section>

    </div>

</div>

<script src="<?= base_url('adminlte/plugins/jquery/jquery.min.js') ?>"></script>

<script src="<?= base_url('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<script src="<?= base_url('adminlte/dist/js/adminlte.min.js') ?>"></script>

</body>
</html>