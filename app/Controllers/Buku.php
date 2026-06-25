<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\KategoriModel;

class Buku extends BaseController
{
    public function index()
{
    $bukuModel = new BukuModel();

    $keyword = $this->request->getGet('keyword');

    if ($keyword) {

        $data['buku'] = $bukuModel
            ->groupStart()
            ->like('judul', $keyword)
            ->orLike('penulis', $keyword)
            ->orLike('nomor_panggil', $keyword)
            ->orLike('nomor_klasifikasi', $keyword)
            ->groupEnd()
            ->findAll();

    } else {

        $data['buku'] = $bukuModel->findAll();
    }

    return view('buku/index', $data);
}
    public function tambah()
    {
        $kategoriModel = new KategoriModel();

        $data['kategori'] = $kategoriModel->findAll();

        return view('buku/tambah', $data);
    }

    public function simpan()
    {
        $bukuModel = new BukuModel();

        // upload cover
        $cover = $this->request->getFile('cover');

        if ($cover && $cover->isValid() && !$cover->hasMoved()) {

            $namaCover = $cover->getRandomName();
            $cover->move('uploads/cover', $namaCover);

        } else {

            $namaCover = 'default.png';
        }

        // upload file pdf
        $fileBuku = $this->request->getFile('file_buku');

        if ($fileBuku && $fileBuku->isValid() && !$fileBuku->hasMoved()) {

            $namaFile = $fileBuku->getRandomName();
            $fileBuku->move('uploads/buku', $namaFile);

        } else {

            $namaFile = null;
        }
$lastBook = $bukuModel
    ->orderBy('id_buku', 'DESC')
    ->first();

if ($lastBook) {

    $nomor =
        intval(
            substr(
                $lastBook['kode_buku'],
                2
            )
        ) + 1;

} else {

    $nomor = 1;

}

$kode_buku =
    'BK' .
    str_pad(
        $nomor,
        4,
        '0',
        STR_PAD_LEFT
    );
        $bukuModel->save([
            'kode_buku' => $kode_buku,
            'id_kategori'        => $this->request->getPost('id_kategori'),
            'nomor_panggil'      => $this->request->getPost('nomor_panggil'),
            'nomor_klasifikasi'  => $this->request->getPost('nomor_klasifikasi'),
            'judul'              => $this->request->getPost('judul'),
            'penulis'            => $this->request->getPost('penulis'),
            'penerbit'           => $this->request->getPost('penerbit'),
            'tahun_terbit'       => $this->request->getPost('tahun_terbit'),
            'hal_romawi'         => $this->request->getPost('hal_romawi'),
            'hal_arab'           => $this->request->getPost('hal_arab'),
            'dimensi'            => $this->request->getPost('dimensi'),
            'isbn'               => $this->request->getPost('isbn'),
            'stok'               => $this->request->getPost('stok'),
            'sinopsis'           => $this->request->getPost('sinopsis'),
            'cover'              => $namaCover,
            'file_buku'          => $namaFile
        ]);

        return redirect()->to('/buku')
            ->with('success', 'Data buku berhasil disimpan');
    }

    public function edit($id)
    {
        $bukuModel = new BukuModel();
        $kategoriModel = new KategoriModel();

        $data['buku'] = $bukuModel->find($id);
        $data['kategori'] = $kategoriModel->findAll();

        return view('buku/edit', $data);
    }

    public function update($id)
    {
        $bukuModel = new BukuModel();

        $bukuModel->update($id, [
            'id_kategori'        => $this->request->getPost('id_kategori'),
            'nomor_panggil'      => $this->request->getPost('nomor_panggil'),
            'nomor_klasifikasi'  => $this->request->getPost('nomor_klasifikasi'),
            'lokasi_buku' => $this->request->getPost('lokasi_buku'),
            'judul'              => $this->request->getPost('judul'),
            'penulis'            => $this->request->getPost('penulis'),
            'penerbit'           => $this->request->getPost('penerbit'),
            'tahun_terbit'       => $this->request->getPost('tahun_terbit'),
            'hal_romawi'         => $this->request->getPost('hal_romawi'),
            'hal_arab'           => $this->request->getPost('hal_arab'),
            'dimensi'            => $this->request->getPost('dimensi'),
            'isbn'               => $this->request->getPost('isbn'),
            'stok'               => $this->request->getPost('stok'),
            'sinopsis'           => $this->request->getPost('sinopsis')
        ]);

        return redirect()->to('/buku')
            ->with('success', 'Data buku berhasil diubah');
    }

    public function hapus($id)
    {
        $bukuModel = new BukuModel();

        $bukuModel->delete($id);

        return redirect()->to('/buku')
            ->with('success', 'Data buku berhasil dihapus');
    
            }
            public function cari()
{
    $kode =
        $this->request
        ->getGet('kode_buku');

    $bukuModel =
        new \App\Models\BukuModel();

    $buku =
        $bukuModel
        ->where(
            'kode_buku',
            $kode
        )
        ->first();

    return $this->response
        ->setJSON(
            $buku
        );
}
public function baca($id)
{
    $bukuModel = new \App\Models\BukuModel();

    $buku = $bukuModel->find($id);

    if(!$buku){

        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

    }

    return view(
        'buku/baca',
        [
            'buku' => $buku
        ]
    );
}
}