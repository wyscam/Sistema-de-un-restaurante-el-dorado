@extends('layouts.app')

@section('title', 'Nuevo Insumo - El Dorado')
@section('page_title', 'Registrar Insumo de Cocina')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/inventario.css') }}">
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-basket text-warning me-1"></i> Ficha de Insumo / Almacén</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('insumos.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nombre" class="form-label small fw-semibold">Nombre del Insumo <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" placeholder="Ej. Papa nativa de Espinar, Carne de cordero" required>
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="unidad" class="form-label small fw-semibold">Unidad de Medida <span class="text-danger">*</span></label>
                        <select name="unidad" id="unidad" class="form-select @error('unidad') is-invalid @enderror" required>
                            <option value="">-- Seleccionar Unidad --</option>
                            <option value="Kg" {{ old('unidad') == 'Kg' ? 'selected' : '' }}>Kilogramos (Kg)</option>
                            <option value="Litros" {{ old('unidad') == 'Litros' ? 'selected' : '' }}>Litros (L)</option>
                            <option value="Unidad" {{ old('unidad') == 'Unidad' ? 'selected' : '' }}>Unidades (Unid.)</option>
                            <option value="Gramos" {{ old('unidad') == 'Gramos' ? 'selected' : '' }}>Gramos (g)</option>
                            <option value="Botella" {{ old('unidad') == 'Botella' ? 'selected' : '' }}>Botella</option>
                            <option value="Paquete" {{ old('unidad') == 'Paquete' ? 'selected' : '' }}>Paquete</option>
                          
                        </select>
                        @error('unidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="stock" class="form-label small fw-semibold">Stock Actual en Almacén <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', 0) }}" required>
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="stock_minimo" class="form-label small fw-semibold">Stock Mínimo de Alerta <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="stock_minimo" id="stock_minimo" class="form-control @error('stock_minimo') is-invalid @enderror" value="{{ old('stock_minimo', 5) }}" required>
                            <small class="text-muted form-text-xs">El sistema emitirá alerta cuando el stock baje a este valor.</small>
                            @error('stock_minimo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('insumos.index') }}" class="btn btn-light border px-4">Cancelar</a>
                        <button type="submit" class="btn btn-warning fw-bold px-4">Guardar Insumo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
