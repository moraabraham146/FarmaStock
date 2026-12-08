@extends('layouts.base')

@section('title', 'Categorías')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Categorías</h1>
        <a href="{{ route('categorias.create') }}" class="btn btn-primary">+ Nueva categoría</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categorias as $categoria)
                        <tr>
                            <td>{{ $categoria->nombre }}</td>
                            <td>{{ $categoria->descripcion ?? '—' }}</td>
                            <td class="text-end">
                                <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-sm btn-secondary">Editar</a>
                                <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar {{ $categoria->nombre }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-secondary">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">No hay categorías registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection