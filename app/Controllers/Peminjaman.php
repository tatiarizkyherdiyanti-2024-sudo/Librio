<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\BukuModel;
use App\Models\AnggotaModel;

class Peminjaman extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $data['peminjaman'] = $db->table('peminjaman')
            ->select('
                peminjaman.*,
                buku.judul,
                anggota.nama
            ')
            ->join('buku', 'buku.id_buku = peminjaman.id_buku')
            ->join('anggota', 'anggota.id_anggota = peminjaman.id_anggota')
            ->get()
            ->getResultArray();

        return view('peminjaman/index', $data);
    }

    public function tambah()
    {
        $bukuModel = new BukuModel();
        $anggotaModel = new AnggotaModel();

        $data['buku'] = $bukuModel->findAll();
        $data['anggota'] = $anggotaModel->findAll();

        return view('peminjaman/tambah', $data);
    }

    public function simpan()
{
$peminjamanModel = new PeminjamanModel();
$bukuModel       = new BukuModel();
$anggotaModel    = new AnggotaModel();

// cari anggota berdasarkan nomor anggota
$anggota = $anggotaModel
    ->where(
        'nomor_anggota',
        $this->request->getPost('nomor_anggota')
    )
    ->first();

if (!$anggota) {

    return redirect()
        ->back()
        ->with(
            'error',
            'Nomor anggota tidak ditemukan'
        );
}

// cari buku berdasarkan kode buku
$buku = $bukuModel
    ->where(
        'kode_buku',
        $this->request->getPost('kode_buku')
    )
    ->first();

if (!$buku) {

    return redirect()
        ->back()
        ->with(
            'error',
            'Kode buku tidak ditemukan'
        );
}

// cek stok
if ($buku['stok'] <= 0) {

    return redirect()
        ->back()
        ->with(
            'error',
            'Stok buku habis'
        );
}

// simpan peminjaman
$peminjamanModel->save([

    'id_anggota'      => $anggota['id_anggota'],

    'id_buku'         => $buku['id_buku'],

    'tanggal_pinjam'  => $this->request->getPost('tanggal_pinjam'),

    'tanggal_kembali' => $this->request->getPost('tanggal_kembali'),

    'status'          => 'Dipinjam',

    'catatan'         => $this->request->getPost('catatan')

]);

// kurangi stok buku
$bukuModel->update(
    $buku['id_buku'],
    [
        'stok' => $buku['stok'] - 1
    ]
);

return redirect()
    ->to('/peminjaman')
    ->with(
        'success',
        'Peminjaman berhasil'
    );

}


    // METHOD BARU
    public function kembalikan($id)
    {
        $peminjamanModel = new PeminjamanModel();
        $bukuModel = new BukuModel();

        // cari data peminjaman
        $pinjam = $peminjamanModel->find($id);

        // update status peminjaman
        $peminjamanModel->update($id, [
            'status' => 'Dikembalikan'
        ]);

        // ambil data buku
        $buku = $bukuModel->find($pinjam['id_buku']);

        // kembalikan stok
        $bukuModel->update($pinjam['id_buku'], [
            'stok' => $buku['stok'] + 1
        ]);
        return redirect()->to('/peminjaman')
            ->with('success', 'Buku berhasil dikembalikan');
    }
}