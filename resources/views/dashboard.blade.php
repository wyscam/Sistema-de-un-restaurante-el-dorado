@extends('layouts.app')

@section('title', 'Dashboard - Restaurante El Dorado')
@section('page_title', 'Panel de Control Principal')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/dashboard.css') }}">
@endpush

@section('content')
<!-- Indicadores Clave del Día -->
<div class="row g-3 mb-4">
    <!-- Card 1: Ventas del Día -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-warning border-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Ventas de Hoy</span>
                    <h3 class="fw-bold mb-0 text-dark">S/ {{ number_format($ventasHoy, 2) }}</h3>
                    <small class="text-success"><i class="bi bi-receipt"></i> {{ $cantidadVentasHoy }} transacciones</small>
                </div>
                <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Pedidos en Curso -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-primary border-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Comandas Activas</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $pedidosActivos }}</h3>
                    <small class="text-muted"><i class="bi bi-clock-history"></i> {{ $pedidosHoy }} pedidos hoy</small>
                </div>
                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Ocupación de Salón -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-success border-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Estado de Mesas</span>
                    <h3 class="fw-bold mb-0 text-dark">{{ $mesasDisponibles }} <span class="fs-6 fw-normal text-muted">/ {{ $mesasTotales }} Libres</span></h3>
                    <small class="text-danger fw-semibold"><i class="bi bi-dot"></i> {{ $mesasOcupadas }} Ocupadas</small>
                </div>
                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                    <i class="bi bi-grid-3x3-gap-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4: Alertas de Inventario -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom p-3 border-start border-danger border-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Alertas de Stock</span>
                    <h3 class="fw-bold mb-0 text-danger">{{ $productosBajoStock->count() + $insumosCriticos->count() }}</h3>
                    <small class="text-muted">{{ $productosBajoStock->count() }} prod. / {{ $insumosCriticos->count() }} insumos</small>
                </div>
                <div class="rounded-3 p-3 bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-octagon fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alertas Críticas de Inventario si las hay -->
@if($productosBajoStock->isNotEmpty() || $insumosCriticos->isNotEmpty())
    <div class="card card-custom border-danger border-opacity-25 mb-4">
        <div class="card-header bg-danger bg-opacity-10 text-danger fw-bold d-flex align-items-center gap-2">
            <i class="bi bi-bell-fill"></i> Atención: Artículos con Stock Crítico en Inventario
        </div>
        <div class="card-body p-3">
            <div class="row g-2">
                @foreach($productosBajoStock as $prod)
                    <div class="col-md-4">
                        <div class="p-2 border rounded d-flex justify-content-between align-items-center bg-light">
                            <span class="small fw-semibold text-truncate me-2">{{ $prod->nombre }}</span>
                            <span class="badge bg-danger">Stock: {{ $prod->stock }}</span>
                        </div>
                    </div>
                @endforeach
                @foreach($insumosCriticos as $insumo)
                    <div class="col-md-4">
                        <div class="p-2 border rounded d-flex justify-content-between align-items-center bg-light">
                            <span class="small fw-semibold text-truncate me-2">{{ $insumo->nombre }}</span>
                            <span class="badge bg-warning text-dark">{{ $insumo->stock }} {{ $insumo->unidad }} (Mín: {{ $insumo->stock_minimo }})</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<!-- Bloques Principales de Operación y Resumen -->
