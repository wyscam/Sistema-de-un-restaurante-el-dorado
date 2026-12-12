@extends('layouts.app')

@section('title', 'Gestión de Usuarios y Roles - El Dorado')
@section('page_title', 'Administración de Personal y Roles')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/reportes-admin.css') }}">
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <p class="text-muted small mb-0">Gestión de credenciales, roles asignados y niveles de acceso del personal del restaurante.</p>
    </div>
    <a href="{{ route('usuarios.create') }}" class="btn btn-warning text-dark fw-bold rounded-pill shadow-sm">
        <i class="bi bi-person-plus-fill me-1"></i> Registrar Nuevo Usuario
    </a>
</div>

<div class="card card-custom mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nombre Completo</th>
                        <th>Correo Electrónico</th>
                        <th>Rol Asignado</th>
                        <th>Fecha Registro</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $user)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-light border p-2 d-flex align-items-center justify-content-center avatar-sm">
                                        <i class="bi bi-person-fill text-secondary"></i>
                                    </div>
                                    <span class="fw-semibold text-dark">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge badge-role 
                                    @if($user->esAdmin()) badge-admin
                                    @elseif($user->esCajero()) badge-cajero
                                    @elseif($user->esMozo()) badge-mozo
                                    @elseif($user->esCocina()) badge-cocina
                                    @else badge-limpieza @endif">
                                    {{ $user->rol->nombre ?? 'Sin Rol' }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('usuarios.edit', $user->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @if(Auth::id() !== $user->id)
                                    <form action="{{ route('usuarios.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar este usuario?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($usuarios->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $usuarios->links() }}
        </div>
    @endif
</div>

<!-- Resumen de Roles Registrados -->
<div class="card card-custom">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-shield-check me-2 text-warning"></i> Roles de Sistema y Políticas de Acceso</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($roles as $r)
                <div class="col-md-4">
                    <div class="p-3 border rounded h-100 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">{{ $r->nombre }}</span>
                            <span class="badge bg-secondary">{{ $r->users_count }} usuarios</span>
                        </div>
                        <p class="text-muted small mb-0">{{ $r->descripcion }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
