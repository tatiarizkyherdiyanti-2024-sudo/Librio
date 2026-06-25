<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">
                Data Peminjaman
            </h3>

            <div class="card-tools">

                <a href="<?= base_url('peminjaman/tambah') ?>"
                   class="btn btn-primary btn-sm">

                    + Pinjam Buku

                </a>

            </div>

        </div>

        <div class="card-body">

            <?php if(session()->getFlashdata('success')) : ?>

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
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php $no=1; ?>
                    <?php foreach($peminjaman as $p): ?>

                    <tr>

                        <td><?= $no++ ?></td>
                        <td><?= $p['nama'] ?></td>
                        <td><?= $p['judul'] ?></td>
                        <td><?= $p['tanggal_pinjam'] ?></td>
                        <td><?= $p['tanggal_kembali'] ?></td>

                        <td>

                            <?php if($p['status']=='Dipinjam'): ?>

                                <span class="badge badge-warning">
                                    Dipinjam
                                </span>

                            <?php else: ?>

                                <span class="badge badge-success">
                                    Dikembalikan
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                        <?php if($p['status']=='Dipinjam'): ?>

                            <a href="<?= base_url('peminjaman/kembalikan/'.$p['id_peminjaman']) ?>"
                               class="btn btn-success btn-sm"
                               onclick="return confirm('Kembalikan buku?')">

                               Kembalikan

                            </a>

                        <?php endif; ?>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->endSection() ?>