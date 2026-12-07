@extends('layouts.base')

@section('title', 'Editar Movimiento')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-3">Editar Movimiento de Inventario</h3>

        <form action="{{ route('movimientos.update', $movimiento) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="medicina_id" class="form-label">Medicina <span class="text-danger">*</span></label>
                    <select name="medicina_id" id="medicina_id"
                            class="form-select @error('medicina_id') is-invalid @enderror" required>
                        <option value="">Seleccione una medicina...</option>
                        @foreach ($medicinas as $medicina)
                            <option value="{{ $medicina->id }}" @selected(old('medicina_id', $movimiento->medicina_id) == $medicina->id)>
                                {{ $medicina->nombre }} ({{ $medicina->codigo }}) — Stock: {{ $medicina->stock_total }}
                            </option>
                        @endforeach
                    </select>
                    @error('medicina_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                    <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                        <option value="entrada" @selected(old('tipo', $movimiento->tipo) === 'entrada')>Entrada</option>
                        <option value="salida" @selected(old('tipo', $movimiento->tipo) === 'salida')>Salida</option>
                    </select>
                    @error('tipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="cantidad" class="form-label">Cantidad <span class="text-danger">*</span></label>
                    <input type="number" min="1" name="cantidad" id="cantidad"
                           class="form-control @error('cantidad') is-invalid @enderror"
                           value="{{ old('cantidad', $movimiento->cantidad) }}" required>
                    @error('cantidad')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="proveedor_id" class="form-label">Proveedor (opcional)</label>
                    <select name="proveedor_id" id="proveedor_id"
                            class="form-select @error('proveedor_id') is-invalid @enderror">
                        <option value="">Sin proveedor / Venta directa</option>
                        @foreach ($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}" @selected(old('proveedor_id', $movimiento->proveedor_id) == $proveedor->id)>
                                {{ $proveedor->razon_social }} ({{ $proveedor->rif }})
                            </option>
                        @endforeach
                    </select>
                    @error('proveedor_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="precio_costo_venta" class="form-label">Precio Costo / Venta</label>
                    <input type="number" step="0.01" min="0" name="precio_costo_venta" id="precio_costo_venta"
                           class="form-control @error('precio_costo_venta') is-invalid @enderror"
                           value="{{ old('precio_costo_venta', $movimiento->precio_costo_venta) }}" placeholder="0.00">
                    @error('precio_costo_venta')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="lote_id" class="form-label">Lote (opcional)</label>
                    <select name="lote_id" id="lote_id" class="form-select @error('lote_id') is-invalid @enderror">
                        <option value="">Sin lote específico</option>
                        @foreach ($lotes as $lote)
                            <option value="{{ $lote->id }}" @selected(old('lote_id', $movimiento->lote_id) == $lote->id)>
                                {{ $lote->numero_lote }} — {{ $lote->medicina->nombre ?? '' }} (Vence: {{ $lote->fecha_vencimiento->format('d/m/Y') }})
                            </option>
                        @endforeach
                    </select>
                    @error('lote_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="motivo" class="form-label">Motivo <span class="text-danger">*</span></label>
                    <input type="text" maxlength="150" name="motivo" id="motivo"
                           class="form-control @error('motivo') is-invalid @enderror"
                           value="{{ old('motivo', $movimiento->motivo) }}" required>
                    @error('motivo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="observacion" class="form-label">Observación</label>
                    <textarea name="observacion" id="observacion" rows="1"
                              class="form-control @error('observacion') is-invalid @enderror">{{ old('observacion', $movimiento->observacion) }}</textarea>
                    @error('observacion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Actualizar Movimiento</button>
                <a href="{{ route('movimientos.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
