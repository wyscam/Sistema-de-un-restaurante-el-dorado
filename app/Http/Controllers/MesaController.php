<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::with(['pedidos' => function ($q) {
            $q->whereIn('estado', ['Pendiente', 'En preparación', 'Listo'])->latest();
        }])->orderByRaw('CAST(SUBSTRING(numero, 5) AS UNSIGNED) ASC')->get();

        return view('mesas.index', compact('mesas'));
    }

    public function create()
    {
        return view('mesas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => ['required', 'string', 'max:50', 'unique:mesas'],
            'capacidad' => ['required', 'integer', 'min:1'],
            'estado' => ['required', 'in:Disponible,Ocupada,Mantenimiento,Limpieza'],
        ], [
            'numero.required' => 'El número o identificador de mesa es obligatorio.',
            'numero.unique' => 'Ya existe una mesa con esa denominación.',
            'capacidad.required' => 'La capacidad de personas es obligatoria.',
        ]);

        Mesa::create($validated);

        return redirect()->route('mesas.index')->with('success', 'Mesa agregada al salón correctamente.');
    }

    public function edit(Mesa $mesa)
    {
        return view('mesas.edit', compact('mesa'));
    }

    public function update(Request $request, Mesa $mesa)
    {
        $validated = $request->validate([
            'numero' => ['required', 'string', 'max:50', 'unique:mesas,numero,' . $mesa->id],
            'capacidad' => ['required', 'integer', 'min:1'],
            'estado' => ['required', 'in:Disponible,Ocupada,Mantenimiento,Limpieza'],
        ]);

        $mesa->update($validated);

        return redirect()->route('mesas.index')->with('success', 'Mesa actualizada correctamente.');
    }

    public function cambiarEstado(Request $request, Mesa $mesa)
    {
        $request->validate([
            'estado' => ['required', 'in:Disponible,Ocupada,Mantenimiento,Limpieza'],
        ]);

        $mesa->update(['estado' => $request->estado]);

        return back()->with('success', "Estado de la {$mesa->numero} actualizado a {$request->estado}.");
    }

    public function destroy(Mesa $mesa)
    {
        if ($mesa->pedidos()->whereIn('estado', ['Pendiente', 'En preparación', 'Listo'])->exists()) {
            return back()->with('error', 'No se puede eliminar la mesa porque tiene pedidos en curso.');
        }

        $mesa->delete();

        return redirect()->route('mesas.index')->with('success', 'Mesa eliminada del plano de salón.');
    }
}
