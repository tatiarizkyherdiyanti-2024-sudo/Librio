<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            Tambah Anggota
        </h3>
    </div>

    <form action="<?= base_url('anggota/simpan') ?>"
          method="post"
          enctype="multipart/form-data">

        <div class="card-body">

            <!-- Nomor anggota -->
            <div class="form-group">
                <label>Nomor Anggota</label>
                <input type="text"
                       name="nomor_anggota"
                       class="form-control"
                       required>
            </div>

            <!-- Nama -->
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       required>
            </div>

            <!-- Jenis Kelamin -->
            <div class="form-group">
                <label>Jenis Kelamin</label>

                <select name="jenis_kelamin"
                        class="form-control"
                        required>

                    <option value="">
                        -- Pilih --
                    </option>

                    <option value="Laki-laki">
                        Laki-laki
                    </option>

                    <option value="Perempuan">
                        Perempuan
                    </option>

                </select>
            </div>

            <!-- Tempat lahir -->
            <div class="form-group">
                <label>Tempat Lahir</label>

                <input type="text"
                       name="tempat_lahir"
                       class="form-control">
            </div>

            <!-- Tanggal lahir -->
            <div class="form-group">
                <label>Tanggal Lahir</label>

                <input type="date"
                       name="tanggal_lahir"
                       class="form-control">
            </div>

            <!-- Alamat -->
            <div class="form-group">
                <label>Alamat</label>

                <textarea name="alamat"
                          class="form-control"
                          rows="3"></textarea>
            </div>

            <!-- No HP -->
            <div class="form-group">
                <label>No HP</label>

                <input type="text"
                       name="no_hp"
                       class="form-control">
            </div>

            <!-- Email -->
            <div class="form-group">
                <label>Email</label>

                <input type="email"
                       name="email"
                       class="form-control">
            </div>

            <!-- Jenis anggota -->
            <div class="form-group">
                <label>Jenis Anggota</label>

                <select name="jenis_anggota"
                        class="form-control">

                    <option value="Mahasiswa">
                        Mahasiswa
                    </option>

                    <option value="Dosen">
                        Dosen
                    </option>

                    <option value="Siswa">
                        Siswa
                    </option>

                    <option value="Umum">
                        Umum
                    </option>

                </select>
            </div>

            <!-- Status -->
            <div class="form-group">
                <label>Status</label>

                <select name="status"
                        class="form-control">

                    <option value="Aktif">
                        Aktif
                    </option>

                    <option value="Nonaktif">
                        Nonaktif
                    </option>

                </select>
            </div>

            <!-- Tanggal daftar -->
            <div class="form-group">
                <label>Tanggal Daftar</label>

                <input type="date"
                       name="tanggal_daftar"
                       class="form-control"
                       value="<?= date('Y-m-d') ?>">
            </div>

            <!-- Foto -->
            <div class="form-group">
                <label>Foto Anggota</label>

                <input type="file"
                       name="foto"
                       class="form-control"
                       accept="image/*">
            </div>

        </div>

        <div class="card-footer">

            <button type="submit"
                    class="btn btn-primary">
                Simpan
            </button>

            <a href="<?= base_url('anggota') ?>"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

<?= $this->endSection() ?>