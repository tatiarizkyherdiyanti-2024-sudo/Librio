<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Tambah Buku</h3>
    </div>

    <form action="<?= base_url('buku/simpan') ?>" method="post" enctype="multipart/form-data">

        <div class="card-body">

            <!-- Kategori -->
            <div class="form-group">
                <label>Kategori</label>
                <select name="id_kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>

                    <?php foreach ($kategori as $k) : ?>
                        <option value="<?= $k['id_kategori'] ?>">
                            <?= $k['nama_kategori'] ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Nomor Panggil -->
            <div class="form-group">
                <label>Nomor Panggil</label>
                <input type="text" name="nomor_panggil"
                    class="form-control"
                    placeholder="Contoh: 005.133 KAD p">
            </div>
<!-- Lokasi Buku -->
<div class="form-group">
    <label>Lokasi Buku</label>

    <select name="lokasi_buku" class="form-control">

        <option value="">-- Pilih Lokasi --</option>

        <option value="Gedung Lama - Ruang Baca">
            Gedung Lama - Ruang Baca
        </option>

        <option value="Gedung Baru - Ruang Baca">
            Gedung Baru - Ruang Baca
        </option>

        <option value="Gedung Lama - Rak Referensi">
            Gedung Lama - Rak Referensi
        </option>

        <option value="Gedung Baru - Rak Koleksi Umum">
            Gedung Baru - Rak Koleksi Umum
        </option>

        <option value="Ruang Skripsi">
            Ruang Skripsi
        </option>

    </select>
</div>
            <!-- Nomor Klasifikasi -->
            <div class="form-group">
                <label>Nomor Klasifikasi</label>
                <input type="text" name="nomor_klasifikasi"
                    class="form-control"
                    placeholder="Contoh: 005.133">
            </div>

            <!-- Judul -->
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul"
                    class="form-control" required>
            </div>

            <!-- Penulis -->
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis"
                    class="form-control" required>
            </div>

            <!-- Penerbit -->
            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit"
                    class="form-control" required>
            </div>

            <!-- Tahun Terbit -->
            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit"
                    class="form-control" required>
            </div>

            <!-- Halaman Romawi -->
            <div class="form-group">
                <label>Jumlah Halaman Romawi</label>
                <input type="text" name="hal_romawi"
                    class="form-control"
                    placeholder="Contoh: xii">
            </div>

            <!-- Halaman Arab -->
            <div class="form-group">
                <label>Jumlah Halaman Arab</label>
                <input type="number" name="hal_arab"
                    class="form-control"
                    placeholder="Contoh: 320">
            </div>

            <!-- Dimensi -->
            <div class="form-group">
                <label>Dimensi Buku</label>
                <input type="text" name="dimensi"
                    class="form-control"
                    placeholder="Contoh: 23 x 15 cm">
            </div>

            <!-- ISBN -->
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn"
                    class="form-control">
            </div>

            <!-- Stok -->
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok"
                    class="form-control" required>
            </div>

            <!-- Sinopsis -->
            <div class="form-group">
                <label>Sinopsis</label>
                <textarea name="sinopsis"
                    class="form-control"
                    rows="4"></textarea>
            </div>

            <!-- Cover -->
            <div class="form-group">
                <label>Upload Cover Buku</label>
                <input type="file"
                    name="cover"
                    class="form-control"
                    accept="image/*">
            </div>

            <!-- File PDF -->
            <div class="form-group">
                <label>Upload File Buku (PDF)</label>
                <input type="file"
                    name="file_buku"
                    class="form-control"
                    accept=".pdf">
            </div>

        </div>

        <div class="card-footer">

            <button type="submit"
                class="btn btn-primary"
                onclick="return confirm('Yakin ingin menyimpan data buku?')">
                Simpan
            </button>

            <a href="<?= base_url('buku') ?>"
                class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

<?= $this->endSection() ?>