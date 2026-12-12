@extends('layouts.app')

@section('title', 'Insumos e Inventario - El Dorado')
@section('page_title', 'Control de Insumos y Materias Primas')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/inventario.css') }}">
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <p class="text-muted small mb-0">Gestión de insumos de cocina, unidades de medida y alertas de abastecimiento mínimo.</p>
    </div>
    <a href="{{ route('insumos.create') }}" class="btn btn-warning text-dark fw-bold rounded-pill shadow-sm">
        <i class="bi bi-basket-fill me-1"></i> Registrar Insumo
    </a>
</div>

<!-- Filtros de Insumos -->
<div class="card card-custom p-3 mb-3">
    <form action="{{ route('insumos.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-7">
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="buscar" class="form-control" placeholder="Buscar insumo (papa, carne, trucha, aceite...)" value="{{ request('buscar') }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-check form-switch pt-1">
                <input class="form-check-input" type="checkbox" name="alerta" value="1" id="checkAlerta" {{ request('alerta') ? 'checked' : '' }} onchange="this.form.submit()">
                <label class="form-check-label small fw-semibold text-danger" for="checkAlerta">Solo alertas críticas</label>
            </div>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark w-100"><i class="bi bi-filter"></i> Buscar</button>
            @if(request('buscar') || request('alerta'))
                <a href="{{ route('insumos.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Listado de Insumos -->
<div class="card card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Insumo</th>
                        <th>Unidad de Medida</th>
                        <th>Stock Actual</th>
                        <th>Stock Mínimo</th>
                        <th>Condición de Almacén</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($insumos as $insumo)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark d-block">{{ $insumo->nombre }}</span>
                                <small class="text-muted">Cód. INS-{{ str_pad($insumo->id, 4, '0', STR_PAD_LEFT) }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border px-3 py-1">{{ $insumo->unidad }}</span>
                            </td>
                            <td>
                                <span class="fw-bold fs-6 {{ $insumo->isStockCritico() ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($insumo->stock, 2) }} {{ $insumo->unidad }}
                                </span>
                            </td>
                            <td class="text-muted fw-semibold">
                                {{ number_format($insumo->stock_minimo, 2) }} {{ $insumo->unidad }}
                            </td>
                            <td>
                                @if($insumo->stock <= 0)
                                    <span class="badge bg-danger"><i class="bi bi-x-circle-fill"></i> Desabastecido</span>
                                @elseif($insumo->isStockCritico())
                                    <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle-fill"></i> Reabastecer Urgente</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success"><i class="bi bi-check-circle-fill"></i> Abastecido</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('insumos.edit', $insumo->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('insumos.destroy', $insumo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar este insumo?');">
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
                            <td colspan="6" class="text-center py-4 text-muted">No se registraron insumos coincidentes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($insumos->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $insumos->links() }}
        </div>
    @endif
</div>
@endsection
