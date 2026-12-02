@extends('layouts.base')

@section('title', 'Almacén')

@section('content')
    @php
        $totalUnidades = $medicinas->sum('stock_total');
        $stockBajo = $medicinas->filter(fn ($m) => $m->stock_total < $m->stock_minimo)->count();
        $lotesPorVencer = $medicinas->flatMap(fn ($m) => $m->lotes)
            ->filter(fn ($l) => $l->cantidad_actual > 0
                && \Carbon\Carbon::parse($l->fecha_vencimiento)->lte(now()->addDays(60)))
            ->count();
    @endphp

    <h1 class="h3">Almacén</h1>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="fs-2 fw-bold">{{ $medicinas->count() }}</div>
                    <div class="text-muted small">Medicinas</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="fs-2 fw-bold">{{ $totalUnidades }}</div>
                    <div class="text-muted small">Unidades en stock</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="fs-2 fw-bold text-danger">{{ $stockBajo }}</div>
                    <div class="text-muted small">Con stock bajo</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="fs-2 fw-bold text-warning">{{ $lotesPorVencer }}</div>
                    <div class="text-muted small">Lotes por vencer (60 días)</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Medicina</th>
                        <th>Categoría</th>
                        <th class="text-end">Stock</th>
                        <th class="text-end">Mínimo</th>
                        <th>Estado</th>
                        <th>Próximo vencimiento</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($medicinas as $medicina)
                        @php
                            $proximo = $medicina->lotes
                                ->where('cantidad_actual', '>', 0)
                                ->sortBy('fecha_vencimiento')
                                ->first();
                        @endphp
                        <tr>
                            <td>{{ $medicina->codigo }}</td>
                            <td>{{ $medicina->nombre }}</td>
                            <td>{{ $medicina->categoria->nombre }}</td>
                            <td class="text-end">{{ $medicina->stock_total }}</td>
                            <td class="text-end">{{ $medicina->stock_minimo }}</td>
                            <td>
                                @if ($medicina->stock_total == 0)
                                    <span class="badge bg-secondary">Sin stock</span>
                                @elseif ($medicina->stock_total < $medicina->stock_minimo)
                                    <span class="badge bg-secondary">Stock bajo</span>
                                @else
                                    <span class="badge bg-secondary">Normal</span>
                                @endif
                            </td>
                            <td>
                                @if ($proximo)
                                    @php $vence = \Carbon\Carbon::parse($proximo->fecha_vencimiento); @endphp
                                    {{ $vence->format('d/m/Y') }}
                                    @if ($vence->isPast())
                                        <span class="badge bg-danger">Vencido</span>
                                    @elseif ($vence->lte(now()->addDays(60)))
                                        <span class="badge bg-secondary">Por vencer</span>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No hay medicinas en el almacén.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection