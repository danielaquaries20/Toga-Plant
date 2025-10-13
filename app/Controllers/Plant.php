<?php

namespace App\Controllers;
use App\Models\TanamanModel;

class Plant extends BaseController
{

    /**
     * Menampilkan halaman galeri (daftar) tanaman untuk user.
     */
    public function index()
    {
        helper('text'); // Untuk fungsi word_limiter()
        $tanamanModel = new TanamanModel();

        $data = [
            // Kita gunakan method yang sudah ada untuk mengambil data gabungan
            'semua_tanaman' => $tanamanModel->getTanamanWithPostingan()
        ];

        // Arahkan ke view list tanaman milik user
        return view('plant/list_plant', $data);
    }

    /**
     * Menampilkan halaman detail satu tanaman untuk user.
     */
    public function detail($id)
    {
        $tanamanModel = new TanamanModel();

        // Ambil data gabungan untuk satu tanaman spesifik
        $data['tanaman'] = $tanamanModel
            ->select('tanaman.*, postingan.judul, postingan.konten, postingan.gambar')
            ->join('postingan', 'postingan.id = tanaman.id_postingan', 'left')
            ->find($id);

        if (empty($data['tanaman'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Tanaman tidak ditemukan.');
        }

        return view('plant/detail_plant', $data);
    }

    public function listPlant(): string
    {

        // TAMBAHKAN BARIS INI
        helper('text'); // Perintah untuk memuat "kotak perkakas" Teks
        // return view('plant/list_plant');
        // 1. Buat instance dari si "Robot"
        $tanamanModel = new TanamanModel();

        // 2. Siapkan data untuk dikirim ke View
        $data = [
            'title' => 'Daftar Tanaman',
            // 3. Suruh si robot menjalankan perintah khusus yang tadi kita buat
            'semua_tanaman' => $tanamanModel->getTanamanWithPostingan()
        ];

        // 4. Tampilkan view dan kirim datanya
        return view('plant/list_plant', $data);
    }

    // Method ini dipanggil oleh rute /dashboard/tanaman
    // public function index()
    // {
    //     helper('text');
    //     $tanamanModel = new TanamanModel();

    //     $data = [
    //         'semua_tanaman' => $tanamanModel->getTanamanWithPostingan()
    //     ];

    //     // Cukup panggil view kontennya, layout akan otomatis terpasang
    //     return view('plant/list_plant', $data);
    // }

    // public function detail($id)
    // {
    //     // return view('plant/detail_plant');
    //     // 1. Buat instance dari si "Robot"
    //     $tanamanModel = new TanamanModel();

    //     // 2. Siapkan data untuk dikirim ke View
    //     $data = [
    //         'title' => 'Detail Tanaman',
    //         // 3. Suruh si robot mencari satu data spesifik berdasarkan ID-nya
    //         'tanaman' => $tanamanModel->find($id)
    //     ];

    //     // Jika data tidak ditemukan, tampilkan halaman error 404
    //     if (empty($data['tanaman'])) {
    //         throw new \CodeIgniter\Exceptions\PageNotFoundException('Tanaman dengan ID ' . $id . ' tidak ditemukan.');
    //     }

    //     // 4. Tampilkan view dan kirim datanya
    //     return view('plant/detail_plant', $data);
    // }
}