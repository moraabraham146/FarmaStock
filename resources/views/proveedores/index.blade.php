@extends('layouts.base')

@section('title', 'Proveedores')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-0">Gestión de Proveedores</h3>
                <p class="text-muted mb-0">Directorio de laboratorios y distribuidores.</p>
            </div>
            <a href="{{ route('proveedores.create') }}" class="btn btn-primary">
                + Nuevo Proveedor
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>RIF</th>
                        <th>Razón Social</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Dirección</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proveedores as $proveedor)
                        <tr>
                            <td class="fw-semibold">{{ $proveedor->rif }}</td>
                            <td>{{ $proveedor->razon_social }}</td>
                            <td>{{ $proveedor->telefono ?? '—' }}</td>
                            <td>{{ $proveedor->correo ?? '—' }}</td>
                            <td>{{ $proveedor->direccion ?? '—' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-sm btn-warning">
                                    Editar
                                </a>
                                <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar este proveedor?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No hay proveedores registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
