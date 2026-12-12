@extends('layouts.app')

@section('title', 'Productos y Carta - El Dorado')
@section('page_title', 'Catálogo de Platos, Bebidas y Stock')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/inventario.css') }}">
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <p class="text-muted small mb-0">Gestión de precios, disponibilidades y existencias para venta en salón y cocina.</p>
    </div>
    <a href="{{ route('productos.create') }}" class="btn btn-warning text-dark fw-bold rounded-pill shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Registrar Producto
    </a>
</div>

<!-- Filtros de Búsqueda -->
<div class="card card-custom p-3 mb-3">
    <form action="{{ route('productos.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre de plato o bebida..." value="{{ request('buscar') }}">
            </div>
        </div>
        <div class="col-md-4">
            <select name="categoria_id" class="form-select">
                <option value="">-- Todas las Categorías --</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-dark w-100"><i class="bi bi-filter"></i> Filtrar</button>
            @if(request('buscar') || request('categoria_id'))
                <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Tabla de Productos -->
<div class="card card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Producto</th>
                        <th>Categoría</th>
                        <th>Precio Unitario</th>
                        <th>Stock Actual</th>
                        <th>Estado de Stock</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $prod)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark d-block">{{ $prod->nombre }}</span>
                                <small class="text-muted">Cód. #{{ str_pad($prod->id, 4, '0', STR_PAD_LEFT) }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $prod->categoria->nombre }}</span>
                            </td>
                            <td class="fw-bold text-dark">S/ {{ number_format($prod->precio, 2) }}</td>
                            <td>
                                <span class="fw-bold fs-6 {{ $prod->stock <= 5 ? 'text-danger' : 'text-success' }}">
                                    {{ $prod->stock }} unidades
                                </span>
                            </td>
                            <td>
                                @if($prod->stock <= 0)
                                    <span class="badge bg-danger"><i class="bi bi-x-octagon"></i> Agotado</span>
                                @elseif($prod->stock <= 5)
                                    <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle"></i> Bajo Stock</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success"><i class="bi bi-check2-circle"></i> Disponible</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('productos.edit', $prod->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('productos.destroy', $prod->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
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
                            <td colspan="6" class="text-center py-4 text-muted">No se encontraron productos que coincidan con los criterios.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($productos->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $productos->links() }}
        </div>
    @endif
</div>
@endsection
