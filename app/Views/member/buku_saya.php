<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

<div class="card-header bg-primary">

<h3>
📖 Buku Saya
</h3>

</div>

<div class="card-body">

<?php if(!empty($buku)): ?>

<div class="row">

<?php foreach($buku as $b): ?>

<div class="col-md-6">

<div class="card shadow-sm">

<div class="card-body">

<div class="row">

<div class="col-md-4">

<img
src="<?= base_url('uploads/cover/'.$b['cover']) ?>"
class="img-fluid">

</div>

<div class="col-md-8">

<h5>

<?= $b['judul'] ?>

</h5>

<p>

Pinjam :
<?= $b['tanggal_pinjam'] ?>

<br>

Kembali :
<?= $b['tanggal_kembali'] ?>

</p>

<a
href="<?= base_url('member/kembalikan/'.$b['id_peminjaman']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Kembalikan buku ini?')">

<i class="fas fa-undo"></i>

Kembalikan

</a>

</div>

</div>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

<?php else: ?>

<div class="alert alert-info">

Belum ada buku yang sedang dipinjam.

</div>

<?php endif; ?>

</div>

</div>

<?= $this->endSection() ?>