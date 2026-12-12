<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Models\NovedadLimpieza;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LimpiezaController extends Controller
{
    public function index()
    {
        // Mesas que requieren atención prioritaria (Limpieza o Mantenimiento)
        $mesasPendientes = Mesa::whereIn('estado', ['Limpieza', 'Mantenimiento'])->get();
        $todasLasMesas = Mesa::orderBy('numero')->get();

        // Novedades registradas recientemente
        $novedades = NovedadLimpieza::with(['user', 'mesa'])
            ->latest()
            ->take(15)
            ->get();

        return view('limpieza.index', compact('mesasPendientes', 'todasLasMesas', 'novedades'));
    }

    public function liberarMesa(Mesa $mesa)
    {
        $mesa->update(['estado' => 'Disponible']);

        // Registrar novedad de limpieza completada
        NovedadLimpieza::create([
            'user_id' => Auth::id(),
            'mesa_id' => $mesa->id,
            'tipo' => 'Desinfección de mesa',
            'descripcion' => "La {$mesa->numero} ha sido desinfectada, acondicionada y habilitada para nuevos comensales.",
            'resuelto' => true,
        ]);

        return back()->with('success', "La {$mesa->numero} ha sido limpiada y ahora está DISPONIBLE.");
    }

    public function registrarNovedad(Request $request)
    {
        $validated = $request->validate([
            'mesa_id' => ['nullable', 'exists:mesas,id'],
            'tipo' => ['required', 'string', 'max:100'],
            'descripcion' => ['required', 'string', 'max:500'],
        ], [
            'tipo.required' => 'El tipo de novedad u observación es obligatorio.',
            'descripcion.required' => 'Describa el acontecimiento o necesidad operativa.',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['resuelto'] = false;

        NovedadLimpieza::create($validated);

        return back()->with('success', 'Novedad operativa registrada correctamente en la bitácora.');
    }
}
