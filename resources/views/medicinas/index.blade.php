@extends('layouts.base')

@section('title', 'Medicinas')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-3">Medicinas</h3>
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($medicinas as $medicina)
                <tr>
                    <td>{{ $medicina->codigo }}</td>
                    <td>{{ $medicina->nombre }}</td>
                    <td>{{ $medicina->categoria->nombre ?? 'Sin categoría' }}</td>
                    <td>
                        <a href="{{ route('medicinas.edit', $medicina->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('medicinas.destroy', $medicina->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection