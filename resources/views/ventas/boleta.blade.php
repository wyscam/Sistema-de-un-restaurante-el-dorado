<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta {{ $venta->boleta ? $venta->boleta->numero_completo : 'Venta ' . $venta->id }} - El Dorado Espinar</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inconsolata:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Estilos Modulares de El Dorado -->
    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/ventas-boleta.css') }}">
</head>
<body class="ticket-body">

<div class="container mb-3 text-center no-print">
    <button onclick="window.print()" class="btn btn-dark btn-sm rounded-pill px-4 me-2">
        <i class="bi bi-printer me-1"></i> Imprimir Boleta (Ticket)
    </button>
    <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Regresar a Ventas
    </a>
</div>

<div class="ticket-wrapper">
    <!-- Encabezado de la Empresa -->
    <div class="ticket-header">
        <div class="ticket-title">RESTAURANTE EL DORADO</div>
        <div>R.U.C. N° 20608945123</div>
        <div>Calle Colón s/n - Espinar</div>
        <div>Espinar - Cusco - Perú</div>
        <div>Teléfono: (084) 301145</div>
    </div>

    <!-- Identificación del Comprobante -->
    <div class="ticket-box">
        BOLETA DE VENTA ELECTRÓNICA<br>
        <span class="fs-6">{{ $venta->boleta ? $venta->boleta->numero_completo : 'B001-' . str_pad($venta->id, 6, '0', STR_PAD_LEFT) }}</span>
    </div>

    <!-- Metadatos de la Operación -->
    <div class="mb-2">
        <div class="d-flex justify-content-between">
            <span>FECHA EMISIÓN:</span>
            <span>{{ $venta->fecha->format('d/m/Y H:i:s') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>CAJERO(A):</span>
            <span>{{ $venta->user->name }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>FORMA DE PAGO:</span>
            <span>{{ strtoupper($venta->metodo_pago) }}</span>
        </div>
        @if($venta->pedido)
            <div class="d-flex justify-content-between">
                <span>UBICACIÓN:</span>
                <span>{{ $venta->pedido->mesa ? $venta->pedido->mesa->numero : $venta->pedido->tipo }} (Orden #{{ $venta->pedido->id }})</span>
            </div>
        @endif
        <div class="d-flex justify-content-between">
            <span>CLIENTE:</span>
            <span>PÚBLICO EN GENERAL</span>
        </div>
    </div>

    <!-- Tabla de Ítems Vendidos -->
    <table class="w-100 ticket-table border-top border-bottom border-dark border-opacity-25 my-2">
        <thead>
            <tr class="border-bottom border-secondary">
                <th class="col-w-14">CANT</th>
                <th class="col-w-55">DESCRIPCIÓN</th>
                <th class="col-w-14 text-end">P.U.</th>
                <th class="col-w-18 text-end">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalles as $det)
                <tr>
                    <td class="align-top">{{ $det->cantidad }}</td>
                    <td class="align-top">{{ $det->producto->nombre }}</td>
                    <td class="align-top text-end">{{ number_format($det->precio, 2) }}</td>
                    <td class="align-top text-end fw-bold">{{ number_format($det->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totales -->
    <div class="my-2">
        <div class="d-flex justify-content-between">
            <span>SUBTOTAL:</span>
            <span>S/ {{ number_format($venta->subtotal, 2) }}</span>
        </div>
        <div class="d-flex justify-content-between fs-6 fw-bold border-top border-dark border-opacity-50 pt-1 mt-1">
            <span>IMPORTE TOTAL:</span>
            <span>S/ {{ number_format($venta->total, 2) }} SOLES</span>
        </div>
    </div>

    <!-- Pie de Ticket y Códigos de Control -->
    <div class="ticket-footer">
        <p class="mb-1">¡Gracias por preferir El Dorado!</p>
        <p class="mb-1">Sabor tradicional y la mejor calidez andina de Espinar.</p>
        <div class="my-2 text-center">
            <span class="d-inline-block p-1 border">
                <i class="bi bi-qr-code fs-1"></i>
            </span>
        </div>
        <small class="d-block text-muted">Representación impresa de la Boleta de Venta Electrónica</small>
        <small class="d-block text-muted">Autorizado mediante resolución SUNAT</small>
    </div>
</div>

</body>
</html>
