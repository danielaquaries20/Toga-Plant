<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KontribusiModel;
use App\Models\TanamanModel;
use CodeIgniter\HTTP\ResponseInterface;

class AdminContributeController extends BaseController
{
    protected $contributeModel, $tanamanModel;

    public function __construct()
    {
        $this->contributeModel = new KontribusiModel();
        $this->tanamanModel = new TanamanModel();
    }

    public function manageContributes()
    {
        $datas = $this->contributeModel->findAll();
        return view('admin/contribute/manage_contributes', ['datas' => $datas]);
    }
    public function createContribute()
    {
        return view('admin/contribute/create_contribute');
    }
    public function storeContribute()
    {
        $db = \Config\Database::connect();
        $db->transStart();
        try {
            // 1. Handle Upload Gambar
            $fileGambar = $this->request->getFile('gambar');
            $namaGambar = null;
            if ($fileGambar->isValid() && !$fileGambar->hasMoved()) {
                $namaGambar = $fileGambar->getRandomName(); // Buat nama acak yang aman
                $fileGambar->move(ROOTPATH . 'public/asset/images-upload', $namaGambar);
            }
            $idTanaman = null;
            $isTanaman = $this->request->getPost('isTanaman');

            // 2. Jika centang Tanaman → buat data tanaman
            if ($isTanaman) {
                $tanamanData = [
                    'nama_tanaman' => $this->request->getPost('barang_yang_dibawa'),
                ];
                $this->tanamanModel->insert($tanamanData);

                // Ambil ID tanaman yang baru disimpan
                $idTanaman = $this->tanamanModel->getInsertID();
            }
             // 3. Buat data kontribusi
            $contributeData = [
                'nama_kontributor' => $this->request->getPost('nama_kontributor'),
                'barang_yang_dibawa' => $this->request->getPost('barang_yang_dibawa'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'gambar_bukti' => $namaGambar,
                'id_tanaman' => $idTanaman, // pakai id tanaman hasil insert
            ];

            $this->contributeModel->insert($contributeData);
            $db->transCommit();
            return redirect()->to(base_url('admin/contribute'))->with('success', 'Data tanaman berhasil ditambahkan!');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }
    public function editContribute($id)
    {   
        $data = $this->contributeModel->find($id);
        return view('admin/contribute/edit_contribute', ['contribute' => $data]);
    }
    public function updateContribute($id)
    {
        try {
            $db = \Config\Database::connect();

            // Ambil data kontribusi lama
            $currentContribute = $this->contributeModel->find($id);
            if (!$currentContribute) {
                throw new \Exception("Data kontribusi tidak ditemukan.");
            }

            // === 1. Handle Upload Gambar Baru ===
            $fileGambar = $this->request->getFile('gambar');
            $namaGambar = $currentContribute['gambar_bukti'] ?? null; // default pakai gambar lama
            $uploadPath = ROOTPATH . 'public/asset/images-upload/';

            if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
                $namaGambarBaru = $fileGambar->getRandomName();

                // Pastikan folder upload tersedia
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                // Pindahkan gambar baru
                $fileGambar->move($uploadPath, $namaGambarBaru);

                // Hapus gambar lama jika ada
                if (!empty($namaGambar) && file_exists($uploadPath . $namaGambar)) {
                    unlink($uploadPath . $namaGambar);
                }

                $namaGambar = $namaGambarBaru;
            }

            // === 2. Handle Data Tanaman ===
            $isTanaman = $this->request->getPost('isTanaman');
            $idTanaman = $currentContribute['id_tanaman'] ?? null;

            if ($isTanaman) {
                $tanamanData = [
                    'nama_tanaman' => $this->request->getPost('barang_yang_dibawa'),
                ];

                if ($idTanaman) {
                    // Update tanaman lama
                    $this->tanamanModel->update($idTanaman, $tanamanData);
                } else {
                    // Buat tanaman baru
                    $this->tanamanModel->insert($tanamanData);
                    $idTanaman = $this->tanamanModel->getInsertID();
                }
            } else {
                // Jika sebelumnya punya tanaman tapi sekarang checkbox di-uncheck
                if ($idTanaman) {
                    $this->tanamanModel->delete($idTanaman);
                    $idTanaman = null;
                }
            }

            // === 3. Update Data Kontribusi ===
            $contributeData = [
                'nama_kontributor'    => $this->request->getPost('nama_kontributor'),
                'barang_yang_dibawa'  => $this->request->getPost('barang_yang_dibawa'),
                'deskripsi'           => $this->request->getPost('deskripsi'),
                'gambar_bukti'        => $namaGambar,
                'id_tanaman'          => $idTanaman,
            ];

            $this->contributeModel->update($id, $contributeData);


            return redirect()->to(base_url('admin/contribute'))
                ->with('success', 'Data kontribusi berhasil diupdate!');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    public function deleteContribute($id)
    {
        $this->contributeModel->delete($id);
        return redirect()->to(base_url('admin/contribute'))->with('success', 'Data kontribusi berhasil dihapus!');
    }
}
