<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Medicina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
    public function index()
    {
        $medicinas = Medicina::with('categoria')->orderBy('created_at', 'desc')->get();

        return view('medicinas.index', compact('medicinas'));
    }

    /**
     * Muestra formulario de creación.
     */
    public function create()
    {
        $categorias = Categoria::all();

        return view('medicinas.create', compact('categorias'));
    }

    /**
     * Almacena una nueva medicina con validación completa.
     */
    public function store(Request $request)
    {
        // 1. Validación estricta incluyendo campos obligatorios faltantes
        $request->validate([
            'codigo' => 'required|unique:medicinas,codigo|max:50',
            'nombre' => 'required|max:150',
            'categoria_id' => 'required|exists:categorias,id',
            'principio_activo' => 'required|max:150',
            'presentacion' => 'required|max:80',
            'laboratorio' => 'required|max:100',
            'precio_unitario' => 'required|numeric|min:0',
            'stock_minimo' => 'nullable|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            Medicina::create([
                'codigo' => $request->codigo,
                'nombre' => $request->nombre,
                'categoria_id' => $request->categoria_id,
                'principio_activo' => $request->principio_activo,
                'presentacion' => $request->presentacion,
                'laboratorio' => $request->laboratorio,
                'precio_unitario' => $request->precio_unitario,
                'stock_minimo' => $request->stock_minimo ?? 5,
                'stock_total' => 0,
                // Si el checkbox está marcado, retorna true, de lo contrario false
                'requiere_recipe' => $request->has('requiere_recipe'),
            ]);

            DB::commit();

            return redirect()->route('medicinas.index')->with('success', 'Medicina registrada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Error al registrar: '.$e->getMessage()])->withInput();
        }
    }

    /**
     * Muestra formulario de edición.
     */
    public function edit($id)
    {
        $medicina = Medicina::findOrFail($id);
        $categorias = Categoria::all();

        return view('medicinas.edit', compact('medicina', 'categorias'));
    }

    /**
     * Actualiza medicina con validación robusta.
     */
    public function update(Request $request, $id)
    {
        $medicina = Medicina::findOrFail($id);

        // Validación para update incluyendo campos faltantes
        $request->validate([
            'codigo' => 'required|max:50|unique:medicinas,codigo,'.$medicina->id,
            'nombre' => 'required|max:150',
            'categoria_id' => 'required|exists:categorias,id',
            'principio_activo' => 'required|max:150',
            'presentacion' => 'required|max:80',
            'laboratorio' => 'required|max:100',
            'precio_unitario' => 'required|numeric|min:0',
            'stock_minimo' => 'required|integer|min:0', // Aseguramos que tome el valor de la vista
        ]);

        $medicina->update([
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
            'categoria_id' => $request->categoria_id,
            'principio_activo' => $request->principio_activo,
            'presentacion' => $request->presentacion,
            'laboratorio' => $request->laboratorio,
            'precio_unitario' => $request->precio_unitario,
            'stock_minimo' => $request->stock_minimo, // Ahora sí guarda el valor de edición
            'requiere_recipe' => $request->has('requiere_recipe'),
        ]);

        return redirect()->route('medicinas.index')->with('success', 'Medicina actualizada correctamente.');
    }

    /**
     * Elimina registro.
     */
    public function destroy($id)
    {
        Medicina::findOrFail($id)->delete();

        return redirect()->route('medicinas.index')->with('success', 'Medicina eliminada.');
    }
}
