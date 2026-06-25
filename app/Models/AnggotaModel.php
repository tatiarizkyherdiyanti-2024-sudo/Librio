<?php

namespace App\Models;

use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table = 'anggota';

    protected $primaryKey = 'id_anggota';

    protected $allowedFields = [

        'id_user',
        'nomor_anggota',
        'kode_anggota',
        'nama',
        'email',
        'jenis_anggota',
        'foto',
        'status',
        'tanggal_daftar'

    ];
}