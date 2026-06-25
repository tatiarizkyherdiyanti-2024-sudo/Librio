<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AnggotaModel;
class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function prosesLogin()
{
    $userModel = new UserModel();

    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $user = $userModel
        ->where('email', $email)
        ->first();

    if (!$user) {

        return redirect()->back()
            ->with('error', 'Email tidak ditemukan');
    }

    // cek status akun
    if (isset($user['status']) && $user['status'] == 'nonaktif') {

        return redirect()->back()
            ->with(
                'error',
                'Akun Anda telah dinonaktifkan oleh admin'
            );
    }

    // cek password
    if ($password != $user['password']) {

        return redirect()->back()
            ->with('error', 'Password salah');
    }

    session()->set([
        'id_user'   => $user['id_user'],
        'nama'      => $user['nama'],
        'role'      => $user['role'],
        'logged_in' => true
    ]);

    // redirect berdasarkan role
    if ($user['role'] == 'admin') {

        return redirect()->to('/dashboard');
    }

if ($user['role'] == 'member') {

    return redirect()->to('/member/dashboard');
}

return redirect()->to('/');
}

   public function prosesRegister()
{
    $userModel = new UserModel();
    $anggotaModel = new AnggotaModel();

    // simpan akun user
    $userModel->save([

        'nama'      => $this->request->getPost('nama'),
        'email'     => $this->request->getPost('email'),
        'password'  => $this->request->getPost('password'),

        'role'      => 'member',
        'status'    => 'aktif'

    ]);

    // ambil id user yang baru dibuat
    $idUser = $userModel->getInsertID();

    // nomor anggota otomatis
    $last =
    $anggotaModel
    ->orderBy('id_anggota', 'DESC')
    ->first();

if ($last) {

    $urut =
        $last['id_anggota'] + 1;

} else {

    $urut = 1;
}

$nomorAnggota =
    'AGT' .
    str_pad(
        $urut,
        3,
        '0',
        STR_PAD_LEFT
    );
    // simpan ke tabel anggota
   $anggotaModel->save([

    'id_user'        => $idUser,
    'nomor_anggota'  => $nomorAnggota,
    'kode_anggota'   => $nomorAnggota,
    'nama'           => $this->request->getPost('nama'),
    'email'          => $this->request->getPost('email'),
    'jenis_kelamin'  => 'Perempuan',
    'jenis_anggota'  => 'Umum',
    'status'         => 'Aktif',
    'tanggal_daftar' => date('Y-m-d')

]);

    return redirect()->to('/login')
        ->with(
            'success',
            'Akun berhasil dibuat'
        );
}

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}