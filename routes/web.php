<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/rutas', function () {
    return view('rutas-disponibles');
})->name('rutas');

Route::get('/productos/nuevo', [App\Http\Controllers\productosController::class, 'create'])->name('productos.nuevo');

Route::post('/productos/guardar', [App\Http\Controllers\ProductosController::class, 'store'])->name('productos.guardar');
Route::get('/productos', [App\Http\Controllers\productosController::class, 'index'])->name('productos');
Route::get('/productos/editar/{id}', [App\Http\Controllers\productosController::class, 'edit'])->name('productos.editar');
Route::delete('/productos/eliminar/{id}', [App\Http\Controllers\productosController::class, 'destroy'])->name('productos.eliminar');

// Rutas para Almacén
Route::get('/almacen', [App\Http\Controllers\AlmacenController::class, 'index'])->name('almacen');
Route::get('/almacen/crear', [App\Http\Controllers\AlmacenController::class, 'create'])->name('almacen.crear');
Route::post('/almacen/guardar', [App\Http\Controllers\AlmacenController::class, 'store'])->name('almacen.guardar');
Route::get('/almacen/editar/{id}', [App\Http\Controllers\AlmacenController::class, 'edit'])->name('almacen.editar');
Route::delete('/almacen/eliminar/{id}', [App\Http\Controllers\AlmacenController::class, 'destroy'])->name('almacen.eliminar');