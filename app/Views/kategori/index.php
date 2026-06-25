<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">Data Kategori</h3>

            <div class="card-tools">
                <a href="<?= base_url('kategori/tambah') ?>"
                   class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Kategori
                </a>
            </div>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Kategori</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($kategori)) : ?>

                        <?php $no = 1; ?>
                        <?php foreach ($kategori as $k) : ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td><?= $k['nama_kategori'] ?></td>

                                <td>

    <a href="<?= base_url('kategori/edit/' . $k['id_kategori']) ?>"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <a href="<?= base_url('kategori/hapus/' . $k['id_kategori']) ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin ingin menghapus kategori ini?')">
        Hapus
    </a>

</td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada data kategori
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->endSection() ?>