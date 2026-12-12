<?php

namespace App\Http\Controllers;

use App\Models\Boleta;
use App\Models\DetalleVenta;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Venta;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $query = Venta::with(['user', 'pedido.mesa', 'boleta', 'detalles.producto']);

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha', '<=', $request->fecha_fin);
        }

        if ($request->filled('buscar')) {
            $busqueda = $request->buscar;
            $query->where(function ($q) use ($busqueda) {
                $q->whereHas('boleta', function ($b) use ($busqueda) {
                    $b->where('numero', 'like', "%{$busqueda}%")
                      ->orWhere('serie', 'like', "%{$busqueda}%");
                })->orWhereHas('user', function ($u) use ($busqueda) {
                    $u->where('name', 'like', "%{$busqueda}%");
                });
            });
        }

        $ventas = $query->latest('fecha')->paginate(10);

        return view('ventas.index', compact('ventas'));
    }

    public function create(Request $request)
    {
        $pedidoId = $request->query('pedido_id');
        $pedido = null;

        if ($pedidoId) {
            $pedido = Pedido::with(['mesa', 'detalles.producto'])->findOrFail($pedidoId);
        }

        // Pedidos listos o entregados pendientes de pago
        $pedidosPendientesPago = Pedido::with(['mesa', 'detalles.producto'])
            ->whereIn('estado', ['Listo', 'Entregado', 'En preparación'])
            ->whereDoesntHave('venta')
            ->latest()
            ->get();

        $productos = Producto::where('stock', '>', 0)
            ->orderBy('nombre')
            ->get();

        return view('ventas.create', compact('pedido', 'pedidosPendientesPago', 'productos'));
    }

    /**
     * Procesa la venta y emite la boleta dentro de una transacción atómica estricta.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pedido_id' => ['nullable', 'exists:pedidos,id'],
            'metodo_pago' => ['required', 'in:Efectivo,Tarjeta,Yape/Plin'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.id' => ['required', 'exists:productos,id'],
            'productos.*.cantidad' => ['required', 'integer', 'min:1'],
        ], [
            'productos.required' => 'Debe haber al menos un producto a facturar.',
            'metodo_pago.required' => 'Seleccione el medio de pago.',
        ]);

        try {
            $venta = DB::transaction(function () use ($request) {
                
$pedido = null;

if ($request->filled('pedido_id')) {
    $pedido = Pedido::query()
        ->lockForUpdate()
        ->findOrFail($request->input('pedido_id'));

    if ($pedido->estado === 'Cobrado' || $pedido->venta()->exists()) {
        throw new \RuntimeException(
            'Este pedido ya fue cobrado; no se puede emitir otra boleta.'
        );
    }
}
                $itemsParaVenta = [];
                $totalGeneral = 0;

                // 1. VALIDACIÓN ESTRICTA DE INVENTARIO CON BLOQUEO PESIMISTA (lockForUpdate)
                foreach ($request->productos as $item) {
                    $producto = Producto::lockForUpdate()->find($item['id']);

                    if (!$producto) {
                        throw new Exception("El producto con ID {$item['id']} no fue encontrado.");
                    }

                    $cantidadSolicitada = (int) $item['cantidad'];

                    // Validación crítica de stock
                    if ($producto->stock < $cantidadSolicitada) {
                        throw new Exception("Stock insuficiente para el producto '{$producto->nombre}'. Stock disponible: {$producto->stock}, Cantidad solicitada: {$cantidadSolicitada}. La venta ha sido rechazada para proteger el inventario.");
                    }

                    $subtotalItem = round($producto->precio * $cantidadSolicitada, 2);
                    $totalGeneral += $subtotalItem;

                    $itemsParaVenta[] = [
                        'producto' => $producto,
                        'cantidad' => $cantidadSolicitada,
                        'precio' => $producto->precio,
                        'subtotal' => $subtotalItem,
                    ];
                }

                // 2. Registrar el importe de los productos como subtotal y total.
                $totalFinal = round($totalGeneral, 2);

                // 3. REGISTRAR LA VENTA
                $venta = Venta::create([
                    'user_id' => Auth::id(),
                    'pedido_id' => $request->pedido_id ?: null,
                    'subtotal' => $totalFinal,
                    'igv' => 0,
                    'total' => $totalFinal,
                    'fecha' => Carbon::now(),
                    'metodo_pago' => $request->metodo_pago,
                ]);

                // 4. REGISTRAR DETALLES Y DESCONTAR STOCK ATÓMICAMENTE
                foreach ($itemsParaVenta as $item) {
                    DetalleVenta::create([
                        'venta_id' => $venta->id,
                        'producto_id' => $item['producto']->id,
                        'cantidad' => $item['cantidad'],
                        'precio' => $item['precio'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    // Descuento automático de inventario
                    $item['producto']->decrement('stock', $item['cantidad']);
                }

                // 5. GENERAR BOLETA CON CORRELATIVO SECUENCIAL (B001-XXXXXX)
                $serie = 'B001';
                $ultimoNumero = Boleta::where('serie', $serie)->max('numero');
                $nuevoNumero = $ultimoNumero ? ((int) $ultimoNumero + 1) : 1;
                $numeroFormateado = str_pad($nuevoNumero, 6, '0', STR_PAD_LEFT);

                Boleta::create([
                    'venta_id' => $venta->id,
                    'serie' => $serie,
                    'numero' => $numeroFormateado,
                    'fecha' => Carbon::now(),
                ]);

                // 6. ACTUALIZAR ESTADO DEL PEDIDO Y LIBERAR MESA SI APLICA
                if ($request->filled('pedido_id')) {
                    $pedido = Pedido::find($request->pedido_id);
                    if ($pedido) {
                        $pedido->update(['estado' => 'Cobrado']);

                        if ($pedido->mesa_id) {
                            $mesa = Mesa::find($pedido->mesa_id);
                            if ($mesa) {
                                // Pasa a estado Limpieza para que el personal operativo la desinfecte
                                $mesa->update(['estado' => 'Limpieza']);
                            }
                        }
                    }
                }

                return $venta;
            });

            return redirect()->route('ventas.boleta', $venta->id)
                ->with('success', "Venta #{$venta->id} procesada exitosamente. Boleta {$venta->boleta->numero_completo} emitida y stock actualizado.");

        } catch (Exception $e) {
            // El rollback se ejecuta automáticamente si ocurre una excepción dentro de DB::transaction
            return back()
                ->withInput()
                ->with('error', "Error en la transacción: " . $e->getMessage());
        }
    }

    public function show(Venta $venta)
    {
        $venta->load(['user', 'pedido.mesa', 'boleta', 'detalles.producto.categoria']);
        return view('ventas.show', compact('venta'));
    }

    public function boleta(Venta $venta)
    {
        $venta->load(['user', 'pedido.mesa', 'boleta', 'detalles.producto']);
        return view('ventas.boleta', compact('venta'));
    }
}
