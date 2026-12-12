<?php

namespace Tests\Feature;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Crear roles del sistema
        Rol::firstOrCreate(['nombre' => 'Administrador'], ['descripcion' => 'Admin']);
        Rol::firstOrCreate(['nombre' => 'Cajero'], ['descripcion' => 'Caja']);
        Rol::firstOrCreate(['nombre' => 'Mozo'], ['descripcion' => 'Salón']);
        Rol::firstOrCreate(['nombre' => 'Cocina'], ['descripcion' => 'Cocina']);
        Rol::firstOrCreate(['nombre' => 'Limpieza'], ['descripcion' => 'Limpieza']);
    }

    public function test_invitado_es_redirigido_al_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_mozo_no_puede_acceder_al_modulo_de_usuarios(): void
    {
        $mozoRol = Rol::where('nombre', 'Mozo')->first();
        $mozo = User::factory()->create(['rol_id' => $mozoRol->id]);

        $response = $this->actingAs($mozo)->get('/usuarios');
        $response->assertStatus(403);
    }

    public function test_cajero_no_puede_acceder_al_modulo_de_usuarios(): void
    {
        $cajeroRol = Rol::where('nombre', 'Cajero')->first();
        $cajero = User::factory()->create(['rol_id' => $cajeroRol->id]);

        $response = $this->actingAs($cajero)->get('/usuarios');
        $response->assertStatus(403);
    }

    public function test_cocina_no_puede_acceder_al_registro_de_ventas(): void
    {
        $cocinaRol = Rol::where('nombre', 'Cocina')->first();
        $cocinero = User::factory()->create(['rol_id' => $cocinaRol->id]);

        $response = $this->actingAs($cocinero)->get('/ventas/crear');
        $response->assertStatus(403);
    }

    public function test_limpieza_no_puede_acceder_al_modulo_de_reportes(): void
    {
        $limpiezaRol = Rol::where('nombre', 'Limpieza')->first();
        $personal = User::factory()->create(['rol_id' => $limpiezaRol->id]);

        $response = $this->actingAs($personal)->get('/reportes');
        $response->assertStatus(403);
    }

    public function test_administrador_tiene_acceso_total(): void
    {
        $adminRol = Rol::where('nombre', 'Administrador')->first();
        $admin = User::factory()->create(['rol_id' => $adminRol->id]);

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewMissing('ultimosPedidos');
        $response->assertViewMissing('ultimasVentas');
        $response->assertViewHas('ventasHoy');
        $response->assertViewHas('productosBajoStock');

        $responseUsers = $this->actingAs($admin)->get('/usuarios');
        $responseUsers->assertStatus(200);

        $responseReportes = $this->actingAs($admin)->get('/reportes');
        $responseReportes->assertStatus(200);
        $responseReportes->assertViewHas('totalSubtotal');
        $responseReportes->assertViewHas('totalVendido');
        $responseReportes->assertViewMissing('totalIgv');

        $responseReportesImprimir = $this->actingAs($admin)->get('/reportes/imprimir');
        $responseReportesImprimir->assertStatus(200);
        $responseReportesImprimir->assertViewHas('totalSubtotal');
        $responseReportesImprimir->assertViewHas('totalVendido');
    }
}
