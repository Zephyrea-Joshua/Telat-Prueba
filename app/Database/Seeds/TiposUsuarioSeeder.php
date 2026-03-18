<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiposUsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nombre' => 'Administrativos'],
            ['nombre' => 'Administrativos-Operativos'],
            ['nombre' => 'Operativos'],
        ];
        $this->db->table('tipos_usuario')->insertBatch($data);
    }
}
