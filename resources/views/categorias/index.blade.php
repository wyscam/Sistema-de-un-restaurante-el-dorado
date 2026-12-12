@extends('layouts.app')

@section('title', 'Categorías - El Dorado')
@section('page_title', 'Categorías del Menú')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/inventario.css') }}">
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0">Organización y clasificación de la carta gastronómica del restaurante.</p>
    <a href="{{ route('categorias.create') }}" class="btn btn-warning text-dark fw-bold rounded-pill shadow-sm">
        <i class="bi bi-folder-plus me-1"></i> Nueva Categoría
    </a>
</div>

<div class="card card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nombre de Categoría</th>
                        <th>Descripción</th>
                        <th>Productos Asociados</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categorias as $cat)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">
                                <i class="bi bi-tag-fill text-warning me-2"></i>{{ $cat->nombre }}
                            </td>
                            <td class="text-muted">{{ $cat->descripcion ?: 'Sin descripción adicional' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $cat->productos_count }} platos/bebidas</span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('categorias.edit', $cat->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('categorias.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar esta categoría?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No existen categorías registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($categorias->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $categorias->links() }}
        </div>
    @endif
</div>
@endsection
