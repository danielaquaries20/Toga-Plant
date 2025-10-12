<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TanamanModel;

class DashboardController extends BaseController
{
    public function index()
    {
        return view('admin/dashboard');
    }

    // TAMBAHKAN DUA METHOD INI
    public function managePlants()
    {
        // 2. Buat instance dari si "Robot" (Model)
        $tanamanModel = new TanamanModel();

        // 3. Siapkan data untuk dikirim ke "Etalase" (View)
        $data = [
            // Suruh si robot mengambil semua data dan simpan di 'tanaman'
            'tanaman' => $tanamanModel->findAll()
        ];

        // 4. Tampilkan view dan kirimkan datanya
        return view('admin/manage_plants', $data);
    }

    // METHOD UNTUK MENAMPILKAN FORM TAMBAH
    public function createPlant()
    {
        return view('admin/create_plant');
    }

    // METHOD UNTUK MENYIMPAN DATA DARI FORM
    public function storePlant()
    {
        // Ambil data dari form
        $data = [
            'nama_tanaman' => $this->request->getPost('nama_tanaman'),
            'nama_ilmiah' => $this->request->getPost('nama_ilmiah'),
        ];

        // Panggil model untuk menyimpan data
        $tanamanModel = new TanamanModel();
        $tanamanModel->save($data);

        // Arahkan kembali ke halaman daftar tanaman dengan pesan sukses
        return redirect()->to(base_url('admin/plants'))->with('success', 'Data tanaman berhasil ditambahkan!');
    }

    // METHOD UNTUK MENAMPILKAN FORM EDIT
    public function editPlant($id)
    {
        $tanamanModel = new TanamanModel();
        $data['tanaman'] = $tanamanModel->find($id); // Cari data berdasarkan ID

        return view('admin/edit_plant', $data);
    }

    // METHOD UNTUK MEMPROSES UPDATE
    public function updatePlant($id)
    {
        $data = [
            'nama_tanaman' => $this->request->getPost('nama_tanaman'),
            'nama_ilmiah' => $this->request->getPost('nama_ilmiah'),
        ];

        $tanamanModel = new TanamanModel();
        $tanamanModel->update($id, $data); // Update data berdasarkan ID

        return redirect()->to(base_url('admin/plants'))->with('success', 'Data tanaman berhasil diupdate!');
    }

     // METHOD UNTUK MENGHAPUS DATA
    public function deletePlant($id)
    {
        $tanamanModel = new TanamanModel();
        $tanamanModel->delete($id); // Hapus data berdasarkan ID

        return redirect()->to(base_url('admin/plants'))->with('success', 'Data tanaman berhasil dihapus!');
    }

    public function manageUsers()
    {
        return view('admin/manage_users');
    }
}
