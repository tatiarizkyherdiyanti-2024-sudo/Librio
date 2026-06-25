<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<style>

.welcome-card{
    background:linear-gradient(
        135deg,
        #4e73df,
        #224abe
    );
    color:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.profile-card{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.member-card{
    background:linear-gradient(
        135deg,
        #0f2027,
        #203a43,
        #2c5364
    );
    color:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.20);
}

.stat-card{
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.10);
}

.member-avatar{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:50%;
    border:4px solid #fff;
}

.qr-box{
    background:white;
    padding:10px;
    border-radius:10px;
}

</style>

<div class="row">

    <div class="col-md-8">

        <div class="card welcome-card">

            <div class="card-body">

                <h2>
                    Selamat Datang,
                    <?= session('nama') ?> 👋
                    <?php if(!empty($notifikasi)): ?>

<div class="alert alert-warning">

<h5>

🔔 Notifikasi Peminjaman

</h5>

<hr>

<?php foreach($notifikasi as $n): ?>

<p><?= $n ?></p>

<?php endforeach; ?>

</div>

<?php endif; ?>
                </h2>

                <p>
                    Akses koleksi digital perpustakaan,
                    riwayat peminjaman dan kartu anggota.
                </p>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card profile-card">

            <div class="card-body text-center">

                <?php if(!empty($anggota['foto'])): ?>

                    <img
                        src="<?= base_url('uploads/anggota/'.$anggota['foto']) ?>"
                        class="member-avatar"
                        width="120">

                <?php else: ?>

                    <i class="fas fa-user-circle fa-6x text-secondary"></i>

                <?php endif; ?>

                <h4 class="mt-3">
                    <?= $anggota['nama'] ?? '-' ?>
                </h4>

                <span class="badge badge-success">
                    <?= $anggota['status'] ?? '-' ?>
                </span>

            </div>

        </div>

    </div>

</div>

<div class="card member-card">

<div class="card-body">

    <div class="card-body">

        <div class="row">

            <div class="col-md-8">
<h3>
📚 LIBRIO DIGITAL LIBRARY
</h3>

<hr style="background:white;">
                <h5>
                    <?= $anggota['nama'] ?? '-' ?>
                </h5>

                <p>
                    Nomor Anggota :
                    <b>
                        <?= $anggota['nomor_anggota'] ?? '-' ?>
                    </b>
                </p>

                <p>
                    Jenis Anggota :
                    <?= $anggota['jenis_anggota'] ?? '-' ?>
                </p>

                <p>
                    Tanggal Daftar :
                    <?= $anggota['tanggal_daftar'] ?? '-' ?>
                </p>

            </div>

            <div class="col-md-4 text-center">

                <div class="qr-box">

<img
src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=<?= $anggota['nomor_anggota'] ?? '' ?>">

</div>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-md-4">

        <div class="small-box bg-info stat-card">

            <div class="inner">

                <h3>
                    <?= $total_pinjam ?>
                </h3>

                <p>Total Peminjaman</p>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="small-box bg-warning stat-card">

            <div class="inner">

                <h3>
                    <?= $sedang_dipinjam ?>
                </h3>

                <p>Sedang Dipinjam</p>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="small-box bg-success stat-card">

            <div class="inner">

                <h3>
                    <?= $dikembalikan ?>
                </h3>

                <p>Dikembalikan</p>

            </div>

        </div>

    </div>
    <div class="col-md-3">

    <div class="small-box bg-danger stat-card">

        <div class="inner">

            <h3>

                Rp <?= number_format($totalDenda ?? 0) ?>

            </h3>

            <p>Total Denda</p>

        </div>

        <div class="icon">

            <i class="fas fa-money-bill-wave"></i>

        </div>

    </div>

</div>

</div>

<div class="card mt-4">

    <div class="card-header bg-primary">

        <h4 class="mb-0">
            📚 Buku Sedang Dipinjam
        </h4>

    </div>

    <div class="card-body">

        <?php if(!empty($pinjamanAktif)): ?>

            <?php foreach($pinjamanAktif as $pinjam): ?>

                <?php

                $totalHari =
                (
                    strtotime($pinjam['tanggal_kembali'])
                    -
                    strtotime($pinjam['tanggal_pinjam'])
                ) / 86400;

                $sisaHari =
                (
                    strtotime($pinjam['tanggal_kembali'])
                    -
                    time()
                ) / 86400;

                $persen =
                max(
                    0,
                    min(
                        100,
                        ($sisaHari / $totalHari) * 100
                    )
                );

                ?>

                <div class="card shadow-sm mb-3">

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-2 text-center">

                                <?php if(!empty($pinjam['cover'])): ?>

                                    <img
                                        src="<?= base_url('uploads/cover/'.$pinjam['cover']) ?>"
                                        class="img-fluid rounded shadow"
                                        style="max-height:150px;">

                                <?php else: ?>

                                    <img
                                        src="https://via.placeholder.com/120x160?text=No+Cover"
                                        class="img-fluid rounded shadow">

                                <?php endif; ?>

                            </div>

                            <div class="col-md-10">

                                <h4 class="text-primary">

                                    <?= $pinjam['judul'] ?>

                                </h4>

                                <p class="mb-1">

                                    <strong>Tanggal Pinjam :</strong>

                                    <?= $pinjam['tanggal_pinjam'] ?>

                                </p>

                                <p>

                                    <strong>Jatuh Tempo :</strong>

                                    <?= $pinjam['tanggal_kembali'] ?>

                                </p>

                                <div class="progress mb-3">

                                    <div
                                        class="progress-bar

                                        <?php

                                        if($sisaHari > 3){

                                            echo 'bg-success';

                                        }elseif($sisaHari > 1){

                                            echo 'bg-warning';

                                        }else{

                                            echo 'bg-danger';

                                        }

                                        ?>
                                        "

                                        style="width: <?= $persen ?>%">

                                        <?= round($persen) ?>%

                                    </div>

                                </div>

                                <?php if($sisaHari > 3): ?>

                                    <span class="badge badge-success p-2">

                                        ✅ Sisa
                                        <?= floor($sisaHari) ?>
                                        Hari

                                    </span>

                                <?php elseif($sisaHari > 0): ?>

                                    <span class="badge badge-warning p-2">

                                        ⚠ Segera Kembalikan

                                    </span>

                                <?php elseif($sisaHari == 0): ?>

                                    <span class="badge badge-danger p-2">

                                        🚨 Hari Ini Jatuh Tempo

                                    </span>

                                <?php else: ?>

                                    <span class="badge badge-danger p-2">

                                        ❌ Terlambat
                                        <?= abs(floor($sisaHari)) ?>
                                        Hari

                                    </span>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="alert alert-info">

                Belum ada buku yang sedang dipinjam.

            </div>

        <?php endif; ?>

    </div>

</div>

<?= $this->endSection() ?>