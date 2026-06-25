<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class Kategori extends BaseController
{
    public function index()
    {
        $kategoriModel = new KategoriModel();

        $data['kategori'] = $kategoriModel->findAll();

        return view('kategori/index', $data);
    }

    public function tambah()
    {
        return view('kategori/tambah');
    }

    public function simpan()
    {
        $kategoriModel = new KategoriModel();

        $kategoriModel->save([
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);

        return redirect()->to('/kategori');
    }
    public function edit($id)
{
    $kategoriModel = new KategoriModel();

    $data['kategori'] = $kategoriModel->find($id);

    return view('kategori/edit', $data);
}

public function update($id)
{
    $kategoriModel = new KategoriModel();

    $kategoriModel->update($id, [
        'nama_kategori' => $this->request->getPost('nama_kategori')
    ]);

    return redirect()->to('/kategori');
}
public function hapus($id)
{
    $kategoriModel = new KategoriModel();

    $kategoriModel->delete($id);

    return redirect()->to('/kategori');
}
}