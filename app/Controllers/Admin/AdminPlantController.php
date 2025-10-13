<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PostinganModel;
use App\Models\TanamanModel;
use CodeIgniter\HTTP\ResponseInterface;

class AdminPlantController extends BaseController
{
    protected $tanamanModel;

    public function __construct()
    {
        $this->tanamanModel = new TanamanModel();
    }
    public function managePlants()
    {
        $tanamanModel = new TanamanModel();
        $datas = $tanamanModel->findAll();
        return view('admin/plant/manage_plants', ['datas' => $datas]);
    }

    // METHOD UNTUK MENAMPILKAN FORM TAMBAH
    public function createPlant()
    {
        return view('admin/plant/create_plant');
    }

    public function storePlant()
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

            // 2. Simpan data postingan
            $links = $this->request->getPost('links'); // array of links

            // Bersihkan array: hapus yang kosong
            $links = array_filter($links, fn($v) => !empty(trim($v)));
            $linksJson = !empty($links) ? json_encode(array_values($links)) : null;


            $tanamanData = [
                'nama_tanaman' => $this->request->getPost('nama_tanaman'),
                'nama_ilmiah' => $this->request->getPost('nama_ilmiah'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'gambar' => $namaGambar,
                'link_tambahan' => $linksJson
            ];

            // dd($tanamanData);
            $this->tanamanModel->save($tanamanData);

            $db->transCommit();
            return redirect()->to(base_url('admin/plants'))->with('success', 'Data tanaman berhasil ditambahkan!');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    public function editPlant($id)
    {
        $tanaman = $this->tanamanModel->find($id);

        // Pastikan JSON am an buat di JS
        $tanaman['link_tambahan'] = !empty($tanaman['link_tambahan'])
            ? json_encode(json_decode($tanaman['link_tambahan'])) // ubah ke array, lalu encode ulang
            : '[]';

        return view('admin/plant/edit_plant', ['tanaman' => $tanaman]);
    }

    public function updatePlant($id)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Ambil data tanaman lama
            $currentTanaman = $this->tanamanModel->find($id);
            if (!$currentTanaman) {
                throw new \Exception("Data tanaman tidak ditemukan.");
            }

            // === 1. Handle Upload Gambar Baru ===
            $fileGambar = $this->request->getFile('gambar');
            $namaGambar = $postinganLama['gambar'] ?? null; // default pakai gambar lama

            if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
                $namaGambarBaru = $fileGambar->getRandomName();
                $uploadPath = ROOTPATH . 'public/assset/images-upload/';

                // Pastikan folder ada
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                $fileGambar->move($uploadPath, $namaGambarBaru);

                // Hapus file lama jika ada
                if (!empty($namaGambar) && file_exists($uploadPath . $namaGambar)) {
                    unlink($uploadPath . $namaGambar);
                }

                $namaGambar = $namaGambarBaru;
            }

            // === 2. Handle Link Tambahan ===
            $links = $this->request->getPost('links') ?? [];
            $links = array_filter(array_map('trim', $links), fn($v) => $v !== '');
            $linksJson = !empty($links) ? json_encode(array_values($links)) : null;

            // === 3. Update Data ===
            $tanamanData = [
                'nama_tanaman'   => $this->request->getPost('nama_tanaman'),
                'nama_ilmiah'    => $this->request->getPost('nama_ilmiah'),
                'deskripsi'      => $this->request->getPost('deskripsi'),
                'gambar'         => $namaGambar,
                'link_tambahan'  => $linksJson,
            ];

            $this->tanamanModel->update($id, $tanamanData);

            $db->transComplete();

            return redirect()->to(base_url('admin/plants'))
                ->with('success', 'Data tanaman berhasil diupdate!');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()
                ->with('error', 'Gagal mengupdate data: ' . $e->getMessage())
                ->withInput();
        }
    }


    public function deletePlant($id)
    {
        // 1. Cari data tanaman dan postingan terkait
        $tanaman = $this->tanamanModel->find($id);
        if ($tanaman) {
            // 3. Hapus data dari tabel tanaman (ini akan otomatis menghapus postingan karena ON DELETE CASCADE)
            $this->tanamanModel->delete($id);
        } else {
            throw new \Exception("Data tanaman tidak ditemukan.");
        }
        return redirect()->to(base_url('admin/plants'))->with('success', 'Data tanaman berhasil dihapus!');
    }
}
