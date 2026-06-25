<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // total buku
        $data['total_buku'] =
            $db->table('buku')->countAll();

        // total anggota
        $data['total_anggota'] =
            $db->table('anggota')->countAll();

        // sedang dipinjam
        $data['total_peminjaman'] =
            $db->table('peminjaman')
            ->where('status', 'Dipinjam')
            ->countAllResults();

        // sudah dikembalikan
        $data['total_pengembalian'] =
            $db->table('peminjaman')
            ->where('status', 'Dikembalikan')
            ->countAllResults();

        return view('dashboard', $data);
    }
}