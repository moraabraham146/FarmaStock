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

// Ruta del módulo de inventario general / almacén (carpeta resources/views/almacen)
Route::get('/inventario', [MedicinaController::class, 'inventario'])->name('inventario.index');
