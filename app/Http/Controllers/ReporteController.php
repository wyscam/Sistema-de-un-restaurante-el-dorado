<?php

namespace App\Http\Controllers;

use App\Models\DetalleVenta;
use App\Models\Pedido;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $fechaFin = $request->input('fecha_fin', Carbon::now()->format('Y-m-d'));

        // 1. Reporte de Ventas en el rango de fechas
        $ventasQuery = Venta::whereDate('fecha', '>=', $fechaInicio)
            ->whereDate('fecha', '<=', $fechaFin);

        $totalVendido = (clone $ventasQuery)->sum('total');
        $totalSubtotal = $totalVendido;
        $cantidadVentas = (clone $ventasQuery)->count();

        // Pedidos atendidos en el rango
        $pedidosAtendidos = Pedido::whereDate('created_at', '>=', $fechaInicio)
            ->whereDate('created_at', '<=', $fechaFin)
            ->count();

        // 2. Ranking de Productos Más Vendidos
        $productosMasVendidos = DetalleVenta::select(
                'producto_id',
                DB::raw('SUM(cantidad) as total_unidades'),
                DB::raw('SUM(subtotal) as total_recaudado')
            )
            ->whereHas('venta', function ($q) use ($fechaInicio, $fechaFin) {
                $q->whereDate('fecha', '>=', $fechaInicio)
                  ->whereDate('fecha', '<=', $fechaFin);
            })
            ->with('producto.categoria')
            ->groupBy('producto_id')
            ->orderByDesc('total_unidades')
            ->take(5)
            ->get();

        // Ventas por método de pago
        $ventasPorMetodo = Venta::select('metodo_pago', DB::raw('COUNT(*) as cantidad'), DB::raw('SUM(total) as total'))
            ->whereDate('fecha', '>=', $fechaInicio)
            ->whereDate('fecha', '<=', $fechaFin)
            ->groupBy('metodo_pago')
            ->get();

        return view('reportes.index', compact(
            'fechaInicio',
            'fechaFin',
            'totalVendido',
            'totalSubtotal',
            'cantidadVentas',
            'pedidosAtendidos',
            'productosMasVendidos',
            'ventasPorMetodo'
        ));
    }

    public function imprimir(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $fechaFin = $request->input('fecha_fin', Carbon::now()->format('Y-m-d'));

        $ventas = Venta::with(['user', 'boleta', 'detalles.producto'])
            ->whereDate('fecha', '>=', $fechaInicio)
            ->whereDate('fecha', '<=', $fechaFin)
            ->latest('fecha')
            ->get();

        $totalVendido = $ventas->sum('total');
        $totalSubtotal = $totalVendido;
        $cantidadVentas = $ventas->count();

        $productosMasVendidos = DetalleVenta::select(
                'producto_id',
                DB::raw('SUM(cantidad) as total_unidades'),
                DB::raw('SUM(subtotal) as total_recaudado')
            )
            ->whereHas('venta', function ($q) use ($fechaInicio, $fechaFin) {
                $q->whereDate('fecha', '>=', $fechaInicio)
                  ->whereDate('fecha', '<=', $fechaFin);
            })
            ->with('producto')
            ->groupBy('producto_id')
            ->orderByDesc('total_unidades')
            ->take(10)
            ->get();

        return view('reportes.imprimir', compact(
            'fechaInicio',
            'fechaFin',
            'ventas',
            'totalVendido',
            'totalSubtotal',
            'cantidadVentas',
            'productosMasVendidos'
        ));
    }
}
