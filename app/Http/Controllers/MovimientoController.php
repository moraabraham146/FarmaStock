<?php

namespace App\Http\Controllers;

use App\Models\Lote;
use App\Models\Medicina;
use App\Models\MovimientoInventario;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Controlador MovimientoController
 *
 * Orquesta las operaciones CRUD para los movimientos de entrada y salida de inventario,
 * manteniendo sincronizado el stock de medicinas y lotes de forma transaccional.
 */
class MovimientoController extends Controller
{
    /**
     * Muestra el listado histórico de movimientos de inventario.
     */
    public function index(): View
    {
        $movimientos = MovimientoInventario::with(['medicina', 'lote', 'proveedor', 'user'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('movimientos.index', compact('movimientos'));
    }

    /**
     * Muestra el formulario para registrar un nuevo movimiento.
     */
    public function create(): View
    {
        $medicinas = Medicina::orderBy('nombre')->get();
        $proveedores = Proveedor::orderBy('razon_social')->get();
        $lotes = Lote::with('medicina')->orderBy('fecha_vencimiento')->get();

        return view('movimientos.create', compact('medicinas', 'proveedores', 'lotes'));
    }

    /**
     * Registra un nuevo movimiento de inventario y actualiza el stock.
     *
     * En entradas con número de lote, crea o actualiza el lote correspondiente
     * dentro de la misma transacción de base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMovimiento($request);

        DB::beginTransaction();

        try {
            $medicina = Medicina::query()->lockForUpdate()->findOrFail($validated['medicina_id']);
            $lote = null;

            if ($validated['tipo'] === 'entrada' && ! empty($validated['numero_lote'])) {
                $lote = Lote::query()->updateOrCreate(
                    [
                        'medicina_id' => $medicina->id,
                        'numero_lote' => $validated['numero_lote'],
                    ],
                    [
                        'fecha_vencimiento' => $validated['fecha_vencimiento'],
                    ]
                );

                // Recargamos con bloqueo para obtener el cantidad_actual real antes de incrementarlo.
                $lote = Lote::query()->lockForUpdate()->findOrFail($lote->id);
            } else {
                $lote = $this->resolveLockedLote($validated['lote_id'] ?? null, $medicina->id);
            }

            $delta = $validated['tipo'] === 'entrada'
                ? (int) $validated['cantidad']
                : -(int) $validated['cantidad'];

            if (($medicina->stock_total + $delta) < 0) {
                throw ValidationException::withMessages([
                    'cantidad' => "Stock insuficiente para {$medicina->nombre}. Disponible: {$medicina->stock_total}.",
                ]);
            }

            if ($lote !== null && ($lote->cantidad_actual + $delta) < 0) {
                throw ValidationException::withMessages([
                    'lote_id' => "Stock insuficiente en el lote {$lote->numero_lote}. Disponible: {$lote->cantidad_actual}.",
                ]);
            }

            MovimientoInventario::create([
                'medicina_id' => $medicina->id,
                'lote_id' => $lote?->id,
                'proveedor_id' => $validated['proveedor_id'] ?? null,
                'user_id' => $this->resolveUserId(),
                'tipo' => $validated['tipo'],
                'cantidad' => (int) $validated['cantidad'],
                'precio_costo_venta' => $validated['precio_costo_venta'] ?? null,
                'motivo' => $validated['motivo'],
                'observacion' => $validated['observacion'] ?? null,
            ]);

            $medicina->stock_total += $delta;
            $medicina->save();

            if ($lote !== null) {
                $lote->cantidad_actual += $delta;
                $lote->save();
            }

            DB::commit();

            return redirect()
                ->route('movimientos.index')
                ->with('success', 'Movimiento de inventario registrado y stock actualizado.');
        } catch (ValidationException $e) {
            DB::rollBack();

            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withErrors(['error' => 'Error al procesar movimiento: '.$e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Redirige al formulario de edición del movimiento solicitado.
     */
    public function show(MovimientoInventario $movimiento): RedirectResponse
    {
        return redirect()->route('movimientos.edit', $movimiento);
    }

    /**
     * Muestra el formulario para editar un movimiento existente.
     */
    public function edit(MovimientoInventario $movimiento): View
    {
        $medicinas = Medicina::orderBy('nombre')->get();
        $proveedores = Proveedor::orderBy('razon_social')->get();
        $lotes = Lote::with('medicina')->orderBy('fecha_vencimiento')->get();

        return view('movimientos.edit', compact('movimiento', 'medicinas', 'proveedores', 'lotes'));
    }

    /**
     * Actualiza un movimiento existente recalculando el impacto en el stock.
     */
    public function update(Request $request, MovimientoInventario $movimiento): RedirectResponse
    {
        $validated = $this->validateMovimiento($request);

        DB::transaction(function () use ($validated, $movimiento): void {
            $lockedMovimiento = MovimientoInventario::query()->lockForUpdate()->findOrFail($movimiento->id);

            $oldMedicina = Medicina::query()->lockForUpdate()->findOrFail($lockedMovimiento->medicina_id);
            $newMedicina = $oldMedicina->id === (int) $validated['medicina_id']
                ? $oldMedicina
                : Medicina::query()->lockForUpdate()->findOrFail($validated['medicina_id']);

            $oldLote = $lockedMovimiento->lote_id !== null
                ? Lote::query()->lockForUpdate()->find($lockedMovimiento->lote_id)
                : null;

            $newLote = $this->resolveLockedLote(
                $validated['lote_id'] ?? null,
                $newMedicina->id,
                $oldLote
            );

            // Revertir efecto anterior y aplicar nuevo efecto sobre medicinas
            $oldDelta = $lockedMovimiento->tipo === 'entrada'
                ? -(int) $lockedMovimiento->cantidad
                : (int) $lockedMovimiento->cantidad;

            $newDelta = $validated['tipo'] === 'entrada'
                ? (int) $validated['cantidad']
                : -(int) $validated['cantidad'];

            $oldMedicina->stock_total += $oldDelta;
            $newMedicina->stock_total += $newDelta;

            if ($oldMedicina->stock_total < 0) {
                throw ValidationException::withMessages([
                    'cantidad' => "No se puede ajustar el movimiento porque el stock de {$oldMedicina->nombre} quedaría negativo.",
                ]);
            }

            if ($newMedicina->stock_total < 0) {
                throw ValidationException::withMessages([
                    'cantidad' => "Stock insuficiente para {$newMedicina->nombre}. Disponible: ".($newMedicina->stock_total - $newDelta).'.',
                ]);
            }

            if ($oldLote !== null) {
                $oldLote->cantidad_actual += $oldDelta;
            }

            if ($newLote !== null) {
                $newLote->cantidad_actual += $newDelta;
            }

            if ($oldLote !== null && $oldLote->cantidad_actual < 0) {
                throw ValidationException::withMessages([
                    'lote_id' => "El stock del lote {$oldLote->numero_lote} quedaría negativo.",
                ]);
            }

            if ($newLote !== null && $newLote->cantidad_actual < 0) {
                throw ValidationException::withMessages([
                    'lote_id' => "Stock insuficiente en el lote {$newLote->numero_lote}.",
                ]);
            }

            $oldMedicina->save();
            if ($newMedicina->id !== $oldMedicina->id) {
                $newMedicina->save();
            }

            if ($oldLote !== null) {
                $oldLote->save();
            }
            if ($newLote !== null && $newLote->id !== $oldLote?->id) {
                $newLote->save();
            }

            $lockedMovimiento->update([
                'medicina_id' => $newMedicina->id,
                'lote_id' => $newLote?->id,
                'proveedor_id' => $validated['proveedor_id'] ?? null,
                'tipo' => $validated['tipo'],
                'cantidad' => (int) $validated['cantidad'],
                'precio_costo_venta' => $validated['precio_costo_venta'] ?? null,
                'motivo' => $validated['motivo'],
                'observacion' => $validated['observacion'] ?? null,
            ]);
        });

        return redirect()
            ->route('movimientos.index')
            ->with('success', 'Movimiento actualizado y stock recalculado correctamente.');
    }

    /**
     * Elimina un movimiento y revierte su impacto en el stock.
     */
    public function destroy(MovimientoInventario $movimiento): RedirectResponse
    {
        try {
            DB::transaction(function () use ($movimiento): void {
                $lockedMovimiento = MovimientoInventario::query()->lockForUpdate()->findOrFail($movimiento->id);
                $medicina = Medicina::query()->lockForUpdate()->findOrFail($lockedMovimiento->medicina_id);
                $lote = $lockedMovimiento->lote_id !== null
                    ? Lote::query()->lockForUpdate()->find($lockedMovimiento->lote_id)
                    : null;

                $reverseDelta = $lockedMovimiento->tipo === 'entrada'
                    ? -(int) $lockedMovimiento->cantidad
                    : (int) $lockedMovimiento->cantidad;

                if (($medicina->stock_total + $reverseDelta) < 0) {
                    throw ValidationException::withMessages([
                        'error' => "No se puede eliminar la entrada porque parte del stock de {$medicina->nombre} ya fue consumido.",
                    ]);
                }

                if ($lote !== null && ($lote->cantidad_actual + $reverseDelta) < 0) {
                    throw ValidationException::withMessages([
                        'error' => "No se puede eliminar la entrada porque el lote {$lote->numero_lote} ya consumió parte de su stock.",
                    ]);
                }

                $medicina->stock_total += $reverseDelta;
                $medicina->save();

                if ($lote !== null) {
                    $lote->cantidad_actual += $reverseDelta;
                    $lote->save();
                }

                $lockedMovimiento->delete();
            });
        } catch (ValidationException $e) {
            return redirect()
                ->route('movimientos.index')
                ->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()
            ->route('movimientos.index')
            ->with('success', 'Movimiento eliminado y stock revertido correctamente.');
    }

    /**
     * Valida los datos de entrada para crear o actualizar un movimiento.
     *
     * @return array<string, mixed>
     */
    protected function validateMovimiento(Request $request): array
    {
        return $request->validate([
            'medicina_id' => ['required', 'integer', 'exists:medicinas,id'],
            'lote_id' => ['nullable', 'integer', 'exists:lotes,id'],
            'numero_lote' => ['nullable', 'string', 'max:60'],
            'fecha_vencimiento' => ['nullable', 'date', 'required_with:numero_lote'],
            'proveedor_id' => ['nullable', 'integer', 'exists:proveedores,id'],
            'tipo' => ['required', Rule::in(['entrada', 'salida'])],
            'cantidad' => ['required', 'integer', 'min:1'],
            'precio_costo_venta' => ['nullable', 'numeric', 'min:0'],
            'motivo' => ['required', 'string', 'max:150'],
            'observacion' => ['nullable', 'string'],
        ]);
    }

    /**
     * Obtiene y bloquea el lote seleccionado validando que pertenezca a la medicina.
     */
    protected function resolveLockedLote(mixed $loteId, int $medicinaId, ?Lote $alreadyLocked = null): ?Lote
    {
        if ($loteId === null || $loteId === '') {
            return null;
        }

        $loteId = (int) $loteId;
        $lote = ($alreadyLocked !== null && $alreadyLocked->id === $loteId)
            ? $alreadyLocked
            : Lote::query()->lockForUpdate()->findOrFail($loteId);

        if ($lote->medicina_id !== $medicinaId) {
            throw ValidationException::withMessages([
                'lote_id' => 'El lote seleccionado no corresponde a la medicina indicada.',
            ]);
        }

        return $lote;
    }

    /**
     * Obtiene el usuario autenticado o asegura un usuario operativo por defecto.
     */
    protected function resolveUserId(): int
    {
        $authId = auth()->id();

        if ($authId !== null) {
            return (int) $authId;
        }

        $existingUserId = User::query()->value('id');

        if ($existingUserId !== null) {
            return (int) $existingUserId;
        }

        $defaultUser = User::query()->create([
            'name' => 'Administrador',
            'email' => 'admin@farmastock.local',
            'password' => Hash::make('password'),
        ]);

        return (int) $defaultUser->id;
    }
}
