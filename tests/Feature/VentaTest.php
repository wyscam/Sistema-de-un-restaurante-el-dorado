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

class VentaTest extends TestCase
{
    use RefreshDatabase;

    protected User $cajero;
    protected Mesa $mesa;
    protected Producto $producto;
    protected Pedido $pedido;

    protected function setUp(): void
    {
        parent::setUp();

        $cajeroRol = Rol::firstOrCreate(['nombre' => 'Cajero'], ['descripcion' => 'Caja']);
        $mozoRol = Rol::firstOrCreate(['nombre' => 'Mozo'], ['descripcion' => 'Salón']);

        $this->cajero = User::factory()->create(['rol_id' => $cajeroRol->id]);
        $mozo = User::factory()->create(['rol_id' => $mozoRol->id]);

        $this->mesa = Mesa::create([
            'numero' => 'Mesa 3',
            'capacidad' => 4,
            'estado' => 'Ocupada',
        ]);

        $categoria = Categoria::create(['nombre' => 'Platos Fuertes']);
        $this->producto = Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Trucha Frita Especial',
            'precio' => 28.00,
            'stock' => 10,
        ]);

        $this->pedido = Pedido::create([
            'user_id' => $mozo->id,
            'mesa_id' => $this->mesa->id,
            'tipo' => 'Salón',
            'estado' => 'Listo',
            'total' => 56.00,
        ]);

        $this->pedido->detalles()->create([
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
            'precio' => 28.00,
            'subtotal' => 56.00,
        ]);
    }

    public function test_cajero_procesa_venta_y_emite_boleta_correctamente(): void
    {
        $payload = [
            'pedido_id' => $this->pedido->id,
            'metodo_pago' => 'Efectivo',
            'productos' => [
                [
                    'id' => $this->producto->id,
                    'cantidad' => 2,
                ]
            ]
        ];

        $stockInicial = $this->producto->stock; // 10

        $response = $this->actingAs($this->cajero)->post('/ventas', $payload);

        $response->assertSessionHasNoErrors();

        // 1. Verificar creación de la venta
        $this->assertDatabaseHas('ventas', [
            'user_id' => $this->cajero->id,
            'pedido_id' => $this->pedido->id,
            'subtotal' => 56.00,
            'igv' => 0,
            'total' => 56.00,
            'metodo_pago' => 'Efectivo',
        ]);

        // 2. Verificar emisión automática de la Boleta con serie B001
        $this->assertDatabaseHas('boletas', [
            'serie' => 'B001',
            'numero' => '000001',
        ]);

        // 3. Verificar descuento atómico del stock (10 - 2 = 8)
        $this->assertEquals($stockInicial - 2, $this->producto->fresh()->stock);

        // 4. Verificar que el pedido pasa a estado Cobrado
        $this->assertDatabaseHas('pedidos', [
            'id' => $this->pedido->id,
            'estado' => 'Cobrado',
        ]);

        // 5. Verificar que la mesa pasa a estado Limpieza
        $this->assertDatabaseHas('mesas', [
            'id' => $this->mesa->id,
            'estado' => 'Limpieza',
        ]);
    }

    public function test_vista_caja_recibe_catalogo_de_productos(): void
    {
        $response = $this->actingAs($this->cajero)->get('/ventas/crear');
        $response->assertStatus(200);
        $response->assertViewHas('productos');
    }

    public function test_venta_directa_sin_pedido_con_igv_cero_y_subtotal_igual_a_total(): void
    {
        $payload = [
            'metodo_pago' => 'Tarjeta',
            'productos' => [
                [
                    'id' => $this->producto->id,
                    'cantidad' => 1,
                ]
            ]
        ];

        $response = $this->actingAs($this->cajero)->post('/ventas', $payload);
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ventas', [
            'pedido_id' => null,
            'subtotal' => 28.00,
            'igv' => 0.00,
            'total' => 28.00,
            'metodo_pago' => 'Tarjeta',
        ]);
    }
}
