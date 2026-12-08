@extends('layouts.base')

@section('title', 'Movimientos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 bg-white bg-opacity-75 rounded p-2 mb-0">Movimientos de inventario</h1>
        <a href="{{ route('movimientos.create') }}" class="btn btn-success">+ Registrar movimiento</a>
    </div>

    <div class="btn-group mb-3" role="group" aria-label="Filtrar por tipo">
        <button type="button" class="btn btn-light active" data-filtro="todos">Todos</button>
        <button type="button" class="btn btn-light" data-filtro="entrada">Entradas</button>
        <button type="button" class="btn btn-light" data-filtro="salida">Salidas</button>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Medicina</th>
                        <th>Lote</th>
                        <th>Proveedor</th>
                        <th class="text-end">Cantidad</th>
                        <th class="text-end">Precio</th>
                        <th>Motivo</th>
                        <th>Usuario</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movimientos as $movimiento)
                        <tr data-tipo="{{ $movimiento->tipo }}">
                            <td class="text-nowrap">{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if ($movimiento->tipo === 'entrada')
                                    <span class="badge bg-success">Entrada</span>
                                @else
                                    <span class="badge bg-danger">Salida</span>
                                @endif
                            </td>
                            <td>{{ $movimiento->medicina->nombre }}</td>
                            <td>{{ $movimiento->lote->numero_lote ?? '—' }}</td>
                            <td>{{ $movimiento->proveedor->razon_social ?? '—' }}</td>
                            <td class="text-end fw-semibold {{ $movimiento->tipo === 'entrada' ? 'text-success' : 'text-danger' }}">
                                {{ $movimiento->tipo === 'entrada' ? '+' : '−' }}{{ $movimiento->cantidad }}
                            </td>
                            <td class="text-end">
                                {{ $movimiento->precio_costo_venta !== null ? '$' . number_format($movimiento->precio_costo_venta, 2) : '—' }}
                            </td>
                            <td>{{ $movimiento->motivo }}</td>
                            <td>{{ $movimiento->user->name ?? '—' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('movimientos.edit', $movimiento->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('movimientos.destroy', $movimiento->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Se eliminará el movimiento y se revertirá su efecto en el stock. ¿Continuar?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No hay movimientos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-filtro]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('[data-filtro]').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                document.querySelectorAll('tbody tr[data-tipo]').forEach(function (fila) {
                    fila.hidden = btn.dataset.filtro !== 'todos' && fila.dataset.tipo !== btn.dataset.filtro;
                });
            });
        });
    </script>
@endsection