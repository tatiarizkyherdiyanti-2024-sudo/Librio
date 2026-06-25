<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="card">

```
<div class="card-header">
    <h3>Pinjam Buku</h3>
</div>

<form action="<?= base_url('peminjaman/simpan') ?>" method="post">

    <div class="card-body">

        <!-- Scan Anggota -->
        <div class="form-group">

            <label>Nomor Anggota / Scan QR Anggota</label>

            <input
                type="text"
                name="nomor_anggota"
                class="form-control"
                placeholder="Contoh : AGT007"
                autofocus
                required>

            <small class="text-muted">
                Bisa diketik atau hasil scan QR anggota
            </small>

        </div>

        <div
            id="infoAnggota"
            class="alert alert-info mt-2"
            style="display:none;">
        </div>

        <hr>

        <!-- Scan Buku -->
        <div class="form-group">

            <label>Kode Buku / Scan QR Buku</label>

            <input
                type="text"
                name="kode_buku"
                class="form-control"
                placeholder="Contoh : BK0001"
                required>

            <small class="text-muted">
                Bisa diketik atau hasil scan QR buku
            </small>

        </div>

        <div
            id="infoBuku"
            class="alert alert-success mt-2"
            style="display:none;">
        </div>

        <hr>

        <!-- Tanggal Pinjam -->
        <div class="form-group">

            <label>Tanggal Pinjam</label>

            <input
                type="date"
                name="tanggal_pinjam"
                class="form-control"
                value="<?= date('Y-m-d') ?>">

        </div>

        <!-- Tanggal Kembali -->
        <div class="form-group">

            <label>Tanggal Kembali</label>

            <input
                type="date"
                name="tanggal_kembali"
                class="form-control"
                value="<?= date('Y-m-d', strtotime('+7 days')) ?>">

        </div>

        <!-- Catatan -->
        <div class="form-group">

            <label>Catatan</label>

            <textarea
                name="catatan"
                class="form-control"
                rows="3"></textarea>

        </div>

    </div>

    <div class="card-footer">

        <button
            type="submit"
            class="btn btn-primary">

            <i class="fas fa-save"></i>
            Simpan Peminjaman

        </button>

        <a
            href="<?= base_url('peminjaman') ?>"
            class="btn btn-secondary">

            Kembali

        </a>

    </div>

</form>
```

</div>

<script>

// ======================
// CARI ANGGOTA
// ======================

$('input[name="nomor_anggota"]').on(
'keyup',
function(){

    let nomor = $(this).val();

    if(nomor.length < 3)
        return;

    $.get(
        "<?= base_url('anggota/cari') ?>",
        {
            nomor_anggota : nomor
        },
        function(data){

            if(data){

                $('#infoAnggota')
                .show()
                .html(

                    '<b>Nama :</b> '
                    + data.nama +

                    '<br><b>Status :</b> '
                    + data.status +

                    '<br><b>No Anggota :</b> '
                    + data.nomor_anggota

                );

            }

        }
    );

});

// ======================
// CARI BUKU
// ======================

$('input[name="kode_buku"]').on(
'keyup',
function(){

    let kode = $(this).val();

    if(kode.length < 3)
        return;

    $.get(
        "<?= base_url('buku/cari') ?>",
        {
            kode_buku : kode
        },
        function(data){

            if(data){

                $('#infoBuku')
.show()
.html(

    '<div class="row">' +

    '<div class="col-md-3">' +

    '<img src="<?= base_url('uploads/cover') ?>/' +
    data.cover +
    '" class="img-fluid img-thumbnail">' +

    '</div>' +

    '<div class="col-md-9">' +

    '<h5>' +
    data.judul +
    '</h5>' +

    '<p>' +

    '<b>Penulis :</b> ' +
    data.penulis +

    '<br>' +

    '<b>ISBN :</b> ' +
    data.isbn +

    '<br>' +

    '<b>Stok :</b> ' +
    data.stok +

    '</p>' +

    '</div>' +

    '</div>'

);
            }

        }
    );

});

</script>

<?= $this->endSection() ?>
