<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">Data Buku</h3>

            <div class="card-tools">
                <a href="<?= base_url('buku/tambah') ?>"
                   class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Buku
                </a>
            </div>

        </div>

        <div class="card-body">
            <form method="get"
      action="<?= base_url('buku') ?>"
      class="mb-3">

    <div class="row">

        <div class="col-md-10">

            <input type="text"
                   name="keyword"
                   class="form-control"
                   placeholder="Cari judul, penulis, nomor panggil, klasifikasi..."
                   value="<?= $_GET['keyword'] ?? '' ?>">

        </div>

        <div class="col-md-2">

            <button type="submit"
                    class="btn btn-primary btn-block">

                Cari

            </button>

        </div>

    </div>

</form>

            <?php if (session()->getFlashdata('success')) : ?>

                <div class="alert alert-success" id="notif">
                    <?= session()->getFlashdata('success') ?>
                </div>

                <script>
                    setTimeout(function() {
                        document.getElementById('notif').style.display = 'none';
                    }, 3000);
                </script>

            <?php endif; ?>

            <table class="table table-bordered table-striped">

                <thead>
    <tr>
        <th width="60">No</th>
        <th>Cover</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>No. Panggil</th>
        <th>Klasifikasi</th>
        <th>Lokasi</th>
        <th>Detail Buku</th>
        <th>Stok</th>
        <th width="180">Aksi</th>
    </tr>
</thead>

                <tbody>

                    <?php if (!empty($buku)) : ?>

                        <?php $no = 1; ?>
                        <?php foreach ($buku as $b) : ?>

                            <tr>

    <td><?= $no++ ?></td>

    <td>

<?php if (!empty($b['cover'])) : ?>

    <?php if (!empty($b['file_buku'])) : ?>

        <a href="<?= base_url('uploads/buku/' . $b['file_buku']) ?>"
           target="_blank">

            <img src="<?= base_url('uploads/cover/' . $b['cover']) ?>"
                 width="70"
                 class="img-thumbnail">

        </a>

    <?php else : ?>

        <img src="<?= base_url('uploads/cover/' . $b['cover']) ?>"
             width="70"
             class="img-thumbnail">

    <?php endif; ?>

<?php else : ?>

    <span class="text-muted">
        Tidak ada cover
    </span>

<?php endif; ?>

</td>

    <td><?= $b['judul'] ?></td>

    <td><?= $b['penulis'] ?></td>

    <td><?= $b['nomor_panggil'] ?? '-' ?></td>

    <td><?= $b['nomor_klasifikasi'] ?? '-' ?></td>
    <td><?= $b['lokasi_buku'] ?? '-' ?></td>

    <td>
    <?= $b['hal_romawi'] ?? 0 ?>,
    <?= $b['hal_arab'] ?? 0 ?> hlm
    <br>

    <?= $b['dimensi'] ?? '-' ?>
</td>

    <td><?= $b['stok'] ?></td>

    <td>

        <a href="<?= base_url('buku/edit/' . $b['id_buku']) ?>"
           class="btn btn-warning btn-sm">
            Edit
        </a>

        <a href="<?= base_url('buku/hapus/' . $b['id_buku']) ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin ingin menghapus data buku?')">
            Hapus
        </a>

    </td>

</tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                       <tr>
    <td colspan="10" class="text-center">
        Belum ada data buku
    </td>
</tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->endSection() ?>