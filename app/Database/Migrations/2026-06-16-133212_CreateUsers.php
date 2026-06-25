<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsers extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id_user' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
                'unsigned' => true
            ],

            'nama' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],

            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],

            'password' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],

            'role' => [
                'type' => 'ENUM',
                'constraint' => ['admin', 'pengguna'],
                'default' => 'pengguna'
            ],

            'foto' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true
            ]

        ]);

        $this->forge->addKey('id_user', true);
        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}