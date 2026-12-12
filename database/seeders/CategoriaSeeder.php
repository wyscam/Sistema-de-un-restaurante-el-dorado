<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Platos Típicos de Espinar y Cusco',
                'descripcion' => 'Especialidades culinarias tradicionales de la provincia de Espinar y la región Cusco.'
            ],
            [
                'nombre' => 'Platos a la Carta',
                'descripcion' => 'Carnes, guisos y preparaciones criollas de primera calidad.'
            ],
            [
                'nombre' => 'Entradas y Sopas',
                'descripcion' => 'Caldos reconfortantes, cremas y aperitivos andinos.'
            ],
            [
                'nombre' => 'Bebidas y Refrescos',
                'descripcion' => 'Refrescos naturales, infusiones calientes, gaseosas y cervezas.'
            ],
            [
                'nombre' => 'Postres y Dulces',
                'descripcion' => 'Dulces tradicionales y postres caseros de la casa.'
            ],
        ];

        foreach ($categorias as $cat) {
            Categoria::firstOrCreate(['nombre' => $cat['nombre']], $cat);
        }
    }
}
