<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

<div class="card-header">

<h3>Data Pengumuman</h3>

<a href="<?= base_url('pengumuman/tambah') ?>"
   class="btn btn-primary">

Tambah Pengumuman

</a>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th>Judul</th>

<th>Tanggal</th>

<th>Status</th>

<th>Aksi</th>

</tr>

<?php foreach($pengumuman as $p): ?>

<tr>

<td><?= $p['judul'] ?></td>

<td><?= $p['tanggal'] ?></td>

<td><?= $p['status'] ?></td>

<td>

<a
href="<?= base_url('pengumuman/hapus/'.$p['id_pengumuman']) ?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</div>

<?= $this->endSection() ?>