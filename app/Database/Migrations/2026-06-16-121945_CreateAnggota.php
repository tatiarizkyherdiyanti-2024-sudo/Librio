<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAnggota extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id_anggota' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'nomor_anggota' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],

            'nama' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],

            'jenis_kelamin' => [
                'type' => 'ENUM',
                'constraint' => ['Laki-laki', 'Perempuan'],
            ],

            'tempat_lahir' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],

            'tanggal_lahir' => [
                'type' => 'DATE',
                'null' => true,
            ],

            'alamat' => [
                'type' => 'TEXT',
                'null' => true,
            ],

            'no_hp' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],

            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],

            'jenis_anggota' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'Umum',
            ],

            'foto' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],

            'status' => [
                'type' => 'ENUM',
                'constraint' => ['Aktif', 'Nonaktif'],
                'default' => 'Aktif',
            ],

            'tanggal_daftar' => [
                'type' => 'DATE',
            ],

        ]);

        $this->forge->addKey('id_anggota', true);
        $this->forge->createTable('anggota');
    }

    public function down()
    {
        $this->forge->dropTable('anggota');
    }
}