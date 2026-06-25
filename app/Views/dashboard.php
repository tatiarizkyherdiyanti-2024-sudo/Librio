<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
<div class="alert alert-info shadow">

<h5>
👋 Selamat Datang, <?= session('nama') ?>
</h5>

Anda login sebagai
<b><?= ucfirst(session('role')) ?></b>

</div>
    <!-- Hero -->
    <div class="jumbotron bg-primary text-white">

        <h1 class="display-4">
            📚 LIBRIO
        </h1>

        <p class="lead">
            Digital Library Management System
        </p>

        <hr class="bg-light">

        <p>
            "Membaca adalah jendela dunia dan perpustakaan adalah pintunya."
        </p>

    </div>

    <!-- Statistik -->
     <div class="row mt-3">

<div class="col-md-3">

<a href="<?= base_url('buku/tambah') ?>"
class="btn btn-primary btn-block">

<i class="fas fa-book-medical"></i>

Tambah Buku

</a>

</div>

<div class="col-md-3">

<a href="<?= base_url('anggota/tambah') ?>"
class="btn btn-success btn-block">

<i class="fas fa-user-plus"></i>

Tambah Anggota

</a>

</div>

<div class="col-md-3">

<a href="<?= base_url('peminjaman/tambah') ?>"
class="btn btn-warning btn-block">

<i class="fas fa-handshake"></i>

Peminjaman

</a>

</div>

<div class="col-md-3">

<a href="<?= base_url('user') ?>"
class="btn btn-danger btn-block">

<i class="fas fa-users-cog"></i>

Kelola User

</a>

</div>

</div>
    <div class="row">
        <!-- Tentang Librio -->
<div class="card">

    <div class="card-header bg-primary">

        <h3 class="card-title">
            Tentang Librio
        </h3>

    </div>

    <div class="card-body">

        <p>
            Librio merupakan sistem perpustakaan digital yang dirancang
            untuk membantu pengelolaan koleksi buku, data anggota,
            peminjaman, dan pengembalian buku secara terintegrasi.
        </p>

        <p>
            Melalui Librio, pengguna dapat mengakses informasi koleksi,
            membaca buku digital, serta memanfaatkan layanan
            perpustakaan dengan lebih mudah, cepat, dan efisien.
        </p>

    </div>

</div>

<!-- SOP -->
<div class="card">

    <div class="card-header bg-success">

        <h3 class="card-title">
            SOP Penggunaan Perpustakaan
        </h3>

    </div>

    <div class="card-body">

        <ol>

            <li>Gunakan akun pribadi yang telah terdaftar.</li>

            <li>Peminjaman buku maksimal 7 hari.</li>

            <li>Keterlambatan pengembalian dikenakan denda Rp1.000 per hari.</li>

            <li>Pengguna wajib menjaga kondisi buku yang dipinjam.</li>

            <li>Dilarang menyebarluaskan file buku digital tanpa izin.</li>

            <li>Patuhi seluruh peraturan perpustakaan yang berlaku.</li>

        </ol>

    </div>

</div>

        <div class="col-lg-3">

            <div class="small-box bg-info">

                <div class="inner">
                    <h3><?= $total_buku ?></h3>
                    <p>Total Buku</p>
                </div>

                <div class="icon">
                    <i class="fas fa-book"></i>
                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="small-box bg-success">

                <div class="inner">
                    <h3><?= $total_anggota ?></h3>
                    <p>Total Anggota</p>
                </div>

                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="small-box bg-warning">

                <div class="inner">
                    <h3><?= $total_peminjaman ?></h3>
                    <p>Peminjaman Aktif</p>
                </div>

                <div class="icon">
                    <i class="fas fa-handshake"></i>
                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="small-box bg-danger">

                <div class="inner">
                    <h3><?= $total_pengembalian ?></h3>
                    <p>Pengembalian</p>
                </div>

                <div class="icon">
                    <i class="fas fa-undo"></i>
                </div>

            </div>

        </div>
<div class="card mt-4 shadow">

<div class="card-header bg-dark">

<h4>

📈 Statistik Perpustakaan

</h4>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-4 text-center">

<h2 class="text-primary">

<?= $total_buku ?>

</h2>

Koleksi Buku

</div>

<div class="col-md-4 text-center">

<h2 class="text-success">

<?= $total_anggota ?>

</h2>

Anggota Aktif

</div>

<div class="col-md-4 text-center">

<h2 class="text-warning">

<?= $total_peminjaman ?>

</h2>

Transaksi

</div>

</div>

</div>

</div>
    </div>
    <?= $this->endSection() ?>