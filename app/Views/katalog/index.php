<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>LIBRIO OPAC</title>

<link rel="stylesheet"
href="<?= base_url('adminlte/plugins/fontawesome-free/css/all.min.css') ?>">

<link rel="stylesheet"
href="<?= base_url('adminlte/dist/css/adminlte.min.css') ?>">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    font-family:'Poppins',sans-serif;
}

body{
    background:#eef2f7;
}

/* HEADER */

.opac-header{

background:linear-gradient(135deg,#2563eb,#1d4ed8);

color:white;

padding:45px;

border-radius:20px;

margin-bottom:30px;

box-shadow:0 15px 30px rgba(0,0,0,.15);

}

/* SEARCH */

.search-box{

background:white;

padding:25px;

border-radius:18px;

box-shadow:0 8px 20px rgba(0,0,0,.08);

margin-bottom:30px;

}

/* FILTER */

.form-control{

border-radius:30px;

height:48px;

}

/* CARD */

.book-card{

border:none;

border-radius:18px;

overflow:hidden;

transition:.35s;

box-shadow:0 10px 25px rgba(0,0,0,.08);

height:100%;

}

.book-card:hover{

transform:translateY(-10px);

box-shadow:0 20px 40px rgba(0,0,0,.18);

}

.book-cover{

width:100%;

height:330px;

object-fit:cover;

}

.book-title{

font-size:20px;

font-weight:700;

min-height:55px;

}

.book-author{

color:#666;

font-size:15px;

}

.badge-category{

border-radius:30px;

padding:6px 14px;

}

.status-ready{

background:#28a745;

color:white;

padding:6px 14px;

border-radius:30px;

font-size:12px;

}

.status-empty{

background:#dc3545;

color:white;

padding:6px 14px;

border-radius:30px;

font-size:12px;

}

.btn-modern{

border-radius:30px;

}

/* MODAL */

.modal-content{

border-radius:20px;

overflow:hidden;

}

.modal-header{

border:none;

}

.rating{

font-size:18px;

color:#ffc107;

}

@media(max-width:768px){

.book-cover{

height:270px;

}

}

</style>

</head>

<body>

<div class="container py-5">

<div class="opac-header">

<div class="row align-items-center">

<div class="col-md-8">

<h1 class="font-weight-bold">

📚 LIBRIO OPAC

</h1>

<p class="mb-0">

Online Public Access Catalog

<br>

Cari, baca, lihat detail, dan pinjam koleksi perpustakaan secara online.

</p>

</div>

<div class="col-md-4 text-right">

<a
href="<?= base_url('logout') ?>"
class="btn btn-light btn-modern">

<i class="fas fa-sign-out-alt"></i>

Logout

</a>

</div>

</div>

</div>

<div class="search-box">

<form
method="get"
action="<?= base_url('katalog') ?>">

<div class="row">

<div class="col-md-6 mb-2">

<input

type="text"

name="keyword"

class="form-control"

placeholder="Cari Judul / Penulis / ISBN..."

value="<?= $_GET['keyword'] ?? '' ?>">

</div>

<div class="col-md-2 mb-2">

<select
name="kategori"
class="form-control">

<option value="">Semua Kategori</option>

<option value="Teknologi">Teknologi</option>

<option value="Novel">Novel</option>

<option value="Pendidikan">Pendidikan</option>

</select>

</div>

<div class="col-md-2 mb-2">

<select
name="status"
class="form-control">

<option value="">Semua Status</option>

<option value="tersedia">Tersedia</option>

<option value="habis">Stok Habis</option>

</select>

</div>

<div class="col-md-2 mb-2">

<button
class="btn btn-primary btn-block btn-modern">

<i class="fas fa-search"></i>

Cari

</button>

</div>

</div>

</form>

</div>

<div class="row">

<?php foreach($buku as $b): ?>
<div class="col-xl-3 col-lg-4 col-md-6 mb-4">

    <div class="card book-card">

        <!-- Cover -->
        <img
        src="<?= base_url('uploads/cover/'.$b['cover']) ?>"
        class="book-cover"
        alt="<?= $b['judul'] ?>">

        <div class="card-body">

            <!-- Rating -->
            <div class="rating mb-2">

                ★★★★★

                <small class="text-muted">

                    4.9

                </small>

            </div>

            <!-- Judul -->
            <h5 class="book-title">

                <?= $b['judul'] ?>

            </h5>

            <!-- Penulis -->
            <p class="book-author">

                <i class="fas fa-user-edit"></i>

                <?= $b['penulis'] ?>

            </p>

            <!-- Kategori -->
            <span class="badge badge-primary badge-category">

                <?= $b['nama_kategori'] ?? 'Umum' ?>

            </span>

            <br><br>

            <!-- Lokasi -->
            <small class="text-muted">

                <i class="fas fa-map-marker-alt text-danger"></i>

                <?= $b['lokasi_buku'] ?? '-' ?>

            </small>

            <br><br>

            <!-- Status Buku -->
            <?php if($b['stok'] > 0): ?>

                <span class="status-ready">

                    🟢 Tersedia

                </span>

            <?php else: ?>

                <span class="status-empty">

                    🔴 Stok Habis

                </span>

            <?php endif; ?>

            <hr>

            <!-- Tombol Detail -->
            <button
            class="btn btn-info btn-block btn-modern"
            data-toggle="modal"
            data-target="#detail<?= $b['id_buku'] ?>">

                <i class="fas fa-eye"></i>

                Detail Buku

            </button>

            <!-- Tombol Baca -->
            <a
            href="<?= base_url('buku/baca/'.$b['id_buku']) ?>"
            class="btn btn-primary btn-block btn-modern mt-2">

                <i class="fas fa-book-open"></i>

                Baca Online

            </a>

            <!-- Tombol Pinjam -->
            <?php if(session('role')=='member'): ?>

                <?php if($b['stok']>0): ?>

                    <a
                    href="<?= base_url('member/pinjam/'.$b['id_buku']) ?>"
                    class="btn btn-success btn-block btn-modern mt-2"
                    onclick="return confirm('Pinjam buku ini?')">

                        <i class="fas fa-book"></i>

                        Pinjam Buku

                    </a>

                <?php else: ?>

                    <button
                    class="btn btn-secondary btn-block btn-modern mt-2"
                    disabled>

                        <i class="fas fa-times-circle"></i>

                        Tidak Tersedia

                    </button>

                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>

    <!-- Modal akan ditempel di Bagian 3 -->
<!-- ================= MODAL DETAIL ================= -->

<div
class="modal fade"
id="detail<?= $b['id_buku'] ?>"
tabindex="-1"
role="dialog">

<div class="modal-dialog modal-xl modal-dialog-centered"
role="document">

<div class="modal-content">

<div class="modal-header bg-primary text-white">

<h4 class="mb-0">

📚 Detail Buku

</h4>

<button
type="button"
class="close text-white"
data-dismiss="modal">

<span>&times;</span>

</button>

</div>

<div class="modal-body">

<div class="row">

<!-- COVER -->

<div class="col-md-4 text-center">

<img
src="<?= base_url('uploads/cover/'.$b['cover']) ?>"
class="img-fluid rounded shadow mb-3"
style="max-height:500px;">

<span class="badge badge-success">

Stok :
<?= $b['stok'] ?>

</span>

</div>

<!-- INFORMASI -->

<div class="col-md-8">

<h2>

<?= $b['judul'] ?>

</h2>

<h5 class="text-muted">

<?= $b['penulis'] ?>

</h5>

<div class="rating mb-3">

★★★★★

<span class="text-secondary">

4.9 / 5

</span>

</div>

<table class="table table-striped table-bordered">

<tr>

<th width="220">

Kode Buku

</th>

<td>

<?= $b['kode_buku'] ?>

</td>

</tr>

<tr>

<th>

ISBN

</th>

<td>

<?= $b['isbn'] ?>

</td>

</tr>

<tr>

<th>

Kategori

</th>

<td>

<?= $b['nama_kategori'] ?? 'Umum' ?>

</td>

</tr>

<tr>

<th>

Nomor Panggil

</th>

<td>

<?= $b['nomor_panggil'] ?>

</td>

</tr>

<tr>

<th>

Nomor Klasifikasi

</th>

<td>

<?= $b['nomor_klasifikasi'] ?>

</td>

</tr>

<tr>

<th>

Lokasi Rak

</th>

<td>

<?= $b['lokasi_buku'] ?>

</td>

</tr>

<tr>

<th>

Penerbit

</th>

<td>

<?= $b['penerbit'] ?>

</td>

</tr>

<tr>

<th>

Tahun

</th>

<td>

<?= $b['tahun_terbit'] ?>

</td>

</tr>

<tr>

<th>

Jumlah Halaman

</th>

<td>

<?= $b['hal_romawi'] ?>,
<?= $b['hal_arab'] ?> hlm

</td>

</tr>

<tr>

<th>

Dimensi

</th>

<td>

<?= $b['dimensi'] ?>

</td>

</tr>

</table>

<hr>

<h5>

📖 Sinopsis

</h5>

<p style="text-align:justify;">

<?= !empty($b['sinopsis']) ? $b['sinopsis'] : 'Belum ada sinopsis.' ?>

</p>

</div>

</div>

</div>

<div class="modal-footer">

<a
href="<?= base_url('buku/baca/'.$b['id_buku']) ?>"
class="btn btn-primary btn-modern">

<i class="fas fa-book-open"></i>

Baca Online

</a>

<?php if(session('role')=='member'): ?>

<?php if($b['stok']>0): ?>

<a
href="<?= base_url('member/pinjam/'.$b['id_buku']) ?>"
class="btn btn-success btn-modern">

<i class="fas fa-book"></i>

Pinjam Buku

</a>

<?php endif; ?>

<?php endif; ?>

<button
type="button"
class="btn btn-secondary btn-modern"
data-dismiss="modal">

Tutup

</button>

</div>
</div>
</div>
</div>

</div> <!-- TUTUP col-xl-3 -->

<?php endforeach; ?>

</div>
<!-- END ROW -->

</div>
<!-- END CONTAINER -->

<script src="<?= base_url('adminlte/plugins/jquery/jquery.min.js') ?>"></script>

<script src="<?= base_url('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<script>

// Tooltip
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

// Efek hover card
$('.book-card').hover(
    function(){
        $(this).addClass('shadow-lg');
    },
    function(){
        $(this).removeClass('shadow-lg');
    }
);

</script>

</body>

</html>