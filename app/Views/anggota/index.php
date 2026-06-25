<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Data Anggota</h3>

            <div class="card-tools">
                <a href="<?= base_url('anggota/tambah') ?>"
                   class="btn btn-primary btn-sm">
                    + Tambah Anggota
                </a>
            </div>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>No Anggota</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php $no=1; ?>
                <?php foreach($anggota as $a): ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>
                       <?php if($a['foto']) : ?>

    <img
        src="<?= base_url('uploads/anggota/'.$a['foto']) ?>"
        width="60"
        class="img-thumbnail">

<?php else : ?>

    <span class="text-muted">
        Tidak ada foto
    </span>

<?php endif; ?>
                    </td>

                    <td><?= $a['kode_anggota'] ?? '-' ?></td>
                    <td><?= $a['nama'] ?></td>
                    <td><?= $a['jenis_anggota'] ?></td>
                    <td><?= $a['status'] ?></td>

                    <td>

    <a href="<?= base_url('anggota/edit/'.$a['id_anggota']) ?>"
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <a href="<?= base_url('anggota/hapus/'.$a['id_anggota']) ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Hapus anggota?')">
       Hapus
    </a>

    <a href="<?= base_url('anggota/kartu/'.$a['id_anggota']) ?>"
       class="btn btn-info btn-sm"
       target="_blank">
       Kartu
    </a>

</td>

                </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->endSection() ?>