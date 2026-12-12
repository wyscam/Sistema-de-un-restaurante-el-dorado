@extends('layouts.app')

@section('title', 'Ventas y Boletas - El Dorado')
@section('page_title', 'Registro de Ventas y Comprobantes Emitidos')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/ventas-boleta.css') }}">
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <p class="text-muted small mb-0">Gestión de cobranzas, arqueo de caja y emisión de Boletas de Venta Electrónicas (Serie B001).</p>
    </div>
    @if(Auth::user()->esCajero() || Auth::user()->esAdmin())
        <a href="{{ route('ventas.create') }}" class="btn btn-warning text-dark fw-bold rounded-pill shadow-sm">
            <i class="bi bi-cash-stack me-1"></i> Nueva Venta / Cobrar
        </a>
    @endif
</div>

<!-- Filtros de Ventas -->
<div class="card card-custom p-3 mb-3">
    <form action="{{ route('ventas.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Fecha Desde</label>
            <input type="date" name="fecha_inicio" class="form-control form-control-sm" value="{{ request('fecha_inicio') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Fecha Hasta</label>
            <input type="date" name="fecha_fin" class="form-control form-control-sm" value="{{ request('fecha_fin') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Buscar por Boleta o Cajero</label>
            <input type="text" name="buscar" class="form-control form-control-sm" placeholder="Ej. B001, Rosa Quispe..." value="{{ request('buscar') }}">
        </div>
        <div class="col-md-2 d-flex gap-2 align-self-end">
            <button type="submit" class="btn btn-sm btn-dark w-100"><i class="bi bi-search"></i> Filtrar</button>
            @if(request('fecha_inicio') || request('fecha_fin') || request('buscar'))
                <a href="{{ route('ventas.index') }}" class="btn btn-sm btn-outline-secondary" title="Limpiar Filtros"><i class="bi bi-x-circle"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Tabla de Ventas -->
<div class="card card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Comprobante</th>
                        <th>Fecha y Hora</th>
                        <th>Cajero(a)</th>
                        <th>Pedido / Origen</th>
                        <th>Medio de Pago</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Total</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $vta)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark d-block">
                                    <i class="bi bi-file-earmark-text text-primary me-1"></i>
                                    {{ $vta->boleta ? $vta->boleta->numero_completo : 'Venta #' . $vta->id }}
                                </span>
                            </td>
                            <td class="small text-muted">
                                {{ $vta->fecha->format('d/m/Y') }} &bull; {{ $vta->fecha->format('H:i') }}
                            </td>
                            <td class="small">{{ $vta->user->name }}</td>
                            <td>
                                @if($vta->pedido)
                                    <span class="badge bg-light text-dark border">
                                        Pedido #{{ $vta->pedido->id }} 
                                        @if($vta->pedido->mesa) ({{ $vta->pedido->mesa->numero }}) @endif
                                    </span>
                                @else
                                    <span class="badge bg-light text-secondary border">Venta Directa</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary-emphasis border">
                                    {{ $vta->metodo_pago }}
                                </span>
                            </td>
                            <td class="text-end small">S/ {{ number_format($vta->subtotal, 2) }}</td>
                            <td class="text-end fw-bold text-success fs-6">S/ {{ number_format($vta->total, 2) }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('ventas.show', $vta->id) }}" class="btn btn-sm btn-outline-secondary me-1" title="Ver Detalle">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('ventas.boleta', $vta->id) }}" class="btn btn-sm btn-outline-dark" title="Imprimir Boleta">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No se registran ventas en el periodo seleccionado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($ventas->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $ventas->links() }}
        </div>
    @endif
</div>
@endsection
