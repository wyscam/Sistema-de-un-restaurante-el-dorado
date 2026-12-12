<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with('categoria');

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        $productos = $query->orderBy('nombre')->paginate(12);
        $categorias = Categoria::all();

        return view('productos.index', compact('productos', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nombre' => ['required', 'string', 'max:255', 'unique:productos,nombre'],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ], [
            'categoria_id.required' => 'La categoría es obligatoria.',
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.unique' => 'Ya existe un producto registrado con este nombre. Edítalo para actualizar su stock o precio.',
            'precio.required' => 'El precio del producto es obligatorio.',
            'precio.min' => 'El precio debe ser un valor positivo.',
            'stock.required' => 'El stock inicial es obligatorio.',
            'stock.min' => 'El stock no puede ser negativo.',
        ]);

        Producto::create($validated);

        return redirect()->route('productos.index')->with('success', 'Producto registrado exitosamente.');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();
        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nombre' => ['required', 'string', 'max:255', 'unique:productos,nombre,' . $producto->id],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ], [
            'categoria_id.required' => 'La categoría es obligatoria.',
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.unique' => 'Ya existe otro producto registrado con este nombre.',
            'precio.required' => 'El precio del producto es obligatorio.',
            'precio.min' => 'El precio debe ser un valor positivo.',
            'stock.required' => 'El stock inicial es obligatorio.',
            'stock.min' => 'El stock no puede ser negativo.',
        ]);

        $producto->update($validated);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->detallePedidos()->count() > 0 || $producto->detalleVentas()->count() > 0) {
            return back()->with('error', 'No se puede eliminar el producto porque tiene movimientos o ventas registradas en el historial.');
        }

        $producto->delete();

        return redirect()->route('productos.index')->with('success', 'Producto eliminado exitosamente.');
    }
}
