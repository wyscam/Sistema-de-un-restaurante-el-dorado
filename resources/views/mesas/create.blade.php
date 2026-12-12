@extends('layouts.app')

@section('title', 'Nueva Mesa - El Dorado')
@section('page_title', 'Agregar Mesa al Salón')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/mesas.css') }}">
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-grid text-warning me-1"></i> Datos de la Mesa</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('mesas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="numero" class="form-label small fw-semibold">Identificador / Número de Mesa <span class="text-danger">*</span></label>
                        <input type="text" name="numero" id="numero" class="form-control @error('numero') is-invalid @enderror" value="{{ old('numero') }}" placeholder="Ej. Mesa 11, Terraza 1, VIP 2" required>
                        @error('numero') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="capacidad" class="form-label small fw-semibold">Capacidad de Comensales <span class="text-danger">*</span></label>
                        <input type="number" min="1" max="50" name="capacidad" id="capacidad" class="form-control @error('capacidad') is-invalid @enderror" value="{{ old('capacidad', 4) }}" required>
                        @error('capacidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="estado" class="form-label small fw-semibold">Estado Inicial <span class="text-danger">*</span></label>
                        <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror" required>
                            <option value="Disponible" {{ old('estado') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="Ocupada" {{ old('estado') == 'Ocupada' ? 'selected' : '' }}>Ocupada</option>
                            <option value="Limpieza" {{ old('estado') == 'Limpieza' ? 'selected' : '' }}>Limpieza</option>
                            <option value="Mantenimiento" {{ old('estado') == 'Mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                        </select>
                        @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('mesas.index') }}" class="btn btn-light border px-4">Cancelar</a>
                        <button type="submit" class="btn btn-warning fw-bold px-4">Guardar Mesa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
