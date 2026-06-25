<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="#">

📚 LIBRIO

</a>

<button class="navbar-toggler"
        data-toggle="collapse"
        data-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
     id="menu">

<li class="nav-item mr-2">

<button
id="toggleTheme"
class="btn btn-sm btn-outline-light">

🌙 Dark Mode

</button>

</li>

<li class="nav-item">

<a class="nav-link"
   href="#tentang">

Tentang

</a>

</li>

<li class="nav-item">

<a class="nav-link"
   href="<?= base_url('katalog') ?>">

Katalog

</a>

</li>

<li class="nav-item">

<a class="nav-link"
   href="<?= base_url('login') ?>">

Login

</a>

</li>

</ul>

</div>

</div>

</nav>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>LIBRIO</title>

<link rel="stylesheet"
href="<?= base_url('adminlte/plugins/fontawesome-free/css/all.min.css') ?>">

<link rel="stylesheet"
href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">

<style>
   .dark-mode{

    background:#121212 !important;
    color:white !important;

}

.dark-mode .card{

    background:#1e1e1e;
    color:white;

}

.dark-mode .navbar{

    background:#111 !important;

}

.dark-mode .footer{

    background:#000 !important;

}

.dark-mode .card-header{

    color:white;

}

.dark-mode .text-muted{

    color:#cfcfcf !important;

}
.hero{

background:
linear-gradient(
rgba(0,0,0,.6),
rgba(0,0,0,.6)
),

url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da');

background-size:cover;
background-position:center;
height:80vh;
display:flex;
align-items:center;
color:white;

}

<div class="input-group mt-4">

<input
type="text"
name="keyword"
class="form-control form-control-lg"
placeholder="Cari Judul Buku...">

<div class="input-group-append">

<button
class="btn btn-warning btn-lg">

Cari

</button>

</div>

</div>

</form>

}

.feature-card{
    transition:0.3s;
}

.feature-card:hover{
    transform:translateY(-8px);
}

.footer{
    background:#343a40;
    color:white;
    padding:25px;
}

</style>

</head>
<script>

const tombol =
document.getElementById(
'toggleTheme'
);

if(
localStorage.getItem(
'theme'
) == 'dark'
){

    document.body.classList
    .add('dark-mode');

    tombol.innerHTML =
    '☀️ Light Mode';

}

tombol.addEventListener(
'click',
function(){

    document.body.classList
    .toggle('dark-mode');

    if(
        document.body.classList
        .contains('dark-mode')
    ){

        localStorage.setItem(
            'theme',
            'dark'
        );

        tombol.innerHTML =
        '☀️ Light Mode';

    }else{

        localStorage.setItem(
            'theme',
            'light'
        );

        tombol.innerHTML =
        '🌙 Dark Mode';

    }

});
</script>

<body>

<section class="hero">

<div class="container text-center">

<h1 class="display-3 font-weight-bold">
📚 LIBRIO
</h1>

<p class="lead">
Digital Library Management System
</p>

<p>
Perpustakaan Digital Modern untuk Mendukung
Pembelajaran, Penelitian dan Literasi Informasi
</p>
<form action="<?= base_url('katalog') ?>" method="get">

<div class="mt-4">

<a href="<?= base_url('login') ?>"
   class="btn btn-light btn-lg">

   Login

</a>

<a href="<?= base_url('register') ?>"
   class="btn btn-warning btn-lg">

   Daftar Member

</a>

<a href="<?= base_url('katalog') ?>"
   class="btn btn-success btn-lg">

   Katalog Buku

</a>

</div>

</div>

</section>

<!-- CAROUSEL BUKU TERBARU -->

<section class="py-5 bg-light">

<div class="container">

<h2 class="text-center mb-5">

📚 Buku Terbaru

</h2>

<div id="carouselBuku"
     class="carousel slide"
     data-ride="carousel">

<div class="carousel-inner">

<?php
$active = true;
foreach($buku_terbaru as $b):
?>

