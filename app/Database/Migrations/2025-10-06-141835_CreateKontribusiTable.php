<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKontribusiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_tanaman' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nama_kontributor' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'barang_yang_dibawa' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'deskripsi' => [
                'type' => 'TEXT',
            ],
            'gambar_bukti' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_tanaman', 'tanaman', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kontribusi');
    }

    public function down()
    {
        $this->forge->dropTable('kontribusi');
    }
}
