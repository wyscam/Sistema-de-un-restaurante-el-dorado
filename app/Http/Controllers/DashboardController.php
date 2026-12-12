<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today();

        // Métricas de ventas
        $ventasHoy = Venta::whereDate('fecha', $hoy)->sum('total');
        $cantidadVentasHoy = Venta::whereDate('fecha', $hoy)->count();

        // Métricas de pedidos
        $pedidosActivos = Pedido::whereIn('estado', ['Pendiente', 'En preparación', 'Listo'])->count();
        $pedidosHoy = Pedido::whereDate('created_at', $hoy)->count();

        // Mesas
        $mesasTotales = Mesa::count();
        $mesasDisponibles = Mesa::where('estado', 'Disponible')->count();
        $mesasOcupadas = Mesa::where('estado', 'Ocupada')->count();

        // Alertas de inventario
        $productosBajoStock = Producto::where('stock', '<=', 5)->get();
        $insumosCriticos = Insumo::whereColumn('stock', '<=', 'stock_minimo')->get();

        return view('dashboard', compact(
            'ventasHoy',
            'cantidadVentasHoy',
            'pedidosActivos',
            'pedidosHoy',
            'mesasTotales',
            'mesasDisponibles',
            'mesasOcupadas',
            'productosBajoStock',
            'insumosCriticos'
        ));
    }
}
