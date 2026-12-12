@extends('layouts.app')

@section('title', 'Reporte de Ventas - El Dorado')
@section('page_title', 'Reportes Ejecutivos de Ventas y Facturación')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/reportes-admin.css') }}">
@endpush

@section('content')
<!-- Barra de Filtros por Rango de Fechas -->
<div class="card card-custom p-3 mb-4">
    <form action="{{ route('reportes.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Fecha de Inicio</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                <input type="date" name="fecha_inicio" class="form-control" value="{{ $fechaInicio }}">
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Fecha de Fin</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-calendar-check"></i></span>
                <input type="date" name="fecha_fin" class="form-control" value="{{ $fechaFin }}">
            </div>
        </div>
        <div class="col-md-4 d-flex gap-2 align-self-end">
            <button type="submit" class="btn btn-dark w-100 fw-bold">
                <i class="bi bi-funnel-fill me-1"></i> Filtrar Reporte
            </button>
            <a href="{{ route('reportes.imprimir', ['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin]) }}" target="_blank" class="btn btn-outline-danger" title="Exportar / Imprimir Informe">
                <i class="bi bi-printer-fill"></i> Imprimir
            </a>
        </div>
    </form>
</div>

<!-- Tarjetas de Métricas de Venta en el Periodo -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-warning border-4 h-100">
            <span class="text-muted small fw-semibold text-uppercase">Subtotal Facturado</span>
            <h3 class="fw-bold mb-0 text-dark">S/ {{ number_format($totalSubtotal, 2) }}</h3>
            <small class="text-muted">Monto neto acumulado</small>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-success border-4 h-100">
            <span class="text-muted small fw-semibold text-uppercase">Total Facturado</span>
            <h3 class="fw-bold mb-0 text-success">S/ {{ number_format($totalVendido, 2) }}</h3>
            <small class="text-muted">Total liquidado en caja</small>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-primary border-4 h-100">
            <span class="text-muted small fw-semibold text-uppercase">Boletas Emitidas</span>
            <h3 class="fw-bold mb-0 text-dark">{{ $cantidadVentas }}</h3>
            <small class="text-muted">Comprobantes generados</small>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-info border-4 h-100">
            <span class="text-muted small fw-semibold text-uppercase">Comandas de Salón</span>
            <h3 class="fw-bold mb-0 text-dark">{{ $pedidosAtendidos }}</h3>
            <small class="text-muted">Órdenes registradas</small>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Ranking de Productos Más Vendidos -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-trophy-fill text-warning me-1"></i> Top Productos Más Vendidos</h6>
                <small class="text-muted">Ranking por demanda</small>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 report-top-table">
                        <thead class="table-light">
                            <tr>
                                <th><span class="d-none d-sm-inline">Ranking</span><span class="d-sm-none">N°</span></th>
                                <th>Plato / Bebida</th>
                                <th>Categoría</th>
                                <th class="text-center"><span class="d-none d-sm-inline">Unidades</span><span class="d-sm-none">Unid.</span></th>
                                <th class="text-end"><span class="d-none d-sm-inline">Recaudado</span><span class="d-sm-none">Total</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productosMasVendidos as $idx => $item)
                                <tr>
                                    <td class="fw-bold">
                                        <span class="badge {{ $idx === 0 ? 'bg-warning text-dark' : 'bg-light text-dark border' }} badge-rank-circle p-2">
                                            {{ $idx + 1 }}
                                        </span>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        {{ $item->producto->nombre }}
                                        <span class="badge bg-light text-secondary border d-md-none mt-1">{{ $item->producto->categoria->nombre ?? 'General' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-secondary border">{{ $item->producto->categoria->nombre ?? 'General' }}</span>
                                    </td>
                                    <td class="text-center fw-bold">{{ $item->total_unidades }} un.</td>
                                    <td class="text-end fw-bold text-success">S/ {{ number_format($item->total_recaudado, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No se registran ventas de productos en este periodo.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Ventas por Medio de Pago -->
    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-wallet2 text-warning me-1"></i> Medios de Pago Utilizados</h6>
            </div>
            <div class="card-body p-3">
                <ul class="list-group list-group-flush mb-0">
                    @forelse($ventasPorMetodo as $met)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-2">
                            <div>
                                <span class="fw-bold text-dark d-block">
                                    @if($met->metodo_pago === 'Efectivo') <i class="bi bi-cash text-success me-1"></i>
                                    @elseif($met->metodo_pago === 'Tarjeta') <i class="bi bi-credit-card text-primary me-1"></i>
                                    @else <i class="bi bi-qr-code text-warning me-1"></i> @endif
                                    {{ $met->metodo_pago }}
                                </span>
                                <small class="text-muted">{{ $met->cantidad }} operaciones registradas</small>
                            </div>
                            <span class="fw-bold fs-6 text-dark">S/ {{ number_format($met->total, 2) }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center py-4 text-muted">Sin transacciones</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
