<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventarioStockTest extends TestCase
{
    use RefreshDatabase;

    protected User $cajero;
    protected Producto $producto;

    protected function setUp(): void
    {
        parent::setUp();

        $cajeroRol = Rol::firstOrCreate(['nombre' => 'Cajero'], ['descripcion' => 'Caja']);
        $this->cajero = User::factory()->create(['rol_id' => $cajeroRol->id]);

        $categoria = Categoria::create(['nombre' => 'Especialidades']);
        $this->producto = Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Caldo de Cordero Espinarense',
            'precio' => 22.00,
            'stock' => 3, // Solo 3 unidades en stock disponible
        ]);
    }

    public function test_rechaza_venta_cuando_la_cantidad_supera_el_stock_disponible(): void
    {
        $stockOriginal = $this->producto->stock; // 3

        // Intentar vender 5 unidades (supera el stock disponible de 3)
        $payload = [
            'metodo_pago' => 'Efectivo',
            'productos' => [
                [
                    'id' => $this->producto->id,
                    'cantidad' => 5, // Supera stock
                ]
            ]
        ];

        $response = $this->actingAs($this->cajero)->post('/ventas', $payload);

        // 1. Debe haber un error en la sesión por stock insuficiente
        $response->assertSessionHas('error');

        // 2. Transacción Rollback: No debe crearse ninguna venta
        $this->assertDatabaseEmpty('ventas');

        // 3. No debe emitirse ninguna boleta
        $this->assertDatabaseEmpty('boletas');

        // 4. No debe crearse ningún detalle de venta
        $this->assertDatabaseEmpty('detalle_ventas');

        // 5. El stock debe permanecer inalterado (estricta integridad)
        $this->assertEquals($stockOriginal, $this->producto->fresh()->stock);
    }

    public function test_rechaza_venta_si_un_producto_esta_agotado(): void
    {
        $this->producto->update(['stock' => 0]); // Agotado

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

        $response->assertSessionHas('error');
        $this->assertDatabaseEmpty('ventas');
        $this->assertEquals(0, $this->producto->fresh()->stock);
    }
}
