<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TanamanModel;
use App\Models\PostinganModel;

class DashboardController extends BaseController
{
    public function index()
    {
        return view('admin/dashboard');
    }

    public function managePlants()
    {
        $tanamanModel = new TanamanModel();
        $data = [
            'tanaman' => $tanamanModel->getAdminPlantData() // Gunakan method baru
        ];
        return view('admin/manage_plants', $data);
    }

    // METHOD UNTUK MENAMPILKAN FORM TAMBAH
    public function createPlant()
    {
        return view('admin/create_plant');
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
                $fileGambar->move(ROOTPATH . 'public/uploads/plants', $namaGambar);
            }

            // 2. Simpan data postingan
            $postinganModel = new PostinganModel();
            $postinganData = [
                'id_penulis' => session()->get('user_id'),
                'judul' => $this->request->getPost('judul'),
                'konten' => $this->request->getPost('konten'),
                'gambar' => $namaGambar, // Simpan nama file baru ke database
            ];
            $postinganModel->save($postinganData);
            $newPostinganId = $postinganModel->getInsertID();

            // 3. Simpan data tanaman
            $tanamanModel = new TanamanModel();
            $tanamanData = [
                'nama_tanaman' => $this->request->getPost('nama_tanaman'),
                'nama_ilmiah' => $this->request->getPost('nama_ilmiah'),
                'id_postingan' => $newPostinganId,
                'id_video' => 1,
            ];
            $tanamanModel->save($tanamanData);

            $db->transComplete();
            return redirect()->to(base_url('admin/plants'))->with('success', 'Data tanaman berhasil ditambahkan!');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    public function editPlant($id)
    {
        $tanamanModel = new TanamanModel();
        $data['tanaman'] = $tanamanModel
            // Tambahkan 'postingan.gambar' di dalam select()
            ->select('tanaman.*, postingan.judul, postingan.konten, postingan.gambar')
            ->join('postingan', 'postingan.id = tanaman.id_postingan')
            ->find($id);

        return view('admin/edit_plant', $data);
    }

    public function updatePlant($id)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $tanamanModel = new TanamanModel();
            $postinganModel = new PostinganModel();

            $currentTanaman = $tanamanModel->find($id);
            $idPostingan = $currentTanaman['id_postingan'];
            $postinganLama = $postinganModel->find($idPostingan);

            // 1. Handle Upload Gambar Baru
            $fileGambar = $this->request->getFile('gambar');
            $namaGambar = $postinganLama['gambar']; // Defaultnya pakai nama gambar lama

            if ($fileGambar->isValid() && !$fileGambar->hasMoved()) {
                // Jika ada file baru diupload
                $namaGambar = $fileGambar->getRandomName();
                $fileGambar->move(ROOTPATH . 'public/uploads/plants', $namaGambar);

                // Hapus file gambar lama jika ada
                if ($postinganLama['gambar'] && file_exists(ROOTPATH . 'public/uploads/plants/' . $postinganLama['gambar'])) {
                    unlink(ROOTPATH . 'public/uploads/plants/' . $postinganLama['gambar']);
                }
            }

            // 2. Update data postingan
            $postinganData = [
                'judul' => $this->request->getPost('judul'),
                'konten' => $this->request->getPost('konten'),
                'gambar' => $namaGambar, // Update dengan nama gambar baru atau yang lama
            ];
            $postinganModel->update($idPostingan, $postinganData);

            // 3. Update data tanaman
            $tanamanData = [
                'nama_tanaman' => $this->request->getPost('nama_tanaman'),
                'nama_ilmiah' => $this->request->getPost('nama_ilmiah'),
            ];
            $tanamanModel->update($id, $tanamanData);

            $db->transComplete();
            return redirect()->to(base_url('admin/plants'))->with('success', 'Data tanaman berhasil diupdate!');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal mengupdate data: ' . $e->getMessage())->withInput();
        }
    }

    public function deletePlant($id)
    {
        $tanamanModel = new TanamanModel();
        $postinganModel = new PostinganModel();

        // 1. Cari data tanaman dan postingan terkait
        $tanaman = $tanamanModel->find($id);
        if ($tanaman) {
            $postingan = $postinganModel->find($tanaman['id_postingan']);

            // 2. Hapus file gambar jika ada
            if ($postingan && $postingan['gambar'] && file_exists(ROOTPATH . 'public/uploads/plants/' . $postingan['gambar'])) {
                unlink(ROOTPATH . 'public/uploads/plants/' . $postingan['gambar']);
            }
        }

        // 3. Hapus data dari tabel tanaman (ini akan otomatis menghapus postingan karena ON DELETE CASCADE)
        $tanamanModel->delete($id);

        return redirect()->to(base_url('admin/plants'))->with('success', 'Data tanaman berhasil dihapus!');
    }
    public function manageUsers()
    {
        return view('admin/manage_users');
    }
}
