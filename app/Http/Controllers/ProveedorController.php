<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controlador ProveedorController
 *
 * Orquesta las operaciones CRUD para el directorio de proveedores.
 */
class ProveedorController extends Controller
{
    /**
     * Muestra el listado de proveedores registrados.
     */
    public function index(): View
    {
        $proveedores = Proveedor::orderBy('razon_social')->get();

        return view('proveedores.index', compact('proveedores'));
    }

    /**
     * Muestra el formulario para registrar un nuevo proveedor.
     */
    public function create(): View
    {
        return view('proveedores.create');
    }

    /**
     * Almacena un nuevo proveedor en la base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rif' => ['required', 'string', 'max:20', Rule::unique('proveedores', 'rif')],
            'razon_social' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:25'],
            'correo' => ['nullable', 'email', 'max:100'],
            'direccion' => ['nullable', 'string'],
        ]);

        Proveedor::create($validated);

        return redirect()
            ->route('proveedores.index')
            ->with('success', 'Proveedor registrado exitosamente.');
    }

    /**
     * Redirige al formulario de edición del proveedor solicitado.
     */
    public function show(Proveedor $proveedor): RedirectResponse
    {
        return redirect()->route('proveedores.edit', $proveedor);
    }

    /**
     * Muestra el formulario de edición para un proveedor existente.
     */
    public function edit(Proveedor $proveedor): View
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    /**
     * Actualiza los datos de un proveedor existente.
     */
    public function update(Request $request, Proveedor $proveedor): RedirectResponse
    {
        $validated = $request->validate([
            'rif' => ['required', 'string', 'max:20', Rule::unique('proveedores', 'rif')->ignore($proveedor->id)],
            'razon_social' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:25'],
            'correo' => ['nullable', 'email', 'max:100'],
            'direccion' => ['nullable', 'string'],
        ]);

        $proveedor->update($validated);

        return redirect()
            ->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    /**
     * Elimina un proveedor del directorio.
     */
    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        $proveedor->delete();

        return redirect()
            ->route('proveedores.index')
            ->with('success', 'Proveedor eliminado correctamente.');
    }
}
