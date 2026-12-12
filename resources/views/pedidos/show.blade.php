@extends('layouts.app')

@section('title', 'Detalle de Pedido #' . $pedido->id . ' - El Dorado')
@section('page_title', 'Comanda de Pedido #' . $pedido->id)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/pedidos-cocina.css') }}">
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom mb-3">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="fs-5 fw-bold text-dark">Comanda #{{ $pedido->id }}</span>
                    <span class="badge 
                        @if($pedido->estado === 'Pendiente') bg-warning text-dark
                        @elseif($pedido->estado === 'En preparación') bg-primary
                        @elseif($pedido->estado === 'Listo') bg-success
                        @elseif($pedido->estado === 'Entregado') bg-info text-dark
                        @elseif($pedido->estado === 'Cobrado') bg-secondary
                        @else bg-danger @endif">
                        {{ $pedido->estado }}
                    </span>
                </div>
                <div class="text-muted small">
                    <i class="bi bi-clock"></i> {{ $pedido->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
            <div class="card-body p-4">
                <!-- Información de Mesa y Mozo -->
                <div class="row g-3 p-3 bg-light rounded mb-4">
                    <div class="col-md-4">
                        <small class="text-muted text-uppercase d-block fw-semibold label-uppercase-xs">Ubicación</small>
                        <span class="fw-bold text-dark fs-6">
                            @if($pedido->tipo === 'Salón')
                                <i class="bi bi-grid-fill text-warning me-1"></i> {{ $pedido->mesa ? $pedido->mesa->numero : 'Salón' }}
                            @else
                                <i class="bi bi-bag-check-fill text-info me-1"></i> Para {{ $pedido->tipo }}
                            @endif
                        </span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted text-uppercase d-block fw-semibold label-uppercase-xs">Mozo Responsable</small>
                        <span class="fw-bold text-dark fs-6">{{ $pedido->user->name }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted text-uppercase d-block fw-semibold label-uppercase-xs">Estado de Pago</small>
                        @if($pedido->venta)
                            <span class="badge bg-success"><i class="bi bi-check-all"></i> Pagado ({{ $pedido->venta->boleta->numero_completo ?? 'Boleta' }})</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-hourglass"></i> Pendiente de Pago</span>
                        @endif
                    </div>
                </div>

                @if($pedido->observaciones)
                    <div class="alert alert-info py-2 px-3 small mb-4">
                        <strong><i class="bi bi-info-circle me-1"></i> Observaciones para Cocina:</strong> {{ $pedido->observaciones }}
                    </div>
                @endif

                <!-- Tabla de Productos Solicitados -->
                <h6 class="fw-bold mb-2">Detalle de Platos y Bebidas Solicitadas</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Descripción del Ítem</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Precio Unitario</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pedido->detalles as $idx => $det)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        <span class="fw-semibold text-dark">{{ $det->producto->nombre }}</span>
                                        @if($det->notas)
                                            <small class="text-muted d-block fst-italic">Nota: {{ $det->notas }}</small>
                                        @endif
                                    </td>
                                    <td class="text-center fw-bold">{{ $det->cantidad }}</td>
                                    <td class="text-end">S/ {{ number_format($det->precio, 2) }}</td>
                                    <td class="text-end fw-bold text-dark">S/ {{ number_format($det->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end fs-5">Monto Total:</th>
                                <th class="text-end fs-4 text-success text-nowrap">S/ {{ number_format($pedido->total, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Botones de Acción -->
                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                    <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Volver a la lista
                    </a>

                    <div class="d-flex gap-2">
                        @if(!$pedido->venta && (Auth::user()->esCajero() || Auth::user()->esAdmin()) && in_array($pedido->estado, ['Listo', 'Entregado', 'En preparación']))
                            <a href="{{ route('ventas.create', ['pedido_id' => $pedido->id]) }}" class="btn btn-success fw-bold">
                                <i class="bi bi-cash-coin me-1"></i> Facturar / Emitir Boleta
                            </a>
                        @endif

                        @if($pedido->venta)
                            <a href="{{ route('ventas.boleta', $pedido->venta->id) }}" class="btn btn-outline-dark">
                                <i class="bi bi-printer me-1"></i> Ver Boleta Emitida
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
