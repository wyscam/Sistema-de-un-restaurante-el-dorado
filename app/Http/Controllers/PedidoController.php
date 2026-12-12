<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pedido::with(['mesa', 'user', 'detalles.producto']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        $pedidos = $query->latest()->paginate(10);

        return view('pedidos.index', compact('pedidos'));
    }

    public function create(Request $request)
    {
        $mesaIdSeleccionada = $request->query('mesa_id');
        $mesas = Mesa::where('estado', 'Disponible')
            ->orWhere('id', $mesaIdSeleccionada)
            ->get();

        $categorias = Categoria::with(['productos' => function ($q) {
            $q->where('stock', '>', 0);
        }])->get();

        return view('pedidos.create', compact('mesas', 'categorias', 'mesaIdSeleccionada'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => ['required', 'in:Salón,Llevar'],
            'mesa_id' => ['required_if:tipo,Salón', 'nullable', 'exists:mesas,id'],
            'observaciones' => ['nullable', 'string', 'max:500'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.id' => ['required', 'exists:productos,id'],
            'productos.*.cantidad' => ['required', 'integer', 'min:1'],
            'productos.*.notas' => ['nullable', 'string', 'max:255'],
        ], [
            'productos.required' => 'Debe agregar al menos un producto a la comanda.',
            'mesa_id.required_if' => 'Debe seleccionar una mesa para pedidos en Salón.',
        ]);

        return DB::transaction(function () use ($request) {
            // Verificar disponibilidad de mesa si es salón
            if ($request->tipo === 'Salón' && $request->filled('mesa_id')) {
                $mesa = Mesa::findOrFail($request->mesa_id);
                if ($mesa->estado === 'Ocupada') {
                    // Validar si la mesa ya tiene un pedido activo
                    $pedidoActivo = $mesa->pedidos()->whereIn('estado', ['Pendiente', 'En preparación', 'Listo'])->first();
                    if ($pedidoActivo) {
                        return back()->with('error', "La {$mesa->numero} ya se encuentra ocupada con una orden en atención.")->withInput();
                    }
                }
            }

            // Calcular total y validar stock preliminar
            $totalCalculado = 0;
            $detallesParaCrear = [];

            foreach ($request->productos as $item) {
                $producto = Producto::findOrFail($item['id']);

                if ($producto->stock < $item['cantidad']) {
                    return back()->with('error', "Stock insuficiente para '{$producto->nombre}'. Stock disponible: {$producto->stock}, solicitados: {$item['cantidad']}.")->withInput();
                }

                $subtotal = $producto->precio * $item['cantidad'];
                $totalCalculado += $subtotal;

                $detallesParaCrear[] = [
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio' => $producto->precio,
                    'subtotal' => $subtotal,
                    'notas' => $item['notas'] ?? null,
                ];
            }

            // Crear el Pedido
            $pedido = Pedido::create([
                'user_id' => Auth::id(),
                'mesa_id' => $request->tipo === 'Salón' ? $request->mesa_id : null,
                'tipo' => $request->tipo,
                'estado' => 'Pendiente',
                'total' => $totalCalculado,
                'observaciones' => $request->observaciones,
            ]);

            // Guardar detalles
            foreach ($detallesParaCrear as $detalle) {
                $pedido->detalles()->create($detalle);
            }

            // Actualizar estado de la mesa a 'Ocupada'
            if ($request->tipo === 'Salón' && $request->filled('mesa_id')) {
                Mesa::where('id', $request->mesa_id)->update(['estado' => 'Ocupada']);
            }

            return redirect()->route('pedidos.show', $pedido->id)
                ->with('success', "Pedido #{$pedido->id} registrado correctamente y enviado a cocina.");
        });
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['mesa', 'user', 'detalles.producto', 'venta.boleta']);
        return view('pedidos.show', compact('pedido'));
    }

    public function cancelar(Pedido $pedido)
    {
        if (in_array($pedido->estado, ['Entregado', 'Cobrado'])) {
            return back()->with('error', 'No se puede cancelar un pedido que ya ha sido entregado o cobrado.');
        }

        DB::transaction(function () use ($pedido) {
            $pedido->update(['estado' => 'Cancelado']);

            if ($pedido->mesa_id) {
                $mesa = Mesa::find($pedido->mesa_id);
                if ($mesa) {
                    $mesa->update(['estado' => 'Disponible']);
                }
            }
        });

        return redirect()->route('pedidos.index')->with('success', "Pedido #{$pedido->id} cancelado correctamente.");
    }
}
