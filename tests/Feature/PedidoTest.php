<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoTest extends TestCase
{
    use RefreshDatabase;

    protected User $mozo;
    protected Mesa $mesa;
    protected Producto $producto1;
    protected Producto $producto2;

    protected function setUp(): void
    {
        parent::setUp();

        $mozoRol = Rol::firstOrCreate(['nombre' => 'Mozo'], ['descripcion' => 'Salón']);
        $this->mozo = User::factory()->create(['rol_id' => $mozoRol->id]);

        $this->mesa = Mesa::create([
            'numero' => 'Mesa 1',
            'capacidad' => 4,
            'estado' => 'Disponible',
        ]);

        $categoria = Categoria::create([
            'nombre' => 'Platos Típicos',
            'descripcion' => 'Tradicionales de Espinar'
        ]);

        $this->producto1 = Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Cuy Chactado',
            'precio' => 38.00,
            'stock' => 15,
        ]);

        $this->producto2 = Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Chicha Morada (Jarra)',
            'precio' => 12.00,
            'stock' => 20,
        ]);
    }

    public function test_mozo_puede_registrar_un_pedido_correctamente(): void
    {
        $payload = [
            'tipo' => 'Salón',
            'mesa_id' => $this->mesa->id,
            'observaciones' => 'Sin hielo para la chicha',
            'productos' => [
                [
                    'id' => $this->producto1->id,
                    'cantidad' => 2,
                    'notas' => 'Bien dorado',
                ],
                [
                    'id' => $this->producto2->id,
                    'cantidad' => 1,
                    'notas' => null,
                ]
            ]
        ];

        $response = $this->actingAs($this->mozo)->post('/pedidos', $payload);

        $response->assertSessionHasNoErrors();

        // Verificar creación del pedido con estado Pendiente
        $this->assertDatabaseHas('pedidos', [
            'user_id' => $this->mozo->id,
            'mesa_id' => $this->mesa->id,
            'tipo' => 'Salón',
            'estado' => 'Pendiente',
            'total' => 88.00, // (38 * 2) + (12 * 1)
        ]);

        // Verificar que la mesa pasa a estado Ocupada
        $this->assertDatabaseHas('mesas', [
            'id' => $this->mesa->id,
            'estado' => 'Ocupada',
        ]);

        // Verificar detalles de pedido
        $this->assertDatabaseHas('detalle_pedidos', [
            'producto_id' => $this->producto1->id,
            'cantidad' => 2,
            'precio' => 38.00,
            'subtotal' => 76.00,
        ]);

        $this->assertDatabaseHas('detalle_pedidos', [
            'producto_id' => $this->producto2->id,
            'cantidad' => 1,
            'precio' => 12.00,
            'subtotal' => 12.00,
        ]);
    }

    public function test_cocina_puede_actualizar_estado_de_la_comanda(): void
    {
        $cocinaRol = Rol::firstOrCreate(['nombre' => 'Cocina'], ['descripcion' => 'Cocina']);
        $cocinero = User::factory()->create(['rol_id' => $cocinaRol->id]);

        $pedido = Pedido::create([
            'user_id' => $this->mozo->id,
            'mesa_id' => $this->mesa->id,
            'tipo' => 'Salón',
            'estado' => 'Pendiente',
            'total' => 38.00,
        ]);

        // Transición a "En preparación"
        $response1 = $this->actingAs($cocinero)->patch("/cocina/pedidos/{$pedido->id}/estado", [
            'estado' => 'En preparación'
        ]);
        $response1->assertSessionHasNoErrors();
        $this->assertDatabaseHas('pedidos', ['id' => $pedido->id, 'estado' => 'En preparación']);

        // Transición a "Listo"
        $response2 = $this->actingAs($cocinero)->patch("/cocina/pedidos/{$pedido->id}/estado", [
            'estado' => 'Listo'
        ]);
        $response2->assertSessionHasNoErrors();
        $this->assertDatabaseHas('pedidos', ['id' => $pedido->id, 'estado' => 'Listo']);
    }

    public function test_pedido_rechaza_tipo_delivery(): void
    {
        $payload = [
            'tipo' => 'Delivery',
            'observaciones' => 'Entrega a domicilio',
            'productos' => [
                [
                    'id' => $this->producto1->id,
                    'cantidad' => 1,
                ]
            ]
        ];

        $response = $this->actingAs($this->mozo)->post('/pedidos', $payload);
        $response->assertSessionHasErrors('tipo');
        $this->assertDatabaseMissing('pedidos', ['tipo' => 'Delivery']);
    }

    public function test_mozo_puede_registrar_pedido_para_llevar_sin_mesa(): void
    {
        $payload = [
            'tipo' => 'Llevar',
            'observaciones' => 'Para llevar',
            'productos' => [
                [
                    'id' => $this->producto1->id,
                    'cantidad' => 1,
                ]
            ]
        ];

        $response = $this->actingAs($this->mozo)->post('/pedidos', $payload);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('pedidos', [
            'tipo' => 'Llevar',
            'mesa_id' => null,
            'total' => 38.00,
        ]);
    }
}
