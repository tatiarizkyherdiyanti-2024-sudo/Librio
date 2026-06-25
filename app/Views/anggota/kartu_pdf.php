<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<style>

body{
    font-family: Arial;
}

.kartu{
    border:2px solid #0d6efd;
    padding:20px;
}

</style>

</head>

<body>

<div class="kartu">

<h2>
📚 LIBRIO DIGITAL LIBRARY
</h2>

<hr>

<h3>
<?= $anggota['nama'] ?>
</h3>

<p>
Nomor Anggota :
<?= $anggota['nomor_anggota'] ?>
</p>

<p>
Jenis Anggota :
<?= $anggota['jenis_anggota'] ?>
</p>

<p>
Status :
<?= $anggota['status'] ?>
</p>

</div>

<div style="page-break-after:always;"></div>

<div class="kartu">

<h3>
PERATURAN ANGGOTA
</h3>

<hr>

<p>1. Kartu wajib dibawa saat berkunjung.</p>

<p>2. Maksimal peminjaman 3 buku.</p>

<p>3. Lama peminjaman 7 hari.</p>

<p>4. Denda Rp1.000 per hari.</p>

<p>5. Kartu tidak boleh dipinjamkan.</p>

</div>

</body>
</html>