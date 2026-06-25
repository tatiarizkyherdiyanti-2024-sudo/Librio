<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id_buku';

    protected $allowedFields = [
    'kode_buku',
    'id_kategori',
    'nomor_panggil',
    'nomor_klasifikasi',
    'lokasi_buku',
    'judul',
    'penulis',
    'penerbit',
    'tahun_terbit',
    'hal_romawi',
    'hal_arab',
    'dimensi',
    'sinopsis',
    'file_buku',
    'isbn',
    'stok',
    'cover'
];
}