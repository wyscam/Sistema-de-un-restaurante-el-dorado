@extends('layouts.app')

@section('title', 'KDS Cocina - Comandas en Tiempo Real - El Dorado')
@section('page_title', 'Pantalla de Comandas de Cocina (KDS)')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/pedidos-cocina.css') }}">
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <p class="text-muted small mb-0">Monitor de producción culinaria en tiempo real para el Chef y personal de cocina.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-warning text-dark px-3 py-2">
            <i class="bi bi-hourglass-top me-1"></i> Pendientes: {{ $pendientesCount }}
        </span>
        <span class="badge bg-primary px-3 py-2">
            <i class="bi bi-fire me-1"></i> En Preparación: {{ $enPreparacionCount }}
        </span>
        <span class="badge bg-success px-3 py-2">
            <i class="bi bi-check-circle me-1"></i> Listos: {{ $listosCount }}
        </span>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.location.reload();" title="Recargar pantalla">
            <i class="bi bi-arrow-clockwise"></i> Actualizar
        </button>
    </div>
</div>

<div class="row g-3">
    @forelse($pedidos as $pedido)
        @php
            $headerColor = 'bg-warning text-dark';
            $borderAccent = 'border-warning';
            if ($pedido->estado === 'En preparación') {
                $headerColor = 'bg-primary text-white';
                $borderAccent = 'border-primary';
            } elseif ($pedido->estado === 'Listo') {
                $headerColor = 'bg-success text-white';
                $borderAccent = 'border-success';
            }
        @endphp

        <div class="col-xl-4 col-md-6">
            <div class="card card-custom border-top {{ $borderAccent }} border-4 h-100 shadow-sm d-flex flex-column">
                <!-- Encabezado de la Comanda -->
                <div class="card-header {{ $headerColor }} py-2 px-3 d-flex justify-content-between align-items-center">
                    <div class="fw-bold fs-6">
                        @if($pedido->tipo === 'Salón')
                            <i class="bi bi-grid-3x3-gap-fill me-1"></i> {{ $pedido->mesa ? $pedido->mesa->numero : 'Salón' }}
                        @else
                            <i class="bi bi-bag-fill me-1"></i> Para {{ $pedido->tipo }}
                        @endif
                        <span class="fw-normal opacity-75 ms-1">(#{{ $pedido->id }})</span>
                    </div>
                    <span class="badge bg-white text-dark small fw-bold">
                        <i class="bi bi-clock me-1"></i> {{ $pedido->created_at->diffForHumans() }}
                    </span>
                </div>

                <!-- Cuerpo: Lista de Platos -->
                <div class="card-body p-3 flex-grow-1">
                    <div class="d-flex justify-content-between small text-muted mb-2 border-bottom pb-1">
                        <span>Mozo: <strong>{{ $pedido->user->name }}</strong></span>
                        <span>Hora: <strong>{{ $pedido->created_at->format('H:i:s') }}</strong></span>
                    </div>

                    @if($pedido->observaciones)
                        <div class="alert alert-warning py-1 px-2 small mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> <strong>Nota:</strong> {{ $pedido->observaciones }}
                        </div>
                    @endif

                    <ul class="list-group list-group-flush mb-2">
                        @foreach($pedido->detalles as $det)
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-dark rounded-pill fs-6 me-2">{{ $det->cantidad }}</span>
                                    <span class="fw-bold text-dark">{{ $det->producto->nombre }}</span>
                                    @if($det->notas)
                                        <small class="text-danger d-block fst-italic ps-4">&bull; {{ $det->notas }}</small>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Pie: Transición de Estados -->
                <div class="card-footer bg-white border-top p-3 mt-auto">
                    @if($pedido->estado === 'Pendiente')
                        <form action="{{ route('cocina.estado', $pedido->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="En preparación">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">
                                <i class="bi bi-play-circle-fill me-1"></i> Empezar Preparación
                            </button>
                        </form>
                    @elseif($pedido->estado === 'En preparación')
                        <form action="{{ route('cocina.estado', $pedido->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="Listo">
                            <button type="submit" class="btn btn-success w-100 fw-bold">
                                <i class="bi bi-check2-circle me-1"></i> Marcar como LISTO
                            </button>
                        </form>
                    @elseif($pedido->estado === 'Listo')
                        <form action="{{ route('cocina.estado', $pedido->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="Entregado">
                            <button type="submit" class="btn btn-secondary w-100 fw-bold">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Entregar al Mozo
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 py-5 text-center">
            <div class="p-5 rounded-4 bg-white border text-muted">
                <i class="bi bi-check2-circle text-success fs-1 d-block mb-3"></i>
                <h4 class="fw-bold text-dark">¡Cocina al Día!</h4>
                <p class="mb-0">No hay comandas pendientes de preparación en este momento.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection

@push('scripts')

<script>
    // Auto-actualización de la pantalla de cocina cada 15 segundos
    setTimeout(() => {
        window.location.reload();
    }, 15000);
</script>
@endpush
