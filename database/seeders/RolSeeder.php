<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'nombre' => 'Administrador',
                'descripcion' => 'Acceso total: gestión de usuarios, roles, catálogo, inventario, pedidos, ventas y reportes ejecutivos.'
            ],
            [
                'nombre' => 'Cajero',
                'descripcion' => 'Registro de ventas, consulta de ventas, cobro de pedidos, emisión de boletas y reportes de caja.'
            ],
            [
                'nombre' => 'Mozo',
                'descripcion' => 'Atención al comensal en salón, registro de pedidos por mesa y seguimiento de estados.'
            ],
            [
                'nombre' => 'Cocina',
                'descripcion' => 'Visualización de comandas en tiempo real y actualización del ciclo de preparación de pedidos.'
            ],
            [
                'nombre' => 'Limpieza',
                'descripcion' => 'Control de higiene, desinfección de mesas y registro de incidencias del área operativa.'
            ],
        ];

        foreach ($roles as $rol) {
            Rol::firstOrCreate(['nombre' => $rol['nombre']], $rol);
        }
    }
}
