<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-primary">

<h4 class="text-white">
Kartu Anggota Digital
</h4>

</div>

<div class="card-body text-center">

<?php if(!empty($anggota['foto'])): ?>

<img
src="<?= base_url('uploads/anggota/'.$anggota['foto']) ?>"
width="120"
class="rounded-circle mb-3">

<?php else: ?>

<i class="fas fa-user-circle fa-6x text-secondary"></i>

<?php endif; ?>

<h3>
<?= $anggota['nama'] ?>
</h3>

<p>
No. Anggota :
<b><?= $anggota['nomor_anggota'] ?></b>
</p>

<p>
Jenis :
<?= $anggota['jenis_anggota'] ?>
</p>

<img
src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?= $anggota['nomor_anggota'] ?>">

<br><br>

<a
href="<?= base_url('anggota/pdf/'.session('id_user')) ?>"
class="btn btn-danger">

<i class="fas fa-file-pdf"></i>
Download PDF

</a>

<button
onclick="window.print()"
class="btn btn-success">

<i class="fas fa-print"></i>
Cetak

</button>

<i class="fas fa-print"></i>
Cetak Kartu

</button>

</div>

</div>

</div>

</div>

<?= $this->endSection() ?>