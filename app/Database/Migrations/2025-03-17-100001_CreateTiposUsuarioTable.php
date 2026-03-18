<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTiposUsuarioTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'null'       => false,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tipos_usuario', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('tipos_usuario', true);
    }
}
