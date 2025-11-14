<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InmuebleController;

// Página principal (welcome)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Rutas de inmuebles
Route::get('/inmuebles', [InmuebleController::class, 'index'])->name('inmuebles.index');
Route::get('/inmuebles/create', [InmuebleController::class, 'create'])->name('inmuebles.create');
Route::post('/inmuebles', [InmuebleController::class, 'store'])->name('inmuebles.store');
Route::get('/inmuebles/{inmueble}/edit', [InmuebleController::class, 'edit'])->name('inmuebles.edit');
Route::put('/inmuebles/{inmueble}', [InmuebleController::class, 'update'])->name('inmuebles.update');
Route::delete('/inmuebles/{inmueble}', [InmuebleController::class, 'destroy'])->name('inmuebles.destroy');