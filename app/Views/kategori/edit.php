<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Edit Kategori</h3>
        </div>

        <form action="<?= base_url('kategori/update/' . $kategori['id_kategori']) ?>" method="post">

            <div class="card-body">

                <div class="form-group">
                    <label>Nama Kategori</label>

                    <input
                        type="text"
                        name="nama_kategori"
                        class="form-control"
                        value="<?= $kategori['nama_kategori'] ?>"
                        required>
                </div>

            </div>

            <div class="card-footer">

                <button type="submit" class="btn btn-warning">
                    Update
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