<div class="carousel-item <?= $active ? 'active' : '' ?>">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow-lg border-0">

<div class="row no-gutters">

<div class="col-md-4">

<img
src="<?= base_url('uploads/cover/'.$b['cover']) ?>"
class="img-fluid"
style="
height:420px;
width:100%;
object-fit:cover;
">

</div>

<div class="col-md-8">

<div class="card-body p-5">

<span class="badge badge-success">

Stok:
<?= $b['stok'] ?>

</span>

<h2 class="mt-3">

<?= $b['judul'] ?>

</h2>

<p class="text-muted">

<?= $b['penulis'] ?>

</p>

<hr>

<a
href="<?= base_url('katalog') ?>"
class="btn btn-primary btn-lg">

Lihat Buku

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

<?php
$active = false;
endforeach;
?>

</div>

<a class="carousel-control-prev"
href="#carouselBuku"
role="button"
data-slide="prev">

<span class="carousel-control-prev-icon"></span>

</a>

<a class="carousel-control-next"
href="#carouselBuku"
role="button"
data-slide="next">

<span class="carousel-control-next-icon"></span>

</a>

</div>

</div>

</section>
<!-- PENGUMUMAN PERPUSTAKAAN -->

<div class="container mt-5">

<div class="card shadow-lg border-0">

<div class="card-header bg-danger">

<h4 class="mb-0 text-white">

📢 Pengumuman Perpustakaan
<div class="bg-dark text-white p-2 rounded">

<marquee>

📢 Koleksi baru telah tersedia |
📚 Perpanjangan peminjaman dapat dilakukan secara online |
🕒 Jam layanan Senin–Jumat 08.00–16.00 WIB |
⚠ Denda keterlambatan Rp1.000/hari

</marquee>

</div>
</h4>

</div>

<div class="card-body p-4">

<div class="alert alert-warning mb-3">

<strong>📚 Koleksi Baru:</strong>
Buku-buku terbaru telah tersedia di katalog digital Librio.

</div>

<div class="alert alert-info mb-3">

<strong>🕒 Informasi Layanan:</strong>
Perpustakaan buka Senin–Jumat pukul 08.00–16.00 WIB.

</div>

<div class="alert alert-success mb-0">

<strong>🎓 Pengingat:</strong>
Maksimal peminjaman buku adalah 7 hari.

</div>

</div>

</div>

</div>
<?php if(!empty($pengumuman)): ?>

<div class="container mt-5">

    <div class="card shadow border-0">

        <div class="card-header bg-danger">

            <h4 class="mb-0">
                📢 Pengumuman Perpustakaan
            </h4>

        </div>

        <div class="card-body">

            <?php foreach($pengumuman as $p): ?>

                <div class="alert alert-warning">

                    <h5>
                        <?= $p['judul'] ?>
                    </h5>

                    <p class="mb-1">
                        <?= $p['isi'] ?>
                    </p>

                    <small class="text-muted">
                        <?= $p['tanggal'] ?>
                    </small>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</div>

<?php endif; ?>
<div class="container mt-5">

    <div class="card shadow-lg border-0">

        <div class="card-header bg-info">

            <h4 class="mb-0">
               <?php

$jam = date('H');

if($jam >= 8 && $jam < 16){

    $status = 'BUKA';

    $warna = 'success';

}else{

    $status = 'TUTUP';

    $warna = 'danger';

}

?>
                🕒 Jam Layanan Perpustakaan
            </h4>

        </div>

        <div class="card-body">

            <div class="row text-center">

                <div class="col-md-3">

                    <div class="p-4 rounded bg-light">

                        <i class="fas fa-calendar-day fa-3x text-primary mb-3"></i>

                        <h5>Senin - Jumat</h5>

                        <h3>08.00 - 16.00</h3>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="p-4 rounded bg-light">

                        <i class="fas fa-book-reader fa-3x text-success mb-3"></i>

                        <h5>Sabtu</h5>

                        <h3>08.00 - 12.00</h3>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="p-4 rounded bg-light">

                        <i class="fas fa-coffee fa-3x text-warning mb-3"></i>

                        <h5>Istirahat</h5>

                        <h3>12.00 - 13.00</h3>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="p-4 rounded bg-light">

                        <i class="fas fa-door-closed fa-3x text-danger mb-3"></i>

                        <h5>Minggu</h5>

                        <h3>Tutup</h3>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- STATISTIK -->
