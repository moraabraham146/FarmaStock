<!-- Cambia el form así para que apunte a la ruta de guardado -->
<form action="{{ route('medicinas.store') }}" method="POST" class="card card-body shadow-sm">
    @csrf
    <!-- Ahora el formulario sabe a dónde enviar la información -->
    <div class="row g-3">
        <div class="col-md-4">
            <label for="codigo" class="form-label">Código</label>
            <input type="text" name="codigo" id="codigo" class="form-control @error('codigo') is-invalid @enderror" value="{{ old('codigo') }}" required>
            @error('codigo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <!-- Repite esta estructura para Nombre, Precio, etc. -->
    </div>
    <button type="submit" class="btn btn-primary mt-3">Guardar</button>
</form>