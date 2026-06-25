<?php

namespace App\Controllers;

use App\Models\AnggotaModel;

class Member extends BaseController
{
   public function index()
{
    $db = \Config\Database::connect();

    $anggotaModel = new AnggotaModel();

    $anggota = $anggotaModel
        ->where('id_user', session('id_user'))
        ->first();

    // Statistik
    $total_pinjam = $db
        ->table('peminjaman')
        ->where('id_anggota', $anggota['id_anggota'])
        ->countAllResults();

    $sedang_dipinjam = $db
        ->table('peminjaman')
        ->where('id_anggota', $anggota['id_anggota'])
        ->where('status', 'Dipinjam')
        ->countAllResults();

    $dikembalikan = $db
        ->table('peminjaman')
        ->where('id_anggota', $anggota['id_anggota'])
        ->where('status', 'Dikembalikan')
        ->countAllResults();

    // Buku yang masih dipinjam
   $pinjamanAktif = $db
    ->table('peminjaman')
    ->select('
        peminjaman.*,
        buku.judul,
        buku.cover
    ')
    ->join(
        'buku',
        'buku.id_buku = peminjaman.id_buku'
    )
    ->where(
        'peminjaman.id_anggota',
        $anggota['id_anggota']
    )
    ->where(
        'peminjaman.status',
        'Dipinjam'
    )
    ->get()
    ->getResultArray();
$notifikasi = [];

$totalDenda = 0;

foreach($pinjamanAktif as $pinjam){

    $hari =
        floor(
            (
                strtotime(
                    $pinjam['tanggal_kembali']
                )
                -
                time()
            ) / 86400
        );

    if($hari <= 2 && $hari >= 0){

        $notifikasi[] =

        "⚠ Buku <b>" .
        $pinjam['judul'] .
        "</b> akan jatuh tempo dalam "
        . $hari .
        " hari";

    }

    if($hari < 0){

        $terlambat = abs($hari);

        $denda =
            $terlambat * 1000;

        $totalDenda += $denda;

        $notifikasi[] =

        "❌ Buku <b>" .
        $pinjam['judul'] .
        "</b> terlambat "
        . $terlambat .
        " hari. Denda Rp "
        . number_format($denda);

    }

}
   $data = [

    'anggota' => $anggota,

    'total_pinjam' => $total_pinjam,

    'sedang_dipinjam' => $sedang_dipinjam,

    'dikembalikan' => $dikembalikan,

    'pinjamanAktif' => $pinjamanAktif,

    'notifikasi' => $notifikasi,

    'totalDenda' => $totalDenda

];

    return view(
        'member/dashboard',
        $data
    );
}

    public function riwayat()
{
    $db = \Config\Database::connect();

    $anggotaModel = new \App\Models\AnggotaModel();

    $anggota = $anggotaModel
        ->where('id_user', session('id_user'))
        ->first();

    $data['riwayat'] = $db
        ->table('peminjaman')
        ->select('
            peminjaman.*,
            buku.judul,
            buku.cover
        ')
        ->join(
            'buku',
            'buku.id_buku = peminjaman.id_buku'
        )
        ->where(
            'peminjaman.id_anggota',
            $anggota['id_anggota']
        )
        ->orderBy(
            'id_peminjaman',
            'DESC'
        )
        ->get()
        ->getResultArray();

    return view(
        'member/riwayat',
        $data
    );
}
public function kartu()
{
    $anggotaModel = new \App\Models\AnggotaModel();

    $anggota = $anggotaModel
        ->where('id_user', session('id_user'))
        ->first();

    return view(
        'member/kartu',
        [
            'anggota' => $anggota
        ]
    );
}
public function profil()
{
    $anggotaModel =
        new \App\Models\AnggotaModel();

    $anggota =
        $anggotaModel
        ->where(
            'id_user',
            session('id_user')
        )
        ->first();

    return view(
        'member/profil',
        [
            'anggota' => $anggota
        ]
    );
}
public function updateProfil()
{
    $anggotaModel =
        new \App\Models\AnggotaModel();

    $anggota =
        $anggotaModel
        ->where(
            'id_user',
            session('id_user')
        )
        ->first();

    $data = [

        'alamat' =>
        $this->request->getPost('alamat'),

        'no_hp' =>
        $this->request->getPost('no_hp')

    ];

    $foto =
        $this->request->getFile('foto');

    if(
        $foto &&
        $foto->isValid()
    ){

        $namaFoto =
            $foto->getRandomName();

        $foto->move(
            'uploads/anggota',
            $namaFoto
        );

        $data['foto'] =
            $namaFoto;
    }

    $anggotaModel->update(
        $anggota['id_anggota'],
        $data
    );

    return redirect()
        ->to('/member/profil')
        ->with(
            'success',
            'Profil berhasil diperbarui'
        );
}
public function bukuSaya()
{
    $db = \Config\Database::connect();

    $anggotaModel =
        new \App\Models\AnggotaModel();

    $anggota =
        $anggotaModel
        ->where(
            'id_user',
            session('id_user')
        )
        ->first();

    $buku =
        $db->table('peminjaman')
        ->select('
            peminjaman.*,
            buku.judul,
            buku.cover
        ')
        ->join(
            'buku',
            'buku.id_buku = peminjaman.id_buku'
        )
        ->where(
            'peminjaman.id_anggota',
            $anggota['id_anggota']
        )
        ->where(
            'peminjaman.status',
            'Dipinjam'
        )
        ->get()
        ->getResultArray();

    return view(
        'member/buku_saya',
        [
            'buku' => $buku
        ]
    );
}
public function kembalikan($id)
{
    $peminjamanModel =
        new \App\Models\PeminjamanModel();

    $bukuModel =
        new \App\Models\BukuModel();

    $pinjam =
        $peminjamanModel
        ->find($id);

    $peminjamanModel->update(
        $id,
        [
            'status' => 'Dikembalikan'
        ]
    );

    $buku =
        $bukuModel
        ->find(
            $pinjam['id_buku']
        );

    $bukuModel->update(
        $pinjam['id_buku'],
        [
            'stok' =>
            $buku['stok'] + 1
        ]
    );

    return redirect()
        ->to('/member/buku-saya')
        ->with(
            'success',
            'Buku berhasil dikembalikan'
        );
}
public function pinjamBuku($id_buku)
{
    $anggotaModel = new \App\Models\AnggotaModel();
    $bukuModel = new \App\Models\BukuModel();
    $peminjamanModel = new \App\Models\PeminjamanModel();

    $anggota = $anggotaModel
        ->where(
            'id_user',
            session('id_user')
        )
        ->first();

    $buku = $bukuModel->find($id_buku);

    if($buku['stok'] <= 0){

        return redirect()
            ->back()
            ->with(
                'error',
                'Stok buku habis'
            );
    }

    $peminjamanModel->save([

        'id_anggota' =>
        $anggota['id_anggota'],

        'id_buku' =>
        $id_buku,

        'tanggal_pinjam' =>
        date('Y-m-d'),

        'tanggal_kembali' =>
        date(
            'Y-m-d',
            strtotime('+7 day')
        ),

        'status' =>
        'Dipinjam'
    ]);

    $bukuModel->update(
        $id_buku,
        [
            'stok' =>
            $buku['stok'] - 1
        ]
    );

    return redirect()
        ->back()
        ->with(
            'success',
            'Buku berhasil dipinjam'
        );
}
}