<div class="container mt-5">

<div class="row">

<div class="col-md-4">

<div class="card feature-card shadow">

<div class="card-body text-center">

<i class="fas fa-book fa-3x text-primary"></i>

<h3 class="mt-3">
<?= $total_buku ?>
</h3>

<p>Total Buku</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card feature-card shadow">

<div class="card-body text-center">

<i class="fas fa-users fa-3x text-success"></i>

<h3 class="mt-3">
<?= $total_anggota ?>
</h3>

<p>Total Anggota</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card feature-card shadow">

<div class="card-body text-center">

<i class="fas fa-handshake fa-3x text-warning"></i>

<h3 class="mt-3">
<?= $total_peminjaman ?>
</h3>

<p>Total Peminjaman</p>

</div>

</div>

</div>

</div>

</div>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary">

<h4>
Tentang Librio
</h4>

</div>

<div class="card-body">

Librio merupakan sistem perpustakaan digital
yang memudahkan pengelolaan koleksi,
anggota, peminjaman dan pengembalian buku
secara modern dan terintegrasi.

</div>

</div>

</div>

<div class="container mt-4 mb-5">

<div class="card shadow">

<div class="card-header bg-success">

<h4>
SOP Penggunaan
</h4>

</div>

<div class="card-body">

<ol>

<li>Daftar akun terlebih dahulu.</li>

<li>Login sebagai Member.</li>

<li>Cari buku melalui katalog.</li>

<li>Peminjaman maksimal 7 hari.</li>

<li>Denda keterlambatan Rp1.000/hari.</li>

</ol>

</div>

</div>

</div>

<!-- HUBUNGI KAMI -->

<div class="container mt-5 mb-5">

<div class="card shadow-lg border-0">

<div class="card-header bg-primary">

<h4 class="mb-0 text-white">

📞 Hubungi Kami

</h4>

</div>

<div class="card-body">

<div class="row text-center">

<div class="col-md-3">

<i class="fab fa-whatsapp fa-3x text-success mb-3"></i>

<h5>WhatsApp</h5>

<a
href="https://wa.me/6281234567890"
target="_blank">

0812-3456-7890

</a>

</div>

<div class="col-md-3">

<i class="fas fa-envelope fa-3x text-danger mb-3"></i>

<h5>Email</h5>

<a href="mailto:librio@library.com">

librio@library.com

</a>

</div>

<div class="col-md-3">

<i class="fab fa-instagram fa-3x text-danger mb-3"></i>

<h5>Instagram</h5>

<a
href="https://instagram.com/librio.library"
target="_blank">

@librio.library

</a>

</div>

<div class="col-md-3">

<i class="fas fa-map-marker-alt fa-3x text-warning mb-3"></i>

<h5>Alamat</h5>

<p>

Surabaya, Jawa Timur

</p>

</div>

</div>

<hr>

<div class="text-center">

<a
href="https://wa.me/62895349751188"
target="_blank"
class="btn btn-success btn-lg shadow">

<i class="fab fa-whatsapp"></i>

Chat Admin Perpustakaan

</a>

</div>

</div>

</div>

</div>

<footer class="footer text-center">

<h5>
📚 LIBRIO
</h5>

Perpustakaan Digital Modern © 2026

</footer>
            </div>

        </div>

    </div>

</div>

</footer>
<script src="<?= base_url('adminlte/plugins/jquery/jquery.min.js') ?>"></script>

<script src="<?= base_url('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script>

$('.carousel').carousel({
    interval: 3000
});

</script>
</body>

</html>