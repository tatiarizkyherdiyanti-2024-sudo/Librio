<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\BukuModel;

class Pengembalian extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $data['pengembalian'] = $db->table('peminjaman')
            ->select('
                peminjaman.*,
                buku.judul,
                anggota.nama
            ')
            ->join(
                'buku',
                'buku.id_buku = peminjaman.id_buku'
            )
            ->join(
                'anggota',
                'anggota.id_anggota = peminjaman.id_anggota'
            )
            ->where(
                'peminjaman.status',
                'Dipinjam'
            )
            ->get()
            ->getResultArray();

        return view(
            'pengembalian/index',
            $data
        );
    }

    public function kembalikan($id)
    {
        $peminjamanModel =
            new PeminjamanModel();

        $bukuModel =
            new BukuModel();

        $pinjam =
            $peminjamanModel->find($id);

        if (!$pinjam) {

            return redirect()->back()
                ->with(
                    'error',
                    'Data tidak ditemukan'
                );
        }

        $hariIni = date('Y-m-d');

        $deadline =
            $pinjam['tanggal_kembali'];

        $terlambat = 0;

        if ($hariIni > $deadline) {

            $tanggal1 =
                strtotime($deadline);

            $tanggal2 =
                strtotime($hariIni);

            $selisih =
                ($tanggal2 - $tanggal1)
                / (60 * 60 * 24);

            $terlambat =
                floor($selisih);
        }

        $denda =
            $terlambat * 1000;

        $peminjamanModel->update($id, [

            'status' =>
                'Dikembalikan',

            'denda' =>
                $denda
        ]);

        $buku = $bukuModel->find(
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
            ->to('/pengembalian')
            ->with(
                'success',
                'Buku berhasil dikembalikan.
                Denda: Rp ' .
                number_format(
                    $denda,
                    0,
                    ',',
                    '.'
                )
            );
    }
}