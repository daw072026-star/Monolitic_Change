<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\PeticioneController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoyagerUsersController;
use Illuminate\Support\Facades\Route;

// Portada
Route::get('/', [PagesController::class, 'home'])->name('home');

// ---- Rutas de Breeze ----
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---- Rutas de peticiones ----
// (la autenticación la controla el propio PeticioneController: todo menos index y show)
Route::controller(PeticioneController::class)->group(function () {
    Route::get('peticiones/index', 'index')->name('peticiones.index');
    Route::get('mispeticiones', 'listMine')->name('peticiones.mine');
    Route::get('peticion/add', 'create')->name('peticiones.create');
    Route::post('peticion', 'store')->name('peticiones.store');
    Route::get('peticiones/firmar/{id}', 'firmar')->name('peticiones.firmar');
    Route::get('peticiones/{id}', 'show')->name('peticiones.show');
});

// Peticiones firmadas por el usuario logueado
Route::get('peticionesfirmadas', [VoyagerUsersController::class, 'peticionesFirmadas'])->name('peticiones.peticionesfirmadas');

require __DIR__.'/auth.php';
