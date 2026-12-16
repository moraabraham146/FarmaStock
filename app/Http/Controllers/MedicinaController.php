<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Medicina;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controlador MedicinaController
 *
 * Orquesta las operaciones CRUD para FarmaStock.
 * Implementa validaciones estrictas y control transaccional ACID.
 */
class MedicinaController extends Controller
{
    /**
     * Muestra el listado de medicinas.
     */
    public function index(): View
    {
        $medicinas = Medicina::with('categoria')->orderBy('created_at', 'desc')->get();

        return view('medicinas.index', compact('medicinas'));
    }

    /**
     * Muestra la vista general de almacén con medicinas, categorías y lotes.
     */
    public function inventario(): View
    {
        $medicinas = Medicina::with(['categoria', 'lotes'])
            ->orderBy('nombre')
            ->get();

        return view('almacen.index', compact('medicinas'));
    }

    /**
     * Muestra formulario de creación.
     */
    public function create(): View
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('medicinas.create', compact('categorias'));
    }

    /**
     * Almacena una nueva medicina con validación completa.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'codigo' => ['required', 'string', 'max:50', Rule::unique('medicinas', 'codigo')],
            'nombre' => ['required', 'string', 'max:150'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'principio_activo' => ['nullable', 'string', 'max:150'],
            'presentacion' => ['required', 'string', 'max:80'],
            'laboratorio' => ['nullable', 'string', 'max:100'],
            'precio_unitario' => ['required', 'numeric', 'min:0'],
            'stock_minimo' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::beginTransaction();

        try {
            Medicina::create([
                'codigo' => $validated['codigo'],
                'nombre' => $validated['nombre'],
                'categoria_id' => $validated['categoria_id'],
                'principio_activo' => $validated['principio_activo'] ?? null,
                'presentacion' => $validated['presentacion'],
                'laboratorio' => $validated['laboratorio'] ?? null,
                'precio_unitario' => $validated['precio_unitario'],
                'stock_minimo' => $validated['stock_minimo'] ?? 5,
                'stock_total' => 0,
                // boolean() interpreta correctamente '0'/'1' (incluyendo el input hidden del formulario).
                'requiere_recipe' => $request->boolean('requiere_recipe'),
            ]);

            DB::commit();

            return redirect()->route('medicinas.index')->with('success', 'Medicina registrada exitosamente.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Error al registrar: '.$e->getMessage()])->withInput();
        }
    }

    /**
     * Muestra el detalle de una medicina junto con su categoría y lotes.
     */
    public function show(int|string $id): View
    {
        $medicina = Medicina::with(['categoria', 'lotes'])->findOrFail($id);

        return view('medicinas.show', compact('medicina'));
    }

    /**
     * Muestra formulario de edición.
     */
    public function edit(int|string $id): View
    {
        $medicina = Medicina::findOrFail($id);
        $categorias = Categoria::orderBy('nombre')->get();

        return view('medicinas.edit', compact('medicina', 'categorias'));
    }

    /**
     * Actualiza medicina con validación robusta.
     */
    public function update(Request $request, int|string $id): RedirectResponse
    {
        $medicina = Medicina::findOrFail($id);

        $validated = $request->validate([
            'codigo' => ['required', 'string', 'max:50', Rule::unique('medicinas', 'codigo')->ignore($medicina->id)],
            'nombre' => ['required', 'string', 'max:150'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'principio_activo' => ['nullable', 'string', 'max:150'],
            'presentacion' => ['required', 'string', 'max:80'],
            'laboratorio' => ['nullable', 'string', 'max:100'],
            'precio_unitario' => ['required', 'numeric', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
        ]);

        $medicina->update([
            'codigo' => $validated['codigo'],
            'nombre' => $validated['nombre'],
            'categoria_id' => $validated['categoria_id'],
            'principio_activo' => $validated['principio_activo'] ?? null,
            'presentacion' => $validated['presentacion'],
            'laboratorio' => $validated['laboratorio'] ?? null,
            'precio_unitario' => $validated['precio_unitario'],
            'stock_minimo' => $validated['stock_minimo'],
            'requiere_recipe' => $request->boolean('requiere_recipe'),
        ]);

        return redirect()->route('medicinas.index')->with('success', 'Medicina actualizada correctamente.');
    }

    /**
     * Elimina registro.
     */
    public function destroy(int|string $id): RedirectResponse
    {
        Medicina::findOrFail($id)->delete();

        return redirect()->route('medicinas.index')->with('success', 'Medicina eliminada.');
    }
}
