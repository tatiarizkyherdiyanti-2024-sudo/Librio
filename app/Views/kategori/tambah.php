<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Tambah Kategori</h3>
        </div>

        <form action="<?= base_url('kategori/simpan') ?>" method="post">

            <div class="card-body">

                <div class="form-group">
                    <label>Nama Kategori</label>

                    <input
                        type="text"
                        name="nama_kategori"
                        class="form-control"
                        required>

                </div>

            </div>

            <div class="card-footer">

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="<?= base_url('kategori') ?>"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>