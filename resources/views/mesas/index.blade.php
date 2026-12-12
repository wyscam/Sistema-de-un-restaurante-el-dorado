@extends('layouts.app')

@section('title', 'Plano de Mesas - El Dorado')
@section('page_title', 'Plano y Estado de Mesas en Salón')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/mesas.css') }}">
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <p class="text-muted small mb-0">Monitor interactivo en tiempo real del salón de comensales de El Dorado.</p>
    </div>
    @if(Auth::user()->esAdmin())
        <a href="{{ route('mesas.create') }}" class="btn btn-warning text-dark fw-bold rounded-pill shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Nueva Mesa
        </a>
    @endif
</div>

<!-- Leyenda de Estados -->
<div class="card card-custom p-3 mb-4">
    <div class="d-flex flex-wrap align-items-center gap-4">
        <span class="small fw-bold text-uppercase text-secondary">Leyenda de Salón:</span>
        <div class="d-flex align-items-center gap-2">
            <span class="p-2 rounded-circle bg-success d-inline-block"></span>
            <span class="small fw-semibold">Disponible (Libre para comensales)</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="p-2 rounded-circle bg-danger d-inline-block"></span>
            <span class="small fw-semibold">Ocupada (Orden en curso)</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="p-2 rounded-circle bg-warning d-inline-block"></span>
            <span class="small fw-semibold">Limpieza (En acondicionamiento)</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="p-2 rounded-circle bg-secondary d-inline-block"></span>
            <span class="small fw-semibold">Mantenimiento</span>
        </div>
    </div>
</div>

<!-- Cuadrícula Interactiva de Mesas -->
<div class="row g-3">
    @forelse($mesas as $mesa)
        @php
            $bgBorder = 'border-success';
            $badgeColor = 'bg-success';
            if ($mesa->estado === 'Ocupada') {
                $bgBorder = 'border-danger';
                $badgeColor = 'bg-danger';
            } elseif ($mesa->estado === 'Limpieza') {
                $bgBorder = 'border-warning';
                $badgeColor = 'bg-warning text-dark';
            } elseif ($mesa->estado === 'Mantenimiento') {
                $bgBorder = 'border-secondary';
                $badgeColor = 'bg-secondary';
            }
            $pedidoActivo = $mesa->pedidos->first();
        @endphp

        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card card-custom border-top {{ $bgBorder }} border-4 h-100 position-relative">
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold text-dark mb-0">
                                <i class="bi bi-grid-fill me-1"></i> {{ $mesa->numero }}
                            </h5>
                            <span class="badge {{ $badgeColor }}">{{ $mesa->estado }}</span>
                        </div>

                        <div class="d-flex align-items-center gap-2 text-muted small mb-3">
                            <i class="bi bi-people-fill"></i> Capacidad: <strong>{{ $mesa->capacidad }} personas</strong>
                        </div>

                        @if($pedidoActivo)
                            <div class="p-2 rounded bg-light border mb-3 small">
                                <div class="d-flex justify-content-between fw-bold mb-1">
                                    <span>Pedido #{{ $pedidoActivo->id }}</span>
                                    <span class="text-primary">{{ $pedidoActivo->estado }}</span>
                                </div>
                                <div class="text-muted text-truncate">Mozo: {{ $pedidoActivo->user->name }}</div>
                                <div class="text-dark fw-bold mt-1">Total: S/ {{ number_format($pedidoActivo->total, 2) }}</div>
                            </div>
                        @else
                            <div class="p-2 rounded bg-light border border-dashed text-center text-muted small mb-3">
                                <em>Sin comanda activa</em>
                            </div>
                        @endif
                    </div>

                    <!-- Acciones según el rol -->
                    <div class="border-top pt-2">
                        @if($mesa->estado === 'Disponible')
                            @if(Auth::user()->esMozo() || Auth::user()->esAdmin())
                                <a href="{{ route('pedidos.create', ['mesa_id' => $mesa->id]) }}" class="btn btn-sm btn-success w-100 fw-semibold mb-2">
                                    <i class="bi bi-plus-circle me-1"></i> Tomar Pedido
                                </a>
                            @endif
                        @elseif($mesa->estado === 'Ocupada' && $pedidoActivo)
                            <div class="d-flex gap-1 mb-2">
                                <a href="{{ route('pedidos.show', $pedidoActivo->id) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                    <i class="bi bi-eye"></i> Comanda
                                </a>
                                @if(Auth::user()->esCajero() || Auth::user()->esAdmin())
                                    <a href="{{ route('ventas.create', ['pedido_id' => $pedidoActivo->id]) }}" class="btn btn-sm btn-primary flex-fill">
                                        <i class="bi bi-cash"></i> Cobrar
                                    </a>
                                @endif
                            </div>
                        @elseif($mesa->estado === 'Limpieza')
                            @if(Auth::user()->esLimpieza() || Auth::user()->esAdmin())
                                <form action="{{ route('limpieza.liberar', $mesa->id) }}" method="POST" class="mb-2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-warning w-100 fw-bold">
                                        <i class="bi bi-check-all me-1"></i> Marcar como Limpia
                                    </button>
                                </form>
                            @endif
                        @endif

                        <!-- Botones de administración -->
                        <div class="d-flex justify-content-between align-items-center">
                            <!-- Dropdown de cambio rápido de estado -->
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border dropdown-toggle py-0 px-2" type="button" data-bs-toggle="dropdown">
                                    <small>Cambiar Estado</small>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    @foreach(['Disponible', 'Ocupada', 'Limpieza', 'Mantenimiento'] as $est)
                                        <li>
                                            <form action="{{ route('mesas.estado', $mesa->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="estado" value="{{ $est }}">
                                                <button type="submit" class="dropdown-item small {{ $mesa->estado === $est ? 'active' : '' }}">
                                                    {{ $est }}
                                                </button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            @if(Auth::user()->esAdmin())
                                <div>
                                    <a href="{{ route('mesas.edit', $mesa->id) }}" class="btn btn-sm btn-link text-primary p-0 me-2" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('mesas.destroy', $mesa->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar mesa?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">No se han registrado mesas en el salón.</p>
        </div>
    @endforelse
</div>
@endsection
