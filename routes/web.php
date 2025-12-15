<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsesorController;

Route::get('/', function ()
 {
    return view('welcome');
});

Route::resource('asesores', AsesorController::class);

// Rutas del Dashboard de Asesores

// Route::get('/asesores',[AsesorController::class,'index'])->name('asesores.index');
// Route::get('/asesores/create', [AsesorController::class, 'create'])->name('asesores.create');
// Route::post('/asesores', [AsesorController::class, 'store'])->name('asesores.store');
