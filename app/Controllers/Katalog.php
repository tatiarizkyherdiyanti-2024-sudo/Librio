<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Katalog extends BaseController
{
    public function index()
    {
        $bukuModel = new BukuModel();

        $keyword = $this->request->getGet('keyword');

        if ($keyword) {

            $data['buku'] = $bukuModel
                ->like('judul', $keyword)
                ->orLike('penulis', $keyword)
                ->orLike('nomor_panggil', $keyword)
                ->orLike('nomor_klasifikasi', $keyword)
                ->findAll();

        } else {

            $data['buku'] = $bukuModel->findAll();
        }

        return view('katalog/index', $data);
    }
}