```php
<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card shadow">

    <div class="card-header bg-primary">

        <h3 class="mb-0">
            📚 Riwayat Peminjaman
        </h3>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach($riwayat as $r): ?>

                    <tr>

                        <td width="90">

                            <?php if(!empty($r['cover'])): ?>

                                <img
                                    src="<?= base_url('uploads/cover/'.$r['cover']) ?>"
                                    width="60"
                                    class="img-thumbnail">

                            <?php else: ?>

                                <img
                                    src="https://via.placeholder.com/60x80?text=Buku"
                                    width="60"
                                    class="img-thumbnail">

                            <?php endif; ?>

                        </td>

                        <td>

                            <strong>
                                <?= $r['judul'] ?>
                            </strong>

                        </td>

                        <td>

                            <?= $r['tanggal_pinjam'] ?>

                        </td>

                        <td>

                            <?= $r['tanggal_kembali'] ?>

                        </td>

                        <td>

                            <?php

                            if($r['status']=='Dipinjam'){

                                echo '
                                <span class="badge badge-warning">
                                Dipinjam
                                </span>';

                            }elseif($r['status']=='Dikembalikan'){

                                echo '
                                <span class="badge badge-success">
                                Dikembalikan
                                </span>';

                            }else{

                                echo '
                                <span class="badge badge-danger">
                                Terlambat
                                </span>';

                            }

                            ?>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->endSection() ?>
```
