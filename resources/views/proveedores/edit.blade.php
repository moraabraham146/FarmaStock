@extends('layouts.base')

@section('title', 'Editar proveedor')

@section('content')
    <h1 class="h3">Editar proveedor</h1>

    <form action="{{ route('proveedores.update', $proveedor->id) }}" method="POST" class="card card-body shadow-sm">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-4">
                <label for="rif" class="form-label">RIF <span class="text-danger">*</span></label>
                <input type="text" name="rif" id="rif" maxlength="20" required
                       class="form-control @error('rif') is-invalid @enderror"
                       value="{{ old('rif', $proveedor->rif) }}">
                @error('rif') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-8">
                <label for="razon_social" class="form-label">Razón social <span class="text-danger">*</span></label>
                <input type="text" name="razon_social" id="razon_social" maxlength="150" required
                       class="form-control @error('razon_social') is-invalid @enderror"
                       value="{{ old('razon_social', $proveedor->razon_social) }}">
                @error('razon_social') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="text" name="telefono" id="telefono" maxlength="25"
                       class="form-control @error('telefono') is-invalid @enderror"
                       value="{{ old('telefono', $proveedor->telefono) }}">
                @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="correo" class="form-label">Correo</label>
                <input type="email" name="correo" id="correo" maxlength="100"
                       class="form-control @error('correo') is-invalid @enderror"
                       value="{{ old('correo', $proveedor->correo) }}">
                @error('correo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="direccion" class="form-label">Dirección</label>
                <textarea name="direccion" id="direccion" rows="3"
                          class="form-control @error('direccion') is-invalid @enderror">{{ old('direccion', $proveedor->direccion) }}</textarea>
                @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-secondary">Actualizar</button>
            <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection
