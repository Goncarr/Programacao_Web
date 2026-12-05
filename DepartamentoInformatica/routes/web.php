<?php

use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\UtilizadorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;

Route::view('/', 'welcome')->name('inicio');

Route::get('/equipamentos', function () {
    return view('equipamentos', [
        'equipamentos' => \App\Models\Equipamento::with('categoria')->get(),
    ]);
})->name('equipamentos');


Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


Route::middleware(['auth', 'can:gerir-equipamentos'])->group(function () {
    Route::get('/equipamentos/gerir', [EquipamentoController::class, 'gerir']);
});

Route::middleware(['auth', 'can:administrar'])->group(function () {
    Route::get('/utilizadores', [UtilizadorController::class, 'index']);
});

