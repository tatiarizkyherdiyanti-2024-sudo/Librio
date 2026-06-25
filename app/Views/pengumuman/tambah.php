<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

<div class="card-header">

<h3>Tambah Pengumuman</h3>

</div>

<form
action="<?= base_url('pengumuman/simpan') ?>"
method="post">

<div class="card-body">

<label>Judul</label>

<input
type="text"
name="judul"
class="form-control">

<br>

<label>Isi Pengumuman</label>

<textarea
name="isi"
class="form-control"
rows="5"></textarea>

<br>

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control">

<br>

<label>Status</label>

<select
name="status"
class="form-control">

<option>Aktif</option>

<option>Nonaktif</option>

</select>

</div>

<div class="card-footer">

<button
class="btn btn-success">

Simpan

</button>

</div>

</form>

</div>

<?= $this->endSection() ?>