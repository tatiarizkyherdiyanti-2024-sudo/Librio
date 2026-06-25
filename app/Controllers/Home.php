<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $data['total_buku']
            = $db->table('buku')->countAll();

        $data['total_anggota']
            = $db->table('anggota')->countAll();

        $data['total_peminjaman']
            = $db->table('peminjaman')->countAll();

        $data['buku_terbaru']
            = $db->table('buku')
            ->orderBy('id_buku', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

       
         return view('home', $data);

  $pengumumanModel =
    new \App\Models\PengumumanModel();

$data['pengumuman'] =
    $pengumumanModel
    ->where('status','Aktif')
    ->orderBy('tanggal','DESC')
    ->findAll();
}
}