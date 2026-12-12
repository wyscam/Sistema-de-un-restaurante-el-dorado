<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte Ejecutivo de Ventas - El Dorado</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Estilos Modulares de El Dorado -->
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/reportes-admin.css') }}">
</head>
<body class="report-print-body p-4">

<div class="no-print mb-4 text-center">
    <button onclick="window.print()" class="btn btn-dark btn-sm rounded-pill px-4 me-2">
        <i class="bi bi-printer me-1"></i> Imprimir Informe
    </button>
    <button onclick="window.close()" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        Cerrar Ventana
    </button>
</div>

<!-- Encabezado Institucional -->
<div class="report-header d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-0 text-dark">RESTAURANTE EL DORADO</h3>
        <p class="text-muted small mb-0">RUC 20608945123 &bull; Calle Colón s/n - Espinar, Cusco</p>
        <span class="badge bg-warning text-dark fw-bold">Informe de Gestión y Control Comercial</span>
    </div>
    <div class="text-end">
        <div class="small"><strong>Periodo de Evaluación:</strong></div>
        <div class="small text-muted">{{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</div>
        <small class="text-muted d-block mt-1">Generado: {{ now()->format('d/m/Y H:i') }}</small>
    </div>
</div>

<!-- Resumen Consolidado -->
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="p-3 border rounded text-center">
            <span class="small text-muted text-uppercase d-block fw-bold">Subtotal Facturado</span>
            <h4 class="fw-bold text-dark mb-0">S/ {{ number_format($totalSubtotal, 2) }}</h4>
        </div>
    </div>
    <div class="col-4">
        <div class="p-3 border rounded text-center">
            <span class="small text-muted text-uppercase d-block fw-bold">Total Facturado</span>
            <h4 class="fw-bold text-success mb-0">S/ {{ number_format($totalVendido, 2) }}</h4>
        </div>
    </div>
    <div class="col-4">
        <div class="p-3 border rounded text-center">
            <span class="small text-muted text-uppercase d-block fw-bold">Boletas Emitidas</span>
            <h4 class="fw-bold text-primary mb-0">{{ $cantidadVentas }} comprobantes</h4>
        </div>
    </div>
</div>

<!-- Sección 1: Ranking de Productos Más Vendidos -->
<div class="mb-4">
    <h6 class="fw-bold text-uppercase border-bottom pb-2">1. Ranking de Platos y Bebidas Más Solicitados</h6>
    <table class="table table-bordered table-sm align-middle table-custom">
        <thead>
            <tr>
                <th class="col-w-5">#</th>
                <th class="col-w-55">Descripción del Plato / Bebida</th>
                <th class="col-w-20 text-center">Unidades Vendidas</th>
                <th class="col-w-20 text-end">Recaudación (S/)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productosMasVendidos as $i => $item)
                <tr>
                    <td class="text-center fw-bold">{{ $i + 1 }}</td>
                    <td class="fw-semibold">{{ $item->producto->nombre }}</td>
                    <td class="text-center">{{ $item->total_unidades }}</td>
                    <td class="text-end fw-bold">S/ {{ number_format($item->total_recaudado, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-2 text-muted">Sin datos de ventas en este periodo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Sección 2: Detalle de Boletas Emitidas -->
<div class="mb-4">
    <h6 class="fw-bold text-uppercase border-bottom pb-2">2. Relación de Comprobantes Emitidos en el Periodo</h6>
    <table class="table table-bordered table-sm align-middle table-custom">
        <thead>
            <tr>
                <th class="col-w-5">#</th>
                <th>Comprobante</th>
                <th>Fecha y Hora</th>
                <th>Cajero(a)</th>
                <th>Medio de Pago</th>
                <th class="text-end">Subtotal (S/)</th>
                <th class="text-end">Total (S/)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ventas as $idx => $vta)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="fw-bold">{{ $vta->boleta ? $vta->boleta->numero_completo : 'Venta #' . $vta->id }}</td>
                    <td class="small">{{ $vta->fecha->format('d/m/Y H:i') }}</td>
                    <td class="small">{{ $vta->user->name }}</td>
                    <td>{{ $vta->metodo_pago }}</td>
                    <td class="text-end">S/ {{ number_format($vta->subtotal, 2) }}</td>
                    <td class="text-end fw-bold">S/ {{ number_format($vta->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-2 text-muted">No se registraron ventas en este periodo.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="fw-bold bg-light">
                <td colspan="5" class="text-end">TOTAL CONSOLIDADO:</td>
                <td class="text-end">S/ {{ number_format($totalSubtotal, 2) }}</td>
                <td class="text-end text-success">S/ {{ number_format($totalVendido, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>

<!-- Firmas de Conformidad -->
<div class="row pt-5 mt-4 text-center">
    <div class="col-6">
        <div class="border-top border-dark w-75 mx-auto pt-2">
            <strong>Administración General</strong><br>
            <small class="text-muted">Restaurante El Dorado - Espinar</small>
        </div>
    </div>
    <div class="col-6">
        <div class="border-top border-dark w-75 mx-auto pt-2">
            <strong>Jefatura de Operaciones / Caja</strong><br>
            <small class="text-muted">Área de Control y Finanzas</small>
        </div>
    </div>
</div>

</body>
</html>
