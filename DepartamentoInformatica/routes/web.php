<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('inicio');

Route::view('/equipamentos', 'equipamentos')->name('equipamentos');

Route::view('/reservas', 'reservas')->name('reservas');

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

