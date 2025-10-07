<?php

namespace App\Models;

use CodeIgniter\Model;

class TanamanModel extends Model
{
    protected $table            = 'tanaman';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['id_postingan', 'id_video', 'nama_tanaman', 'nama_ilmiah'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

     public function getTanamanWithPostingan()
    {
        return $this->select('tanaman.*, postingan.judul, postingan.konten, postingan.gambar')
                    ->join('postingan', 'postingan.id = tanaman.id_postingan')
                    ->findAll();
    }
}