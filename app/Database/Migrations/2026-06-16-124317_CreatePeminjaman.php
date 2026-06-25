<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePeminjaman extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id_peminjaman' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
                'unsigned' => true
            ],

            'id_anggota' => [
                'type' => 'INT',
                'constraint' => 11
            ],

            'id_buku' => [
                'type' => 'INT',
                'constraint' => 11
            ],

            'tanggal_pinjam' => [
                'type' => 'DATE'
            ],

            'tanggal_kembali' => [
                'type' => 'DATE'
            ],

            'status' => [
                'type' => 'ENUM',
                'constraint' => ['Dipinjam', 'Dikembalikan'],
                'default' => 'Dipinjam'
            ],

            'catatan' => [
                'type' => 'TEXT',
                'null' => true
            ],

        ]);

        $this->forge->addKey('id_peminjaman', true);

        $this->forge->createTable('peminjaman');
    }

    public function down()
    {
        $this->forge->dropTable('peminjaman');
    }
}