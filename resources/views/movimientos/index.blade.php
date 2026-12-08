@extends('layouts.base')

@section('title', 'Movimientos')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-0">Movimientos de Almacén (Entradas y Salidas)</h3>
                <p class="text-muted mb-0">Registro histórico de transacciones de inventario.</p>
            </div>
            <a href="{{ route('movimientos.create') }}" class="btn btn-primary">
                + Registrar Movimiento
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Medicina</th>
                        <th>Proveedor</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Motivo</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movimientos as $movimiento)
                        <tr>
                            <td class="text-nowrap">{{ $movimiento->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td>
                                @if ($movimiento->tipo === 'entrada')
                                    <span class="badge bg-success">Entrada</span>
                                @else
                                    <span class="badge bg-danger">Salida</span>
                                @endif
                            </td>
                            <td>{{ $movimiento->medicina->nombre ?? 'Medicina eliminada' }}</td>
                            <td>{{ $movimiento->proveedor->razon_social ?? '—' }}</td>
                            <td class="fw-semibold">{{ $movimiento->cantidad }}</td>
                            <td>
                                {{ $movimiento->precio_costo_venta !== null ? '$' . number_format((float) $movimiento->precio_costo_venta, 2) : '—' }}
                            </td>
                            <td>{{ $movimiento->motivo }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('movimientos.edit', $movimiento) }}" class="btn btn-sm btn-warning">
                                    Editar
                                </a>
                                <form action="{{ route('movimientos.destroy', $movimiento) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar este movimiento y revertir el stock?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No hay movimientos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
