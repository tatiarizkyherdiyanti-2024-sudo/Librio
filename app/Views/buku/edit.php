<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Edit Buku</h3>
    </div>

    <form action="<?= base_url('buku/update/' . $buku['id_buku']) ?>"
          method="post"
          enctype="multipart/form-data">

        <div class="card-body">

            <!-- Kategori -->
            <div class="form-group">
                <label>Kategori</label>

                <select name="id_kategori"
                        class="form-control"
                        required>

                    <?php foreach ($kategori as $k) : ?>

                        <option value="<?= $k['id_kategori'] ?>"
                            <?= $buku['id_kategori'] == $k['id_kategori']
                                ? 'selected' : '' ?>>

                            <?= $k['nama_kategori'] ?>

                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Nomor Panggil -->
            <div class="form-group">
                <label>Nomor Panggil</label>
                <input type="text"
                       name="nomor_panggil"
                       class="form-control"
                       value="<?= $buku['nomor_panggil'] ?? '' ?>">
            </div>

            <!-- Nomor Klasifikasi -->
            <div class="form-group">
                <label>Nomor Klasifikasi</label>
                <input type="text"
                       name="nomor_klasifikasi"
                       class="form-control"
                       value="<?= $buku['nomor_klasifikasi'] ?? '' ?>">
            </div>

            <!-- Lokasi -->
            <div class="form-group">
                <label>Lokasi Buku</label>
                <input type="text"
                       name="lokasi_buku"
                       class="form-control"
                       value="<?= $buku['lokasi_buku'] ?? '' ?>">
            </div>

            <!-- Judul -->
            <div class="form-group">
                <label>Judul</label>
                <input type="text"
                       name="judul"
                       class="form-control"
                       value="<?= $buku['judul'] ?>">
            </div>

            <!-- Penulis -->
            <div class="form-group">
                <label>Penulis</label>
                <input type="text"
                       name="penulis"
                       class="form-control"
                       value="<?= $buku['penulis'] ?>">
            </div>

            <!-- Penerbit -->
            <div class="form-group">
                <label>Penerbit</label>
                <input type="text"
                       name="penerbit"
                       class="form-control"
                       value="<?= $buku['penerbit'] ?>">
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number"
                       name="tahun_terbit"
                       class="form-control"
                       value="<?= $buku['tahun_terbit'] ?>">
            </div>

            <!-- Halaman Romawi -->
            <div class="form-group">
                <label>Halaman Romawi</label>
                <input type="text"
                       name="hal_romawi"
                       class="form-control"
                       value="<?= $buku['hal_romawi'] ?? '' ?>">
            </div>

            <!-- Halaman Arab -->
            <div class="form-group">
                <label>Halaman Arab</label>
                <input type="number"
                       name="hal_arab"
                       class="form-control"
                       value="<?= $buku['hal_arab'] ?? '' ?>">
            </div>

            <!-- Dimensi -->
            <div class="form-group">
                <label>Dimensi Buku</label>
                <input type="text"
                       name="dimensi"
                       class="form-control"
                       value="<?= $buku['dimensi'] ?? '' ?>">
            </div>

            <!-- ISBN -->
            <div class="form-group">
                <label>ISBN</label>
                <input type="text"
                       name="isbn"
                       class="form-control"
                       value="<?= $buku['isbn'] ?>">
            </div>

            <!-- Stok -->
            <div class="form-group">
                <label>Stok</label>
                <input type="number"
                       name="stok"
                       class="form-control"
                       value="<?= $buku['stok'] ?>">
            </div>

            <!-- Sinopsis -->
            <div class="form-group">
                <label>Sinopsis</label>

                <textarea name="sinopsis"
                          class="form-control"
                          rows="4"><?= $buku['sinopsis'] ?? '' ?></textarea>
            </div>

            <!-- Cover Lama -->
            <div class="form-group">
                <label>Cover Saat Ini</label>
                <br>

                <?php if (!empty($buku['cover'])) : ?>
                    <img src="<?= base_url('uploads/cover/' . $buku['cover']) ?>"
                         width="120"
                         class="img-thumbnail">
                <?php endif; ?>
            </div>

            <!-- Upload Cover Baru -->
            <div class="form-group">
                <label>Ganti Cover</label>
                <input type="file"
                       name="cover"
                       class="form-control"
                       accept="image/*">
            </div>

        </div>

        <div class="card-footer">

            <button type="submit"
                    class="btn btn-warning">
                Update
            </button>

            <a href="<?= base_url('buku') ?>"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

<?= $this->endSection() ?>