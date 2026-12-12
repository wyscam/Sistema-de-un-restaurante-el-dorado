<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class CocinaController extends Controller
{
    public function index(Request $request)
    {
        $pedidos = Pedido::with(['mesa', 'user', 'detalles.producto'])
            ->whereIn('estado', ['Pendiente', 'En preparación', 'Listo'])
            ->orderByRaw("FIELD(estado, 'Pendiente', 'En preparación', 'Listo')")
            ->oldest()
            ->get();

        $pendientesCount = $pedidos->where('estado', 'Pendiente')->count();
        $enPreparacionCount = $pedidos->where('estado', 'En preparación')->count();
        $listosCount = $pedidos->where('estado', 'Listo')->count();

        return view('cocina.index', compact('pedidos', 'pendientesCount', 'enPreparacionCount', 'listosCount'));
    }

    public function cambiarEstado(Request $request, Pedido $pedido)
    {
        $request->validate([
            'estado' => ['required', 'in:Pendiente,En preparación,Listo,Entregado'],
        ]);

        $nuevoEstado = $request->estado;
        $pedido->update(['estado' => $nuevoEstado]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Comanda #{$pedido->id} actualizada a '{$nuevoEstado}'.",
                'estado' => $nuevoEstado
            ]);
        }

        return back()->with('success', "Comanda #{$pedido->id} actualizada al estado: '{$nuevoEstado}'.");
    }
}
