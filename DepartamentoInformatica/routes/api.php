<?php

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\EmprestimoController;
use App\Http\Controllers\Api\EquipamentoController;
use App\Http\Controllers\Api\ReservaController;
use App\Http\Controllers\Api\UtilizadorController;
use App\Http\Controllers\Api\IndisponibilidadeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/reservas', [ReservaController::class, 'index'])->name('api.reservas.index');
Route::post('/reservas', [ReservaController::class, 'store'])->name('api.reservas.store');
Route::get('/reservas/{reserva}', [ReservaController::class, 'show'])->name('api.reservas.show');
Route::match(['put', 'patch'], '/reservas/{reserva}', [ReservaController::class, 'update'])->name('api.reservas.update');
Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])->name('api.reservas.destroy');


Route::middleware(['auth:sanctum', 'can:gerir-equipamentos'])->group(function () {
    Route::get('emprestimos', [EmprestimoController::class, 'index']);
    Route::get('emprestimos/{id}', [EmprestimoController::class, 'show']);
    Route::delete('emprestimos/{id}', [EmprestimoController::class, 'destroy']);
    Route::post('emprestimos', [EmprestimoController::class, 'store']);
    Route::put('emprestimos/{id}', [EmprestimoController::class, 'update']);
});

// Categorias, indisponibilidades e equipamentos
Route::middleware(['auth:sanctum', 'can:gerir-equipamentos'])->group(function () {
    Route::get('categorias', [CategoriaController::class, 'index']);
    Route::get('categorias/{id}', [CategoriaController::class, 'show']);
    Route::delete('categorias/{id}', [CategoriaController::class, 'destroy']);
    Route::post('categorias', [CategoriaController::class, 'store']);
    Route::put('categorias/{id}', [CategoriaController::class, 'update']);

    Route::get('equipamentos', [EquipamentoController::class, 'index']);
    Route::get('equipamentos/{id}', [EquipamentoController::class, 'show']);
    Route::delete('equipamentos/{id}', [EquipamentoController::class, 'destroy']);
    Route::post('equipamentos', [EquipamentoController::class, 'store']);
    Route::put('equipamentos/{id}', [EquipamentoController::class, 'update']);

    Route::get('indisponibilidades', [IndisponibilidadeController::class, 'index']);
    Route::get('indisponibilidades/{id}', [IndisponibilidadeController::class, 'show']);
    Route::delete('indisponibilidades/{id}', [IndisponibilidadeController::class, 'destroy']);
    Route::post('indisponibilidades', [IndisponibilidadeController::class, 'store']);
    Route::put('indisponibilidades/{id}', [IndisponibilidadeController::class, 'update']);
});


Route::middleware(['auth:sanctum', 'can:administrar'])->group(function () {
    Route::get('utilizadores', [UtilizadorController::class, 'index']);
    Route::get('utilizadores/{id}', [UtilizadorController::class, 'show']);
    Route::delete('utilizadores/{id}', [UtilizadorController::class, 'destroy']);
    Route::post('utilizadores', [UtilizadorController::class, 'store']);
    Route::put('utilizadores/{id}', [UtilizadorController::class, 'update']);
});
