@extends('layouts.app')

@section('title', 'Editar Insumo - El Dorado')
@section('page_title', 'Modificar Insumo de Cocina')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/inventario.css') }}">
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pencil text-warning me-1"></i> Modificar Insumo: {{ $insumo->nombre }}</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('insumos.update', $insumo->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nombre" class="form-label small fw-semibold">Nombre del Insumo <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $insumo->nombre) }}" required>
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="unidad" class="form-label small fw-semibold">Unidad de Medida <span class="text-danger">*</span></label>
                        <select name="unidad" id="unidad" class="form-select @error('unidad') is-invalid @enderror" required>
                            @foreach(['Kg', 'Litros', 'Unidad', 'Gramos', 'Botella', 'Paquete'] as $u)
                                <option value="{{ $u }}" {{ old('unidad', $insumo->unidad) == $u ? 'selected' : '' }}>
                                    {{ $u }}
                                </option>
                            @endforeach
                        </select>
                        @error('unidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="stock" class="form-label small fw-semibold">Stock Actual en Almacén <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $insumo->stock) }}" required>
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="stock_minimo" class="form-label small fw-semibold">Stock Mínimo de Alerta <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="stock_minimo" id="stock_minimo" class="form-control @error('stock_minimo') is-invalid @enderror" value="{{ old('stock_minimo', $insumo->stock_minimo) }}" required>
                            @error('stock_minimo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('insumos.index') }}" class="btn btn-light border px-4">Cancelar</a>
                        <button type="submit" class="btn btn-warning fw-bold px-4">Actualizar Insumo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
