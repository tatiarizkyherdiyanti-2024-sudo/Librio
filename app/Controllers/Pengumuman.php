<?php

namespace App\Controllers;

use App\Models\PengumumanModel;

class Pengumuman extends BaseController
{
    public function index()
    {
        $model = new PengumumanModel();

        $data['pengumuman'] =
            $model->findAll();

        return view(
            'pengumuman/index',
            $data
        );
    }

    public function tambah()
    {
        return view(
            'pengumuman/tambah'
        );
    }

    public function simpan()
    {
        $model =
            new PengumumanModel();

        $model->save([

            'judul' =>
                $this->request->getPost('judul'),

            'isi' =>
                $this->request->getPost('isi'),

            'tanggal' =>
                $this->request->getPost('tanggal'),

            'status' =>
                $this->request->getPost('status')

        ]);

        return redirect()
            ->to('/pengumuman');
    }

    public function hapus($id)
    {
        $model =
            new PengumumanModel();

        $model->delete($id);

        return redirect()
            ->to('/pengumuman');
    }
}