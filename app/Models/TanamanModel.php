<?php

namespace App\Models;

use CodeIgniter\Model;

class TanamanModel extends Model
{
    protected $table = 'tanaman';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['id_postingan', 'id_video', 'nama_tanaman', 'nama_ilmiah'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getTanamanWithPostingan()
    {
        return $this->select('tanaman.*, postingan.judul, postingan.konten, postingan.gambar')
            ->join('postingan', 'postingan.id = tanaman.id_postingan')
            ->findAll();
    }

    public function getAdminPlantData()
    {
        // Tambahkan 'postingan.gambar' di dalam select()
        return $this->select('tanaman.id, tanaman.nama_tanaman, tanaman.nama_ilmiah, postingan.judul as judul_postingan, postingan.gambar, video.judul_video')
            ->join('postingan', 'postingan.id = tanaman.id_postingan', 'left')
            ->join('video', 'video.id = tanaman.id_video', 'left')
            ->findAll();
    }
}