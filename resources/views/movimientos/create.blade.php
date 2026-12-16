@extends('layouts.base')

@section('title', 'Registrar movimiento')

@section('content')
    <h1 class="h3 mb-3">Registrar movimiento</h1>

    <form action="{{ route('movimientos.store') }}" method="POST" class="card card-body border-0">
        @csrf

        <div class="row g-3">
            <div class="col-md-4">
                <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                <select name="tipo" id="tipo" required class="form-select @error('tipo') is-invalid @enderror">
                    <option value="">Seleccione...</option>
                    <option value="entrada" @selected(old('tipo') === 'entrada')>Entrada</option>
                    <option value="salida" @selected(old('tipo') === 'salida')>Salida</option>
                </select>
                @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-8">
                <label for="medicina_id" class="form-label">Medicina <span class="text-danger">*</span></label>
                <select name="medicina_id" id="medicina_id" required class="form-select @error('medicina_id') is-invalid @enderror">
                    <option value="">Seleccione...</option>
                    @foreach ($medicinas as $medicina)
                        <option value="{{ $medicina->id }}" @selected(old('medicina_id') == $medicina->id)>
                            {{ $medicina->codigo }} · {{ $medicina->nombre }} (stock: {{ $medicina->stock_total }})
                        </option>
                    @endforeach
                </select>
                @error('medicina_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="lote_id" class="form-label">Lote (opcional)</label>
                <select name="lote_id" id="lote_id" class="form-select @error('lote_id') is-invalid @enderror">
                    <option value="">Sin lote</option>
                    @foreach ($lotes as $lote)
                        <option value="{{ $lote->id }}" data-medicina="{{ $lote->medicina_id }}"
                                @selected(old('lote_id') == $lote->id)>
                            {{ $lote->numero_lote }} · vence {{ $lote->fecha_vencimiento->format('d/m/Y') }} · disp: {{ $lote->cantidad_actual }}
                        </option>
                    @endforeach
                </select>
                @error('lote_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Solo se muestran los lotes de la medicina elegida.</div>
            </div>

            <div class="col-md-6" id="proveedor_box">
                <label for="proveedor_id" class="form-label">Proveedor</label>
                <select name="proveedor_id" id="proveedor_id" class="form-select @error('proveedor_id') is-invalid @enderror">
                    <option value="">Sin proveedor</option>
                    @foreach ($proveedores as $proveedor)
                        <option value="{{ $proveedor->id }}" @selected(old('proveedor_id') == $proveedor->id)>
                            {{ $proveedor->razon_social }}
                        </option>
                    @endforeach
                </select>
                @error('proveedor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 solo-entrada">
                <label for="numero_lote" class="form-label">N.º de lote (nuevo o existente)</label>
                <input type="text" name="numero_lote" id="numero_lote" maxlength="60"
                       class="form-control @error('numero_lote') is-invalid @enderror"
                       value="{{ old('numero_lote') }}">
                @error('numero_lote') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 solo-entrada">
                <label for="fecha_vencimiento" class="form-label">Fecha de vencimiento</label>
                <input type="date" name="fecha_vencimiento" id="fecha_vencimiento"
                       class="form-control @error('fecha_vencimiento') is-invalid @enderror"
                       value="{{ old('fecha_vencimiento') }}">
                @error('fecha_vencimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Obligatoria si indicas un número de lote.</div>
            </div>

            <div class="col-md-4">
                <label for="cantidad" class="form-label">Cantidad <span class="text-danger">*</span></label>
                <input type="number" min="1" name="cantidad" id="cantidad" required
                       class="form-control @error('cantidad') is-invalid @enderror"
                       value="{{ old('cantidad') }}">
                @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label for="precio_costo_venta" class="form-label" id="precio_label">Precio costo / venta</label>
                <input type="number" step="0.01" min="0" name="precio_costo_venta" id="precio_costo_venta"
                       class="form-control @error('precio_costo_venta') is-invalid @enderror"
                       value="{{ old('precio_costo_venta') }}">
                @error('precio_costo_venta') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label for="motivo" class="form-label">Motivo <span class="text-danger">*</span></label>
                <input type="text" name="motivo" id="motivo" maxlength="150" required list="motivos"
                       class="form-control @error('motivo') is-invalid @enderror"
                       value="{{ old('motivo') }}">
                <datalist id="motivos">
                    <option value="Compra a proveedor">
                    <option value="Devolución">
                    <option value="Venta">
                    <option value="Merma">
                    <option value="Vencimiento">
                    <option value="Ajuste de inventario">
                </datalist>
                @error('motivo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="observacion" class="form-label">Observación</label>
                <textarea name="observacion" id="observacion" rows="2"
                          class="form-control @error('observacion') is-invalid @enderror">{{ old('observacion') }}</textarea>
                @error('observacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-secondary">Registrar</button>
            <a href="{{ route('movimientos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>

    @include('movimientos._scripts')
@endsection