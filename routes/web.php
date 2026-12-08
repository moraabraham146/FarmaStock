<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MedicinaController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\ProveedorController;
use Illuminate\Support\Facades\Route;

// Redirección de la raíz
Route::get('/', function () {
    return redirect()->route('medicinas.index');
});

// Rutas de recursos (CRUDs completos)
Route::resource('medicinas', MedicinaController::class);
Route::resource('categorias', CategoriaController::class);
Route::resource('proveedores', ProveedorController::class)->parameters(['proveedores' => 'proveedor']);
Route::resource('movimientos', MovimientoController::class);

// Nota: Para la ruta '/inventario', si es una vista especial, se puede crear así:
Route::get('/inventario', function () {
    return view('inventario.index'); // Hay que asegurar de tener esta vista creada
});
