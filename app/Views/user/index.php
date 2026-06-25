<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

<div class="card-header">

<h3 class="card-title">

Kelola User

</h3>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>Nama</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php foreach($users as $u): ?>

<tr>

<td><?= $u['nama'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['role'] ?></td>
<td><?= $u['status'] ?></td>

<td>

<a href="<?= base_url('user/edit/'.$u['id_user']) ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a href="<?= base_url('user/hapus/'.$u['id_user']) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus user?')">

Hapus

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<?= $this->endSection() ?>