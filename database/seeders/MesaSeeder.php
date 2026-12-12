<?php

namespace Database\Seeders;

use App\Models\Mesa;
use Illuminate\Database\Seeder;

class MesaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mesas = [
            ['numero' => 'Mesa 1', 'capacidad' => 4, 'estado' => 'Disponible'],
            ['numero' => 'Mesa 2', 'capacidad' => 4, 'estado' => 'Disponible'],
            ['numero' => 'Mesa 3', 'capacidad' => 2, 'estado' => 'Disponible'],
            ['numero' => 'Mesa 4', 'capacidad' => 2, 'estado' => 'Disponible'],
            ['numero' => 'Mesa 5', 'capacidad' => 6, 'estado' => 'Disponible'],
            ['numero' => 'Mesa 6', 'capacidad' => 6, 'estado' => 'Disponible'],
            ['numero' => 'Mesa 7', 'capacidad' => 8, 'estado' => 'Disponible'],
            ['numero' => 'Mesa 8', 'capacidad' => 8, 'estado' => 'Disponible'],
            ['numero' => 'Mesa 9', 'capacidad' => 4, 'estado' => 'Disponible'],
            ['numero' => 'Mesa 10', 'capacidad' => 4, 'estado' => 'Disponible'],
        ];

        foreach ($mesas as $mesa) {
            Mesa::firstOrCreate(
                ['numero' => $mesa['numero']],
                $mesa
            );
        }
    }
}
