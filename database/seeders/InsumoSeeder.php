<?php

namespace Database\Seeders;

use App\Models\Insumo;
use Illuminate\Database\Seeder;

class InsumoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $insumos = [
            [
                'nombre' => 'Papa nativa de Espinar (Huayro / Canchán)',
                'unidad' => 'Kg',
                'stock' => 150.00,
                'stock_minimo' => 30.00,
            ],
            [
                'nombre' => 'Carne de cordero de altura (Espinar)',
                'unidad' => 'Kg',
                'stock' => 45.00,
                'stock_minimo' => 15.00,
            ],
            [
                'nombre' => 'Trucha fresca eviscerada (Criadero)',
                'unidad' => 'Kg',
                'stock' => 35.00,
                'stock_minimo' => 10.00,
            ],
            [
                'nombre' => 'Cuy fresco beneficiado',
                'unidad' => 'Unidad',
                'stock' => 25.00,
                'stock_minimo' => 8.00,
            ],
            [
                'nombre' => 'Maíz morado andino seco',
                'unidad' => 'Kg',
                'stock' => 20.00,
                'stock_minimo' => 5.00,
            ],
            [
                'nombre' => 'Queso andino pasteurizado de Espinar',
                'unidad' => 'Kg',
                'stock' => 18.00,
                'stock_minimo' => 5.00,
            ],
            [
                'nombre' => 'Aceite vegetal comestible',
                'unidad' => 'Litros',
                'stock' => 50.00,
                'stock_minimo' => 12.00,
            ],
            [
                'nombre' => 'Cebolla roja regional',
                'unidad' => 'Kg',
                'stock' => 40.00,
                'stock_minimo' => 10.00,
            ],
            [
                'nombre' => 'Tomate fresco',
                'unidad' => 'Kg',
                'stock' => 30.00,
                'stock_minimo' => 8.00,
            ],
            [
                'nombre' => 'Arroz extra superior',
                'unidad' => 'Kg',
                'stock' => 100.00,
                'stock_minimo' => 25.00,
            ],
            [
                'nombre' => 'Ají amarillo fresco',
                'unidad' => 'Kg',
                'stock' => 4.00, // Alerta: bajo stock para prueba de reporte
                'stock_minimo' => 8.00,
            ],
            [
                'nombre' => 'Hojas de coca seleccionadas',
                'unidad' => 'Kg',
                'stock' => 2.00, // Alerta: bajo stock
                'stock_minimo' => 5.00,
            ],
        ];

        foreach ($insumos as $insumo) {
            Insumo::firstOrCreate(
                ['nombre' => $insumo['nombre']],
                $insumo
            );
        }
    }
}
