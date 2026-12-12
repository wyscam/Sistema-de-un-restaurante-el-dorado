@extends('layouts.app')

@section('title', 'Editar Mesa - El Dorado')
@section('page_title', 'Modificar Mesa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/mesas.css') }}">
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pencil text-warning me-1"></i> Modificar: {{ $mesa->numero }}</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('mesas.update', $mesa->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="numero" class="form-label small fw-semibold">Identificador / Denominación <span class="text-danger">*</span></label>
                        <input type="text" name="numero" id="numero" class="form-control @error('numero') is-invalid @enderror" value="{{ old('numero', $mesa->numero) }}" required>
                        @error('numero') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="capacidad" class="form-label small fw-semibold">Capacidad de Personas <span class="text-danger">*</span></label>
                        <input type="number" min="1" max="50" name="capacidad" id="capacidad" class="form-control @error('capacidad') is-invalid @enderror" value="{{ old('capacidad', $mesa->capacidad) }}" required>
                        @error('capacidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="estado" class="form-label small fw-semibold">Estado de la Mesa <span class="text-danger">*</span></label>
                        <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror" required>
                            @foreach(['Disponible', 'Ocupada', 'Limpieza', 'Mantenimiento'] as $est)
                                <option value="{{ $est }}" {{ old('estado', $mesa->estado) == $est ? 'selected' : '' }}>
                                    {{ $est }}
                                </option>
                            @endforeach
                        </select>
                        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('mesas.index') }}" class="btn btn-light border px-4">Cancelar</a>
                        <button type="submit" class="btn btn-warning fw-bold px-4">Actualizar Mesa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
