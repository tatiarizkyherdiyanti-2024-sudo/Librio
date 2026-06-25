<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<style>

.kartu{
    max-width:850px;
    margin:auto;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,.15);
}

.kartu-header{
    background:linear-gradient(135deg,#0d6efd,#003c8f);
    color:white;
    padding:25px;
}

.kartu-body{
    background:white;
    padding:30px;
}

.foto{
    width:170px;
    height:170px;
    object-fit:cover;
    border-radius:50%;
    border:5px solid white;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.info td{
    padding:8px;
}

.qr{
    background:white;
    padding:10px;
    border-radius:10px;
    display:inline-block;
}

</style>

<div class="kartu">

    <div class="kartu-header">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h2 class="mb-1">
                    📚 LIBRIO DIGITAL LIBRARY
                </h2>

                <p class="mb-0">
                    Kartu Anggota Perpustakaan Digital
                </p>

            </div>

            <div class="col-md-4 text-right">

                <i class="fas fa-id-card fa-4x"></i>

            </div>

        </div>

    </div>

    <div class="kartu-body">

        <div class="row">

            <div class="col-md-4 text-center">

                <?php if(!empty($anggota['foto'])): ?>

                    <img
                    src="<?= base_url('uploads/anggota/'.$anggota['foto']) ?>"
                    class="foto">

                <?php else: ?>

                    <i class="fas fa-user-circle fa-8x text-secondary"></i>

                <?php endif; ?>

            </div>

            <div class="col-md-5">

                <table class="table table-borderless info">

                    <tr>
                        <th>Nama</th>
                        <td><?= $anggota['nama'] ?></td>
                    </tr>

                    <tr>
                        <th>No Anggota</th>
                        <td><?= $anggota['nomor_anggota'] ?></td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td><?= $anggota['email'] ?></td>
                    </tr>

                    <tr>
                        <th>Jenis</th>
                        <td><?= $anggota['jenis_anggota'] ?></td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>

                            <span class="badge badge-success">

                                <?= $anggota['status'] ?>

                            </span>

                        </td>

                    </tr>

                    <tr>
                        <th>Tanggal Daftar</th>
                        <td><?= $anggota['tanggal_daftar'] ?></td>
                    </tr>

                </table>

            </div>

            <div class="col-md-3 text-center">

                <div class="qr">

                    <img
                    src="https://api.qrserver.com/v1/create-qr-code/?size=170x170&data=<?= $anggota['nomor_anggota'] ?>">

                </div>

                <small class="text-muted d-block mt-2">

                    Scan QR Anggota

                </small>

            </div>

        </div>

        <hr>

        <div class="text-center">

           <a href="<?= base_url('anggota/kartuPdf/'.$anggota['id_anggota']) ?>"
   class="btn btn-danger btn-lg">

    <i class="fas fa-file-pdf"></i>
    Download PDF

</a>

        </div>

    </div>

</div>

<?= $this->endSection() ?>