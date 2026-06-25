<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">

                Data Pengembalian Buku

            </h3>

        </div>

        <div class="card-body">

            <?php if (session()->getFlashdata('success')) : ?>

                <div class="alert alert-success">

                    <?= session()->getFlashdata('success') ?>

                </div>

            <?php endif; ?>

            <table class="table table-bordered table-striped">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Deadline</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;
                    foreach ($pengembalian as $p) :
                    ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td><?= $p['nama'] ?></td>

                        <td><?= $p['judul'] ?></td>

                        <td>
                            <?= $p['tanggal_pinjam'] ?>
                        </td>

                        <tr>

    <td><?= $no++ ?></td>

    <td><?= $p['nama'] ?></td>

    <td><?= $p['judul'] ?></td>

    <td>
        <?= $p['tanggal_pinjam'] ?>
    </td>

    <td>
        <?= $p['tanggal_kembali'] ?>
    </td>


   <td>

<?php
$denda = 0;

$hariIni = date('Y-m-d');
$deadline = $p['tanggal_kembali'];

if ($hariIni > $deadline) {

    $selisih =
        (strtotime($hariIni) - strtotime($deadline))
        / (60 * 60 * 24);

    $denda = floor($selisih) * 1000;
}
?>

<strong>
Rp <?= number_format($denda,0,',','.') ?>
</strong>

</td>

    <td>

        <span class="badge badge-warning">

            <?= $p['status'] ?>

        </span>

    </td>

    <td>

        <a href="<?= base_url('pengembalian/kembalikan/' . $p['id_peminjaman']) ?>"
           class="btn btn-success btn-sm"
           onclick="return confirm('Yakin buku dikembalikan?')">

            Kembalikan

        </a>

    </td>

</tr>

                        <td>

                            <a href="<?= base_url('pengembalian/kembalikan/' . $p['id_peminjaman']) ?>"
                               class="btn btn-success btn-sm"
                               onclick="return confirm('Yakin buku dikembalikan?')">

                                Kembalikan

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