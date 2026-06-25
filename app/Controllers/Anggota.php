<?php

namespace App\Controllers;

use App\Models\AnggotaModel;

class Anggota extends BaseController
{
    public function index()
    {
        $anggotaModel = new AnggotaModel();

        $data['anggota'] =
            $anggotaModel->findAll();

        return view(
            'anggota/index',
            $data
        );
    }

    public function tambah()
    {
        return view('anggota/tambah');
    }

    public function simpan()
    {
        $anggotaModel = new AnggotaModel();

        $foto = $this->request
            ->getFile('foto');

        $namaFoto = null;

        if ($foto && $foto->isValid()) {

            $namaFoto =
                $foto->getRandomName();

            $foto->move(
                'uploads/anggota',
                $namaFoto
            );
        }

        $anggotaModel->save([
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'foto' => $namaFoto
        ]);

        return redirect()
            ->to('/anggota');
    }

public function kartu($id_anggota)
{
    $anggotaModel = new \App\Models\AnggotaModel();

    $anggota = $anggotaModel->find($id_anggota);

    if (!$anggota) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data anggota tidak ditemukan.');
    }

    return view('anggota/kartu', [
        'anggota' => $anggota
    ]);
}
public function kartuPdf($id_anggota)
{
    $anggotaModel = new \App\Models\AnggotaModel();

    $anggota = $anggotaModel->find($id_anggota);

    if (!$anggota) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data anggota tidak ditemukan.');
    }

    $html = view('anggota/kartu_pdf', [
        'anggota' => $anggota
    ]);

    $options = new \Dompdf\Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new \Dompdf\Dompdf($options);

    $dompdf->loadHtml($html);

    $dompdf->setPaper([0,0,242,153],'landscape');

    $dompdf->render();

    $dompdf->stream(
        'kartu-anggota.pdf',
        ['Attachment'=>true]
    );
}
public function cari()
{
    $nomor = $this->request
        ->getGet('nomor_anggota');

    $anggotaModel =
        new \App\Models\AnggotaModel();

    $anggota =
        $anggotaModel
        ->where(
            'nomor_anggota',
            $nomor
        )
        ->first();

    return $this->response
        ->setJSON($anggota);
}
public function hapus($id)
{
    $anggotaModel = new \App\Models\AnggotaModel();

    // Ambil data anggota
    $anggota = $anggotaModel->find($id);

    if (!$anggota) {
        return redirect()->to('/anggota')
            ->with('error', 'Data anggota tidak ditemukan.');
    }

    // Hapus foto jika ada
    if (!empty($anggota['foto'])) {

        $path = FCPATH . 'uploads/anggota/' . $anggota['foto'];

        if (file_exists($path)) {
            unlink($path);
        }
    }

    // Hapus data dari database
    $anggotaModel->delete($id);

    return redirect()->to('/anggota')
        ->with('success', 'Data anggota berhasil dihapus.');
}
}