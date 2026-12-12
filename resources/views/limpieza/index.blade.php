@extends('layouts.app')

@section('title', 'Área Operativa y Limpieza - El Dorado')
@section('page_title', 'Módulo de Limpieza y Control Operativo de Salón')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/reportes-admin.css') }}">
@endpush

@section('content')
<div class="row g-4">
    <!-- Columna Izquierda: Mesas que Requieren Acondicionamiento -->
    <div class="col-lg-7">
        <div class="card card-custom mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-stars text-warning me-1"></i> Mesas por Acondicionar / Desinfectar</h6>
                <span class="badge bg-warning text-dark">{{ $mesasPendientes->count() }} por atender</span>
            </div>
            <div class="card-body p-3">
                @if($mesasPendientes->isNotEmpty())
                    <div class="row g-3">
                        @foreach($mesasPendientes as $m)
                            <div class="col-md-6">
                                <div class="p-3 border rounded border-warning bg-warning bg-opacity-10 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h6 class="fw-bold text-dark mb-0">{{ $m->numero }}</h6>
                                            <span class="badge bg-warning text-dark">{{ $m->estado }}</span>
                                        </div>
                                        <small class="text-muted d-block mb-3">Capacidad: {{ $m->capacidad }} personas</small>
                                    </div>
                                    <form action="{{ route('limpieza.liberar', $m->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success w-100 fw-bold shadow-sm">
                                            <i class="bi bi-check2-circle me-1"></i> Mesa Limpia &bull; Habilitar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-2"></i>
                        <p class="mb-0">¡Excelente! No hay mesas pendientes de limpieza en este momento.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Panorama Completo de Mesas de Salón -->
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-grid-3x3-gap text-secondary me-1"></i> Panorama General de Salón</h6>
            </div>
            <div class="card-body p-3">
                <div class="row g-2">
                    @foreach($todasLasMesas as $tm)
                        <div class="col-md-3 col-6">
                            <div class="p-2 border rounded text-center 
                                @if($tm->estado === 'Disponible') bg-success-subtle border-success text-success
                                @elseif($tm->estado === 'Ocupada') bg-danger-subtle border-danger text-danger
                                @elseif($tm->estado === 'Limpieza') bg-warning-subtle border-warning text-dark
                                @else bg-secondary-subtle border-secondary text-secondary @endif">
                                <span class="fw-bold d-block small">{{ $tm->numero }}</span>
                                <small class="text-xs">{{ $tm->estado }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Columna Derecha: Bitácora de Novedades e Incidencias Operativas -->
    <div class="col-lg-5">
        <!-- Registrar Nueva Incidencia -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clipboard-plus text-primary me-1"></i> Reportar Novedad Operativa</h6>
            </div>
            <div class="card-body p-3">
                <form action="{{ route('limpieza.novedad') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Mesa Relacionada (Opcional)</label>
                        <select name="mesa_id" class="form-select form-select-sm">
                            <option value="">-- Ninguna / Área General --</option>
                            @foreach($todasLasMesas as $m)
                                <option value="{{ $m->id }}">{{ $m->numero }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Tipo de Evento / Tarea <span class="text-danger">*</span></label>
                        <select name="tipo" class="form-select form-select-sm" required>
                            <option value="Limpieza y Desinfección">Limpieza y Desinfección</option>
                            <option value="Reposición de Vajilla y Cubertería">Reposición de Vajilla y Cubertería</option>
                            <option value="Incidencia o Desperfecto de Mobiliario">Incidencia o Desperfecto de Mobiliario</option>
                            <option value="Derrame accidental en salón">Derrame accidental en salón</option>
                            <option value="Mantenimiento General">Mantenimiento General</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Detalle de la Observación <span class="text-danger">*</span></label>
                        <textarea name="descripcion" rows="2" class="form-control form-control-sm" placeholder="Describa brevemente la novedad..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-sm btn-dark w-100 fw-bold">
                        <i class="bi bi-send me-1"></i> Registrar en Bitácora
                    </button>
                </form>
            </div>
        </div>

        <!-- Historial de Novedades Recientes -->
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-journal-text text-secondary me-1"></i> Bitácora de Novedades Recientes</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush novedades-scroll">
                    @forelse($novedades as $nov)
                        <div class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-light text-dark border">{{ $nov->tipo }}</span>
                                <small class="text-muted">{{ $nov->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1 small text-dark">{{ $nov->descripcion }}</p>
                            <div class="d-flex justify-content-between align-items-center text-muted text-xs">
                                <span><i class="bi bi-person"></i> {{ $nov->user->name }}</span>
                                @if($nov->mesa)
                                    <span><i class="bi bi-grid"></i> {{ $nov->mesa->numero }}</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted small">
                            <em>No hay registros de incidencias recientes.</em>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
