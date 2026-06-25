<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<style>

.profile-banner{
    background:linear-gradient(
        135deg,
        #4e73df,
        #224abe
    );

    color:white;

    border-radius:20px;

    padding:30px;

    box-shadow:0 5px 20px rgba(0,0,0,.15);
}

.profile-card{

    border:none;

    border-radius:20px;

    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.member-avatar{

    width:150px;
    height:150px;

    border-radius:50%;

    object-fit:cover;

    border:5px solid white;

    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.form-control{

    border-radius:12px;
}

.btn-save{

    border-radius:12px;

    padding:10px 25px;
}

</style>

<div class="profile-banner mb-4">

    <h2>
        👤 Profil Saya
    </h2>

    <p>
        Kelola data pribadi dan akun anggota Librio
    </p>

</div>

<form
action="<?= base_url('member/updateProfil') ?>"
method="post"
enctype="multipart/form-data">

<div class="row">

<div class="col-md-4">

<div class="card profile-card">

<div class="card-body text-center">

<?php if(!empty($anggota['foto'])): ?>

<img
src="<?= base_url('uploads/anggota/'.$anggota['foto']) ?>"
class="member-avatar">

<?php else: ?>

<i class="fas fa-user-circle fa-8x text-secondary"></i>

<?php endif; ?>

<h4 class="mt-3">

<?= $anggota['nama'] ?>

</h4>

<span class="badge badge-success">

<?= $anggota['status'] ?>

</span>

<hr>

<label>
Ubah Foto Profil
</label>

<input
type="file"
name="foto"
class="form-control">

</div>

</div>

</div>

<div class="col-md-8">

<div class="card profile-card">

<div class="card-body">

<div class="form-group">

<label>Nomor Anggota</label>

<input
type="text"
class="form-control"
value="<?= $anggota['nomor_anggota'] ?>"
readonly>

</div>

<div class="form-group">

<label>Nama Lengkap</label>

<input
type="text"
class="form-control"
value="<?= $anggota['nama'] ?>"
readonly>

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
class="form-control"
value="<?= $anggota['email'] ?>"
readonly>

</div>

<div class="form-group">

<label>Alamat</label>

<textarea
name="alamat"
rows="4"
class="form-control"><?= $anggota['alamat'] ?? '' ?></textarea>

</div>

<div class="form-group">

<label>No HP</label>

<input
type="text"
name="no_hp"
class="form-control"
value="<?= $anggota['no_hp'] ?? '' ?>">

</div>

<button
class="btn btn-primary btn-save">

<i class="fas fa-save"></i>
Simpan Perubahan

</button>

</div>

</div>

</div>

</div>

</form>

<?= $this->endSection() ?>