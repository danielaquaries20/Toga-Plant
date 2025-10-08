<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {

        // Data untuk tabel User
        $users = [
            [
                'nama' => 'Admin Toga',
                'username' => 'admin',
                'alamat' => 'Kantor Pusat',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
            ],
            [
                'nama' => 'Budi Santoso',
                'username' => 'budi',
                'alamat' => 'Jl. Mawar No. 10',
                'password' => password_hash('user123', PASSWORD_DEFAULT),
                'role' => 'user',
            ],
        ];
        $this->db->table('users')->insertBatch($users);
        echo "Users seeded.\n";

        // Data untuk tabel Postingan
        $postingans = [
            [
                'id_penulis' => 1, // id Admin Toga
                'judul' => 'Mengenal Kunyit dan Manfaatnya',
                'konten' => 'Kunyit adalah tanaman rempah-rempah yang memiliki banyak sekali manfaat untuk kesehatan...',
            ],
            [
                'id_penulis' => 1, // id Admin Toga
                'judul' => 'Jahe, Si Penghangat Tubuh Alami',
                'konten' => 'Jahe atau Zingiber officinale adalah tanaman rimpang yang sangat populer sebagai rempah-rempah dan bahan obat...',
            ],
        ];
        $this->db->table('postingan')->insertBatch($postingans);
        echo "Postingans seeded.\n";

        // Data untuk tabel Video
        $videos = [
            [
                'id_uploader' => 2, // id Budi Santoso
                'judul_video' => 'Cara Menanam Kunyit di Polybag',
                'file_path' => '/videos/tanam-kunyit.mp4',
            ],
            [
                'id_uploader' => 2, // id Budi Santoso
                'judul_video' => 'Membuat Minuman Jahe Hangat',
                'file_path' => '/videos/minum-jahe.mp4',
            ],
        ];
        $this->db->table('video')->insertBatch($videos);
        echo "Videos seeded.\n";

        // Data untuk tabel Tanaman
        $tanamans = [
            [
                'id_postingan' => 1,
                'id_video' => 1,
                'nama_tanaman' => 'Kunyit',
                'nama_ilmiah' => 'Curcuma longa',
            ],
            [
                'id_postingan' => 2,
                'id_video' => 2,
                'nama_tanaman' => 'Jahe',
                'nama_ilmiah' => 'Zingiber officinale',
            ],
        ];
        $this->db->table('tanaman')->insertBatch($tanamans);
        echo "Tanamans seeded.\n";

    }
}
