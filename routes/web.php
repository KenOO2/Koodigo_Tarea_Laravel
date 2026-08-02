<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LugarController;
use App\Http\Controllers\ContactoController;

/*
|--------------------------------------------------------------------------
| Rutas del Catálogo Turístico
|--------------------------------------------------------------------------
*/

// Ruta raíz: redirige directamente al listado de lugares
Route::get('/', function () {
    return redirect('/lugares');
});

// Listado de todos los lugares turísticos
Route::get('/lugares', [LugarController::class, 'index'])->name('lugares.index');

// Detalle de un lugar específico. {id} es un parámetro dinámico de la URL.
Route::get('/lugares/{id}', [LugarController::class, 'show'])->name('lugares.show');

// Formulario de contacto (mostrar el formulario vacío)
Route::get('/contacto', [ContactoController::class, 'create'])->name('contacto.create');

// Procesar el envío del formulario de contacto
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');