@extends('layouts.base')

@section('title', 'Editar categoría')

@section('content')
    <h1 class="h3">Editar categoría</h1>

    <form action="{{ route('categorias.update', $categoria->id) }}" method="POST" class="card card-body shadow-sm">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                <input type="text" name="nombre" id="nombre" maxlength="100" required
                       class="form-control @error('nombre') is-invalid @enderror"
                       value="{{ old('nombre', $categoria->nombre) }}">
                @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" name="descripcion" id="descripcion" maxlength="255"
                       class="form-control @error('descripcion') is-invalid @enderror"
                       value="{{ old('descripcion', $categoria->descripcion) }}">
                @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection