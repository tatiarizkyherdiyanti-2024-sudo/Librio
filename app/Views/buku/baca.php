<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

    <div class="card-header bg-primary">

        <h3>

            📖 <?= $buku['judul'] ?>

        </h3>

    </div>

    <div class="card-body p-0">

        <?php if(!empty($buku['file_buku'])): ?>

            <iframe

                src="<?= base_url('uploads/buku/'.$buku['file_buku']) ?>"

                width="100%"

                height="800"

                style="border:none;">

            </iframe>

        <?php else: ?>

            <div class="alert alert-danger">

                File PDF belum tersedia.

            </div>

        <?php endif; ?>

    </div>

</div>

<?= $this->endSection() ?>