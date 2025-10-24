<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SumaController;
use App\Http\Controllers\ProductorController;

// Página de inicio
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// Página del formulario de suma
Route::get('/suma', [SumaController::class, 'index'])->name('suma.index');
Route::post('/suma', [SumaController::class, 'suma'])->name('suma');

// Página donde se muestran los productos
Route::get('/productos', [ProductorController::class, 'index'])->name('productos.index');