<div class="row g-4">
    <!-- Accesos Rápidos Operativos -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Módulos Operativos y Accesos Directos</h6>
                <span class="badge bg-light text-muted border">Acceso Rápido</span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <a href="{{ route('pedidos.create') }}" class="dashboard-action-card d-flex align-items-center p-3 text-decoration-none rounded-3 border">
                            <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning me-3">
                                <i class="bi bi-plus-circle fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Tomar Pedido</h6>
                                <small class="text-muted">Crear nueva comanda en mesa</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ route('ventas.create') }}" class="dashboard-action-card d-flex align-items-center p-3 text-decoration-none rounded-3 border">
                            <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success me-3">
                                <i class="bi bi-cash-coin fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Caja / Facturar</h6>
                                <small class="text-muted">Cobrar comanda o venta directa</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ route('mesas.index') }}" class="dashboard-action-card d-flex align-items-center p-3 text-decoration-none rounded-3 border">
                            <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary me-3">
                                <i class="bi bi-grid-3x3-gap fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Plano de Mesas</h6>
                                <small class="text-muted">Control y estados del salón</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ route('cocina.index') }}" class="dashboard-action-card d-flex align-items-center p-3 text-decoration-none rounded-3 border">
                            <div class="rounded-3 p-3 bg-danger bg-opacity-10 text-danger me-3">
                                <i class="bi bi-fire fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">KDS Cocina</h6>
                                <small class="text-muted">Comandas activas en preparación</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ route('reportes.index') }}" class="dashboard-action-card d-flex align-items-center p-3 text-decoration-none rounded-3 border">
                            <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info me-3">
                                <i class="bi bi-graph-up-arrow fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Reportes de Ventas</h6>
                                <small class="text-muted">Análisis comercial y facturación</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="{{ route('productos.index') }}" class="dashboard-action-card d-flex align-items-center p-3 text-decoration-none rounded-3 border">
                            <div class="rounded-3 p-3 bg-secondary bg-opacity-10 text-secondary me-3">
                                <i class="bi bi-box-seam fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Carta y Stock</h6>
                                <small class="text-muted">Gestión de productos y precios</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumen Operativo del Salón -->
    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-line-fill text-primary me-1"></i> Resumen de Operación</h6>
                <span class="badge bg-success-subtle text-success border border-success">Turno Actual</span>
            </div>
            <div class="card-body p-4">
                <!-- Ocupación de Salón en Porcentaje -->
                <div class="mb-4">
                    @php
                        $porcentajeOcupacion = $mesasTotales > 0 ? round(($mesasOcupadas / $mesasTotales) * 100) : 0;
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-semibold text-muted text-uppercase">Nivel de Ocupación de Mesas</span>
                        <span class="fw-bold text-dark">{{ $porcentajeOcupacion }}%</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $porcentajeOcupacion }}%;" aria-valuenow="{{ $porcentajeOcupacion }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between text-muted small mt-2">
                        <span><i class="bi bi-check-circle text-success me-1"></i>{{ $mesasDisponibles }} Libres</span>
                        <span><i class="bi bi-slash-circle text-danger me-1"></i>{{ $mesasOcupadas }} Ocupadas</span>
                        <span><i class="bi bi-hash text-muted me-1"></i>{{ $mesasTotales }} Totales</span>
                    </div>
                </div>

                <!-- Resumen de Comandas y Ventas del Día -->
                <div class="list-group list-group-flush border rounded-3 p-2 bg-light">
                    <div class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-2 px-2">
                        <span class="small text-muted"><i class="bi bi-cash-stack text-success me-2"></i>Total Facturado Hoy:</span>
                        <strong class="text-success">S/ {{ number_format($ventasHoy, 2) }}</strong>
                    </div>
                    <div class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-2 px-2">
                        <span class="small text-muted"><i class="bi bi-receipt text-primary me-2"></i>Comprobantes Emitidos:</span>
                        <strong>{{ $cantidadVentasHoy }} boletas</strong>
                    </div>
                    <div class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-2 px-2">
                        <span class="small text-muted"><i class="bi bi-hourglass-split text-warning me-2"></i>Comandas en Atención:</span>
                        <strong>{{ $pedidosActivos }} comandas</strong>
                    </div>
                    <div class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-2 px-2">
                        <span class="small text-muted"><i class="bi bi-check-all text-info me-2"></i>Total Pedidos Hoy:</span>
                        <strong>{{ $pedidosHoy }} registros</strong>
                    </div>
                </div>

                <div class="mt-4 pt-2 text-center">
                    <a href="{{ route('reportes.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i> Ver Informe Detallado de Ventas
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
