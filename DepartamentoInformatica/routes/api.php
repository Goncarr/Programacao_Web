<?php

use App\Http\Controllers\Api\ReservaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('categorias',
    CategoriaController::class)->names('api.categorias');
Route::get('/reservas', [ReservaController::class, 'index'])->name('api.reservas.index');
Route::post('/reservas', [ReservaController::class, 'store'])->name('api.reservas.store');
Route::get('/reservas/{reserva}', [ReservaController::class, 'show'])->name('api.reservas.show');
Route::match(['put', 'patch'], '/reservas/{reserva}', [ReservaController::class, 'update'])->name('api.reservas.update');
Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])->name('api.reservas.destroy');
