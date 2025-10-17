<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AveriasSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'cliente'   => 'Juan Perez',
                'problema'  => 'No enciende el equipo',
                'fechahora' => '2025-10-15 10:30:00',
                'status'    => 'pendiente',
            ],
            [
                'cliente'   => 'Maria Lopez',
                'problema'  => 'Pantalla rota',
                'fechahora' => '2025-10-16 14:45:00',
                'status'    => 'solucionado',
            ],
            [
                'cliente'   => 'Carlos Sanchez',
                'problema'  => 'Problemas de conexion a internet',
                'fechahora' => '2025-10-17 09:15:00',
                'status'    => 'pendiente',
            ],
        ];

        // Using Query Builder
        $this->db->table('averias')->insertBatch($data);
    }
}
