<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ======================
// AUTH
// ======================

$routes->get('/', 'Home::index');

$routes->get(
    'login',
    'Auth::login'
);

$routes->post(
    'login/proses',
    'Auth::prosesLogin'
);

$routes->get(
    'register',
    'Auth::register'
);

$routes->post(
    'register/proses',
    'Auth::prosesRegister'
);
$routes->post(
    'proses-register',
    'Auth::prosesRegister'
);

$routes->get(
    'logout',
    'Auth::logout'
);

// ======================
// KATALOG
// ======================

$routes->get(
    'katalog',
    'Katalog::index'
);

// ======================
// DASHBOARD ADMIN
// ======================

$routes->get(
    'dashboard',
    'Dashboard::index',
    ['filter' => 'admin']
);

// ======================
// KATEGORI
// ======================

$routes->get(
    'kategori',
    'Kategori::index'
);

$routes->get(
    'kategori/tambah',
    'Kategori::tambah'
);

$routes->post(
    'kategori/simpan',
    'Kategori::simpan'
);

$routes->get(
    'kategori/edit/(:num)',
    'Kategori::edit/$1'
);

$routes->post(
    'kategori/update/(:num)',
    'Kategori::update/$1'
);

$routes->get(
    'kategori/hapus/(:num)',
    'Kategori::hapus/$1'
);

// ======================
// BUKU
// ======================

$routes->get(
    'buku',
    'Buku::index'
);

$routes->get(
    'buku/tambah',
    'Buku::tambah'
);

$routes->post(
    'buku/simpan',
    'Buku::simpan'
);

$routes->get(
    'buku/edit/(:num)',
    'Buku::edit/$1'
);

$routes->post(
    'buku/update/(:num)',
    'Buku::update/$1'
);

$routes->get(
    'buku/hapus/(:num)',
    'Buku::hapus/$1'
);

// ======================
// ANGGOTA
// ======================

$routes->get(
    'anggota',
    'Anggota::index'
);

$routes->get(
    'anggota/tambah',
    'Anggota::tambah'
);

$routes->post(
    'anggota/simpan',
    'Anggota::simpan'
);

$routes->get(
    'anggota/edit/(:num)',
    'Anggota::edit/$1'
);

$routes->post(
    'anggota/update/(:num)',
    'Anggota::update/$1'
);

$routes->get(
    'anggota/hapus/(:num)',
    'Anggota::hapus/$1'
);

$routes->get(
    'anggota/kartu/(:num)',
    'Anggota::kartu/$1'
);

// ======================
// PEMINJAMAN
// ======================

$routes->get(
    'peminjaman',
    'Peminjaman::index'
);

$routes->get(
    'peminjaman/tambah',
    'Peminjaman::tambah'
);

$routes->post(
    'peminjaman/simpan',
    'Peminjaman::simpan'
);

$routes->get(
    'peminjaman/kembalikan/(:num)',
    'Peminjaman::kembalikan/$1'
);

// ======================
// PENGEMBALIAN
// ======================

$routes->get(
    'pengembalian',
    'Pengembalian::index'
);

$routes->get(
    'pengembalian/kembalikan/(:num)',
    'Pengembalian::kembalikan/$1'
);
$routes->get('user', 'User::index');

$routes->get(
    'user/edit/(:num)',
    'User::edit/$1'
);

$routes->post(
    'user/update/(:num)',
    'User::update/$1'
);

$routes->get(
    'user/hapus/(:num)',
    'User::hapus/$1'
);
$routes->get(
    'member/riwayat',
    'Member::riwayat'
);
$routes->get(
    'member/dashboard',
    'Member::index'
);

$routes->get(
    'member/riwayat',
    'Member::riwayat'
);
$routes->get(
    '/member/kartu',
    'Member::kartu'
);
$routes->get(
    'anggota/kartuPdf/(:num)',
    'Anggota::kartuPdf/$1'
);
$routes->get(
    'anggota/pdf/(:num)',
    'Anggota::kartuPdf/$1'
);
$routes->get(
    'anggota/cari',
    'Anggota::cari'
);
$routes->get(
    'buku/cari',
    'Buku::cari'
);
$routes->get(
    'member/profil',
    'Member::profil'
);

$routes->post(
    'member/updateProfil',
    'Member::updateProfil'
);
$routes->get(
    'member/buku-saya',
    'Member::bukuSaya'
);

$routes->get(
    'member/kembalikan/(:num)',
    'Member::kembalikan/$1'
);
$routes->get(
    'buku/baca/(:num)',
    'Buku::baca/$1'
);
$routes->get(
    'pengumuman',
    'Pengumuman::index'
);

$routes->get(
    'pengumuman/tambah',
    'Pengumuman::tambah'
);

$routes->post(
    'pengumuman/simpan',
    'Pengumuman::simpan'
);

$routes->get(
    'pengumuman/hapus/(:num)',
    'Pengumuman::hapus/$1'
);
$routes->get(
    'member/pinjam/(:num)',
    'Member::pinjamBuku/$1'
);