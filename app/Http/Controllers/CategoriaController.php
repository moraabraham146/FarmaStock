<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controlador CategoriaController
 *
 * Orquesta las operaciones CRUD para las categorías de medicamentos.
 */
class CategoriaController extends Controller
{
    /**
     * Muestra el listado de categorías.
     */
    public function index(): View
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('categorias.index', compact('categorias'));
    }

    /**
     * Muestra el formulario para crear una nueva categoría.
     */
    public function create(): View
    {
        return view('categorias.create');
    }

    /**
     * Almacena una nueva categoría.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('categorias', 'nombre')],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        Categoria::create($validated);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría creada con éxito.');
    }

    /**
     * Redirige a la vista de edición de la categoría solicitada.
     */
    public function show(Categoria $categoria): RedirectResponse
    {
        return redirect()->route('categorias.edit', $categoria);
    }

    /**
     * Muestra el formulario de edición para una categoría existente.
     */
    public function edit(Categoria $categoria): View
    {
        return view('categorias.edit', compact('categoria'));
    }

    /**
     * Actualiza una categoría existente.
     */
    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('categorias', 'nombre')->ignore($categoria->id)],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        $categoria->update($validated);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    /**
     * Elimina una categoría si no posee medicinas asociadas.
     */
    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->medicinas()->exists()) {
            return redirect()
                ->route('categorias.index')
                ->with('error', 'No se puede eliminar la categoría porque tiene medicinas asociadas.');
        }

        try {
            $categoria->delete();
        } catch (QueryException) {
            return redirect()
                ->route('categorias.index')
                ->with('error', 'No se puede eliminar la categoría porque está asociada a registros de medicinas.');
        }

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}
