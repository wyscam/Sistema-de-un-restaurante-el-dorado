<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use Illuminate\Http\Request;

class InsumoController extends Controller
{
    public function index(Request $request)
    {
        $query = Insumo::query();

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        if ($request->boolean('alerta')) {
            $query->whereColumn('stock', '<=', 'stock_minimo');
        }

        $insumos = $query->orderBy('nombre')->paginate(12);

        return view('insumos.index', compact('insumos'));
    }

    public function create()
    {
        return view('insumos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:insumos,nombre'],
            'unidad' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'numeric', 'min:0'],
            'stock_minimo' => ['required', 'numeric', 'min:0'],
        ], [
            'nombre.required' => 'El nombre del insumo es obligatorio.',
            'nombre.unique' => 'Ya existe un insumo registrado con este nombre. Edítalo para actualizar su stock.',
            'unidad.required' => 'La unidad de medida es obligatoria (ej: Kg, Litros, Unidades).',
            'stock.required' => 'El stock actual es obligatorio.',
            'stock_minimo.required' => 'El stock mínimo de alerta es obligatorio.',
        ]);

        Insumo::create($validated);

        return redirect()->route('insumos.index')->with('success', 'Insumo registrado en el inventario exitosamente.');
    }

    public function edit(Insumo $insumo)
    {
        return view('insumos.edit', compact('insumo'));
    }

    public function update(Request $request, Insumo $insumo)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:insumos,nombre,' . $insumo->id],
            'unidad' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'numeric', 'min:0'],
            'stock_minimo' => ['required', 'numeric', 'min:0'],
        ], [
            'nombre.required' => 'El nombre del insumo es obligatorio.',
            'nombre.unique' => 'Ya existe otro insumo registrado con este nombre.',
            'unidad.required' => 'La unidad de medida es obligatoria (ej: Kg, Litros, Unidades).',
            'stock.required' => 'El stock actual es obligatorio.',
            'stock_minimo.required' => 'El stock mínimo de alerta es obligatorio.',
        ]);

        $insumo->update($validated);

        return redirect()->route('insumos.index')->with('success', 'Insumo actualizado exitosamente.');
    }

    public function destroy(Insumo $insumo)
    {
        $insumo->delete();
        return redirect()->route('insumos.index')->with('success', 'Insumo eliminado del inventario.');
    }
}
