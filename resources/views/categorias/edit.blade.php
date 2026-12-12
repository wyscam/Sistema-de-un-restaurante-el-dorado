@extends('layouts.app')

@section('title', 'Editar Categoría - El Dorado')
@section('page_title', 'Modificar Categoría')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/inventario.css') }}">
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pencil text-warning me-1"></i> Modificar: {{ $categoria->nombre }}</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nombre" class="form-label small fw-semibold">Nombre de la Categoría <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $categoria->nombre) }}" required>
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="form-label small fw-semibold">Descripción</label>
                        <textarea name="descripcion" id="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $categoria->descripcion) }}</textarea>
                        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('categorias.index') }}" class="btn btn-light border px-4">Cancelar</a>
                        <button type="submit" class="btn btn-warning fw-bold px-4">Actualizar Categoría</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
