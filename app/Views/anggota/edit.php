<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            Edit Anggota
        </h3>
    </div>

    <form action="<?= base_url('anggota/update/'.$anggota['id_anggota']) ?>"
          method="post"
          enctype="multipart/form-data">

        <input type="hidden"
               name="foto_lama"
               value="<?= $anggota['foto'] ?>">

        <div class="card-body">

            <div class="form-group">
                <label>Nomor Anggota</label>
                <input type="text"
                       name="nomor_anggota"
                       class="form-control"
                       value="<?= $anggota['nomor_anggota'] ?>">
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       value="<?= $anggota['nama'] ?>">
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>

                <select name="jenis_kelamin"
                        class="form-control">

                    <option value="Laki-laki"
                    <?= $anggota['jenis_kelamin']=='Laki-laki' ? 'selected':'' ?>>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                    <?= $anggota['jenis_kelamin']=='Perempuan' ? 'selected':'' ?>>
                        Perempuan
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text"
                       name="tempat_lahir"
                       class="form-control"
                       value="<?= $anggota['tempat_lahir'] ?>">
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date"
                       name="tanggal_lahir"
                       class="form-control"
                       value="<?= $anggota['tanggal_lahir'] ?>">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat"
                          class="form-control"><?= $anggota['alamat'] ?></textarea>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text"
                       name="no_hp"
                       class="form-control"
                       value="<?= $anggota['no_hp'] ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="<?= $anggota['email'] ?>">
            </div>

            <div class="form-group">
                <label>Jenis Anggota</label>

                <select name="jenis_anggota"
                        class="form-control">

                    <option value="Mahasiswa"
                    <?= $anggota['jenis_anggota']=='Mahasiswa' ? 'selected':'' ?>>
                        Mahasiswa
                    </option>

                    <option value="Dosen"
                    <?= $anggota['jenis_anggota']=='Dosen' ? 'selected':'' ?>>
                        Dosen
                    </option>

                    <option value="Siswa"
                    <?= $anggota['jenis_anggota']=='Siswa' ? 'selected':'' ?>>
                        Siswa
                    </option>

                    <option value="Umum"
                    <?= $anggota['jenis_anggota']=='Umum' ? 'selected':'' ?>>
                        Umum
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="status"
                        class="form-control">

                    <option value="Aktif"
                    <?= $anggota['status']=='Aktif' ? 'selected':'' ?>>
                        Aktif
                    </option>

                    <option value="Nonaktif"
                    <?= $anggota['status']=='Nonaktif' ? 'selected':'' ?>>
                        Nonaktif
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Daftar</label>
                <input type="date"
                       name="tanggal_daftar"
                       class="form-control"
                       value="<?= $anggota['tanggal_daftar'] ?>">
            </div>

            <!-- preview foto -->
            <?php if($anggota['foto']) : ?>
                <img src="<?= base_url('uploads/foto_anggota/'.$anggota['foto']) ?>"
                     width="100"
                     class="img-thumbnail mb-3">
            <?php endif; ?>

            <div class="form-group">
                <label>Ganti Foto</label>
                <input type="file"
                       name="foto"
                       class="form-control">
            </div>

        </div>

        <div class="card-footer">

            <button type="submit"
                    class="btn btn-primary">
                Update
            </button>

            <a href="<?= base_url('anggota') ?>"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

<?= $this->endSection() ?>