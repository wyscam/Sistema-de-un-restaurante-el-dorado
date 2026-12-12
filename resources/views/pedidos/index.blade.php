@extends('layouts.app')

@section('title', 'Pedidos y Comandas - El Dorado')
@section('page_title', 'Registro y Consulta de Pedidos')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/pedidos-cocina.css') }}">
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <p class="text-muted small mb-0">Control de atención a mesas, comandas enviadas a cocina y estado del servicio.</p>
    </div>
    @if(Auth::user()->esMozo() || Auth::user()->esAdmin())
        <a href="{{ route('pedidos.create') }}" class="btn btn-warning text-dark fw-bold rounded-pill shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tomar Nuevo Pedido
        </a>
    @endif
</div>

<!-- Filtros de Pedidos -->
<div class="card card-custom p-3 mb-3">
    <form action="{{ route('pedidos.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <select name="estado" class="form-select" onchange="this.form.submit()">
                <option value="">-- Todos los Estados --</option>
                @foreach(['Pendiente', 'En preparación', 'Listo', 'Entregado', 'Cobrado', 'Cancelado'] as $st)
                    <option value="{{ $st }}" {{ request('estado') === $st ? 'selected' : '' }}>
                        Estado: {{ $st }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <select name="tipo" class="form-select" onchange="this.form.submit()">
                <option value="">-- Todos los Tipos de Atención --</option>
                @foreach(['Salón', 'Llevar'] as $tp)
                    <option value="{{ $tp }}" {{ request('tipo') === $tp ? 'selected' : '' }}>
                        Modalidad: {{ $tp }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            @if(request('estado') || request('tipo'))
                <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x-circle me-1"></i> Limpiar
                </a>
            @else
                <button type="submit" class="btn btn-dark w-100"><i class="bi bi-filter"></i> Filtrar</button>
            @endif
        </div>
    </form>
</div>

<!-- Tabla de Pedidos -->
<div class="card card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Comanda #</th>
                        <th>Mesa / Modalidad</th>
                        <th>Mozo / Responsable</th>
                        <th>Hora de Envío</th>
                        <th>Artículos</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pedidos as $ped)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">
                                #{{ $ped->id }}
                            </td>
                            <td>
                                @if($ped->tipo === 'Salón')
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <i class="bi bi-grid text-warning me-1"></i> {{ $ped->mesa ? $ped->mesa->numero : 'Salón' }}
                                    </span>
                                @else
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info px-2 py-1">
                                        <i class="bi bi-bag-check me-1"></i> Para {{ $ped->tipo }}
                                    </span>
                                @endif
                            </td>
                            <td class="small">{{ $ped->user->name }}</td>
                            <td class="text-muted small">
                                <i class="bi bi-clock"></i> {{ $ped->created_at->format('H:i') }}
                                <span class="d-block text-muted text-xs">{{ $ped->created_at->format('d/m/Y') }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $ped->detalles->sum('cantidad') }} ítems</span>
                            </td>
                            <td class="fw-bold text-dark">S/ {{ number_format($ped->total, 2) }}</td>
                            <td>
                                <span class="badge 
                                    @if($ped->estado === 'Pendiente') bg-warning text-dark
                                    @elseif($ped->estado === 'En preparación') bg-primary
                                    @elseif($ped->estado === 'Listo') bg-success
                                    @elseif($ped->estado === 'Entregado') bg-info text-dark
                                    @elseif($ped->estado === 'Cobrado') bg-secondary
                                    @else bg-danger @endif">
                                    {{ $ped->estado }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('pedidos.show', $ped->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Ver Detalle">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if(in_array($ped->estado, ['Pendiente', 'En preparación', 'Listo']) && (Auth::user()->esMozo() || Auth::user()->esAdmin()))
                                    <form action="{{ route('pedidos.cancelar', $ped->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Desea cancelar este pedido? Se liberará la mesa asociada.');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancelar Pedido">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                @endif

                                @if(in_array($ped->estado, ['Listo', 'Entregado']) && (Auth::user()->esCajero() || Auth::user()->esAdmin()) && !$ped->venta)
                                    <a href="{{ route('ventas.create', ['pedido_id' => $ped->id]) }}" class="btn btn-sm btn-success ms-1" title="Proceder al Cobro">
                                        <i class="bi bi-cash-coin"></i> Cobrar
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No se encontraron pedidos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pedidos->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $pedidos->links() }}
        </div>
    @endif
</div>
@endsection
