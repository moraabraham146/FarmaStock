@extends('layouts.base')

@section('title', 'Registrar Proveedor')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-3">Registrar Nuevo Proveedor</h3>

        <form action="{{ route('proveedores.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="rif" class="form-label">RIF <span class="text-danger">*</span></label>
                    <input type="text" name="rif" id="rif" maxlength="20"
                           class="form-control @error('rif') is-invalid @enderror"
                           value="{{ old('rif') }}" placeholder="Ej: J-12345678-9" required>
                    @error('rif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="razon_social" class="form-label">Razón Social <span class="text-danger">*</span></label>
                    <input type="text" name="razon_social" id="razon_social" maxlength="150"
                           class="form-control @error('razon_social') is-invalid @enderror"
                           value="{{ old('razon_social') }}" required>
                    @error('razon_social')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" name="telefono" id="telefono" maxlength="25"
                           class="form-control @error('telefono') is-invalid @enderror"
                           value="{{ old('telefono') }}">
                    @error('telefono')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="correo" class="form-label">Correo Electrónico</label>
                    <input type="email" name="correo" id="correo" maxlength="100"
                           class="form-control @error('correo') is-invalid @enderror"
                           value="{{ old('correo') }}">
                    @error('correo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="direccion" class="form-label">Dirección</label>
                    <textarea name="direccion" id="direccion" rows="2"
                              class="form-control @error('direccion') is-invalid @enderror">{{ old('direccion') }}</textarea>
                    @error('direccion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Guardar Proveedor</button>
                <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
