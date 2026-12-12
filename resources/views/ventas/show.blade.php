@extends('layouts.app')

@section('title', 'Detalle de Venta #' . $venta->id . ' - El Dorado')
@section('page_title', 'Información de Venta y Facturación')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/ventas-boleta.css') }}">
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="fs-5 fw-bold text-dark">Venta #{{ $venta->id }}</span>
                    <span class="badge bg-success-subtle text-success border border-success">
                        {{ $venta->boleta ? $venta->boleta->numero_completo : 'Emitida' }}
                    </span>
                </div>
                <div class="text-muted small">
                    <i class="bi bi-calendar3"></i> {{ $venta->fecha->format('d/m/Y H:i') }}
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 p-3 bg-light rounded mb-4">
                    <div class="col-md-4">
                        <small class="text-muted text-uppercase d-block fw-semibold label-uppercase-xs">Cajero(a)</small>
                        <span class="fw-bold text-dark">{{ $venta->user->name }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted text-uppercase d-block fw-semibold label-uppercase-xs">Medio de Pago</small>
                        <span class="badge bg-secondary">{{ $venta->metodo_pago }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted text-uppercase d-block fw-semibold label-uppercase-xs">Origen</small>
                        @if($venta->pedido)
                            <span class="fw-bold text-primary">Pedido #{{ $venta->pedido->id }} ({{ $venta->pedido->mesa ? $venta->pedido->mesa->numero : $venta->pedido->tipo }})</span>
                        @else
                            <span class="text-muted">Venta Directa de Mostrador</span>
                        @endif
                    </div>
                </div>

                <!-- Detalle de ítems -->
                <h6 class="fw-bold mb-2">Artículos Facturados</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Descripción</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">P. Unitario</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($venta->detalles as $idx => $item)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="fw-semibold text-dark">{{ $item->producto->nombre }}</td>
                                    <td class="text-center fw-bold">{{ $item->cantidad }}</td>
                                    <td class="text-end">S/ {{ number_format($item->precio, 2) }}</td>
                                    <td class="text-end fw-bold">S/ {{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-light">
                                <th colspan="4" class="text-end text-muted fw-semibold">Subtotal:</th>
                                <th class="text-end fw-semibold">S/ {{ number_format($venta->subtotal, 2) }}</th>
                            </tr>
                            <tr class="bg-light">
                                <th colspan="4" class="text-end fs-5 fw-bold text-dark">Total General:</th>
                                <th class="text-end fs-5 fw-bold text-success">S/ {{ number_format($venta->total, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                    <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Volver a Ventas
                    </a>
                    <a href="{{ route('ventas.boleta', $venta->id) }}" class="btn btn-warning text-dark fw-bold">
                        <i class="bi bi-printer-fill me-1"></i> Imprimir Boleta Electrónica
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
