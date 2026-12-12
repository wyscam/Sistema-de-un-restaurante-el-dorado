<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CocinaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\LimpiezaController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistema de Información Restaurante El Dorado (Espinar - Cusco)
|--------------------------------------------------------------------------
*/

// Redirección de inicio
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->esAdmin()) return redirect()->route('dashboard');
        if ($user->esCajero()) return redirect()->route('ventas.index');
        if ($user->esMozo()) return redirect()->route('pedidos.index');
        if ($user->esCocina()) return redirect()->route('cocina.index');
        if ($user->esLimpieza()) return redirect()->route('limpieza.index');
    }
    return redirect()->route('login');
});

// Autenticación de Personal
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas por Autenticación
Route::middleware(['auth'])->group(function () {

    // Panel Principal (Dashboard) - Exclusivo Administrador
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('role:Administrador');

    // 1. MÓDULO DE USUARIOS Y ROLES (CRUD Administrador)
    Route::resource('usuarios', UsuarioController::class)
        ->middleware('role:Administrador');

    // 2. MÓDULO DE CATEGORÍAS Y PRODUCTOS (CRUD Administrador)
    Route::resource('categorias', CategoriaController::class)
        ->middleware('role:Administrador');

    Route::resource('productos', ProductoController::class)
        ->middleware('role:Administrador');

    // 3. MÓDULO DE INVENTARIO E INSUMOS (CRUD Administrador)
    Route::resource('insumos', InsumoController::class)
        ->middleware('role:Administrador');

    // 4. MÓDULO DE MESAS (Salón)
    Route::prefix('mesas')->name('mesas.')->group(function () {
        Route::get('/', [MesaController::class, 'index'])->name('index')->middleware('role:Administrador,Mozo,Limpieza');
        Route::get('/crear', [MesaController::class, 'create'])->name('create')->middleware('role:Administrador');
        Route::post('/', [MesaController::class, 'store'])->name('store')->middleware('role:Administrador');
        Route::get('/{mesa}/editar', [MesaController::class, 'edit'])->name('edit')->middleware('role:Administrador');
        Route::put('/{mesa}', [MesaController::class, 'update'])->name('update')->middleware('role:Administrador');
        Route::delete('/{mesa}', [MesaController::class, 'destroy'])->name('destroy')->middleware('role:Administrador');
        Route::patch('/{mesa}/estado', [MesaController::class, 'cambiarEstado'])->name('estado')->middleware('role:Administrador,Mozo,Limpieza');
    });

    // 5. MÓDULO DE PEDIDOS (Salón)
    Route::prefix('pedidos')->name('pedidos.')->group(function () {
        Route::get('/', [PedidoController::class, 'index'])->name('index')->middleware('role:Administrador,Mozo,Cajero');
        Route::get('/crear', [PedidoController::class, 'create'])->name('create')->middleware('role:Administrador,Mozo');
        Route::post('/', [PedidoController::class, 'store'])->name('store')->middleware('role:Administrador,Mozo');
        Route::get('/{pedido}', [PedidoController::class, 'show'])->name('show')->middleware('role:Administrador,Mozo,Cajero,Cocina');
        Route::post('/{pedido}/cancelar', [PedidoController::class, 'cancelar'])->name('cancelar')->middleware('role:Administrador,Mozo');
    });

    // 6. MÓDULO DE COCINA (Comandas en tiempo real)
    Route::prefix('cocina')->name('cocina.')->middleware('role:Administrador,Cocina')->group(function () {
        Route::get('/', [CocinaController::class, 'index'])->name('index');
        Route::patch('/pedidos/{pedido}/estado', [CocinaController::class, 'cambiarEstado'])->name('estado');
    });

    // 7. MÓDULO DE VENTAS Y BOLETAS (Cajero)
    Route::prefix('ventas')->name('ventas.')->middleware('role:Administrador,Cajero')->group(function () {
        Route::get('/', [VentaController::class, 'index'])->name('index');
        Route::get('/crear', [VentaController::class, 'create'])->name('create');
        Route::post('/', [VentaController::class, 'store'])->name('store');
        Route::get('/{venta}', [VentaController::class, 'show'])->name('show');
        Route::get('/{venta}/boleta', [VentaController::class, 'boleta'])->name('boleta');
    });

    // 8. MÓDULO DE REPORTES Y AUDITORÍA
    Route::prefix('reportes')->name('reportes.')->middleware('role:Administrador')->group(function () {
        Route::get('/', [ReporteController::class, 'index'])->name('index');
        Route::get('/imprimir', [ReporteController::class, 'imprimir'])->name('imprimir');
    });

    // 9. MÓDULO DE LIMPIEZA Y ÁREA OPERATIVA
    Route::prefix('limpieza')->name('limpieza.')->middleware('role:Administrador,Limpieza')->group(function () {
        Route::get('/', [LimpiezaController::class, 'index'])->name('index');
        Route::patch('/mesas/{mesa}/liberar', [LimpiezaController::class, 'liberarMesa'])->name('liberar');
        Route::post('/novedades', [LimpiezaController::class, 'registrarNovedad'])->name('novedad');
    });
});
