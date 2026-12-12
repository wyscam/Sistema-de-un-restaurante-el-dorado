<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipicos = Categoria::where('nombre', 'Platos Típicos de Espinar y Cusco')->first();
        $carta = Categoria::where('nombre', 'Platos a la Carta')->first();
        $entradas = Categoria::where('nombre', 'Entradas y Sopas')->first();
        $bebidas = Categoria::where('nombre', 'Bebidas y Refrescos')->first();
        $postres = Categoria::where('nombre', 'Postres y Dulces')->first();

        $productos = [
            // Platos Típicos
            [
                'categoria_id' => $tipicos->id,
                'nombre' => 'Cuy Chactado con Papas Nativas y Ensalada',
                'precio' => 38.00,
                'stock' => 20,
            ],
            [
                'categoria_id' => $tipicos->id,
                'nombre' => 'Trucha Frita Especial del Río Apurímac',
                'precio' => 28.00,
                'stock' => 25,
            ],
            [
                'categoria_id' => $tipicos->id,
                'nombre' => 'Caldo de Cordero Espinarense Tradicional',
                'precio' => 22.00,
                'stock' => 30,
            ],
            [
                'categoria_id' => $tipicos->id,
                'nombre' => 'Chicharrón Cusqueño con Mote y Hierbabuena',
                'precio' => 32.00,
                'stock' => 20,
            ],

            // Platos a la Carta
            [
                'categoria_id' => $carta->id,
                'nombre' => 'Lomo Saltado Criollo con Papas Fritas y Arroz',
                'precio' => 30.00,
                'stock' => 25,
            ],
            [
                'categoria_id' => $carta->id,
                'nombre' => 'Arroz con Pato a la Chiclayana con Huancaína',
                'precio' => 34.00,
                'stock' => 15,
            ],
            [
                'categoria_id' => $carta->id,
                'nombre' => 'Churrasco a lo Pobre con Plátano y Huevo',
                'precio' => 29.00,
                'stock' => 20,
            ],

            // Entradas y Sopas
            [
                'categoria_id' => $entradas->id,
                'nombre' => 'Sopa Criolla de la Casa con Carne y Huevo',
                'precio' => 18.00,
                'stock' => 20,
            ],
            [
                'categoria_id' => $entradas->id,
                'nombre' => 'Porción de Tequeños con Crema Huancaína (8 un.)',
                'precio' => 16.00,
                'stock' => 30,
            ],
            [
                'categoria_id' => $entradas->id,
                'nombre' => 'Solterito de Queso Andino y Habas',
                'precio' => 15.00,
                'stock' => 25,
            ],

            // Bebidas y Refrescos
            [
                'categoria_id' => $bebidas->id,
                'nombre' => 'Chicha Morada Especial (Jarra 1 Litro)',
                'precio' => 12.00,
                'stock' => 40,
            ],
            [
                'categoria_id' => $bebidas->id,
                'nombre' => 'Mate de Coca Andino Caliente',
                'precio' => 5.00,
                'stock' => 50,
            ],
            [
                'categoria_id' => $bebidas->id,
                'nombre' => 'Gaseosa Inca Kola 500ml',
                'precio' => 6.00,
                'stock' => 60,
            ],
            [
                'categoria_id' => $bebidas->id,
                'nombre' => 'Cerveza Cusqueña Trigo 330ml',
                'precio' => 10.00,
                'stock' => 45,
            ],

            // Postres
            [
                'categoria_id' => $postres->id,
                'nombre' => 'Mazamorra Morada con Arroz con Leche',
                'precio' => 8.00,
                'stock' => 20,
            ],
            [
                'categoria_id' => $postres->id,
                'nombre' => 'Queso Andino Frito con Miel de Altura',
                'precio' => 10.00,
                'stock' => 15,
            ],
        ];

        foreach ($productos as $prod) {
            Producto::firstOrCreate(
                ['nombre' => $prod['nombre']],
                $prod
            );
        }
    }
}
