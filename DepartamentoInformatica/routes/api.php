<?php

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\EmprestimoController;
use App\Http\Controllers\Api\ReservaController;
use App\Http\Controllers\Api\UtilizadorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('categorias', CategoriaController::class)->names('api.categorias');

// Reservas na API: é preciso login (token Sanctum)
//  - Utilizador: vê, cria e edita as SUAS reservas (verificado no controller)
//  - Gestor/Administrador: vê e gere todas; só eles podem apagar
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/reservas', [ReservaController::class, 'index']);
    Route::get('/reservas/{id}', [ReservaController::class, 'show']);
    Route::post('/reservas', [ReservaController::class, 'store']);
    Route::put('/reservas/{id}', [ReservaController::class, 'update']);
    Route::delete('/reservas/{id}', [ReservaController::class, 'destroy'])
        ->middleware('can:gerir-equipamentos');
});


Route::middleware(['auth:sanctum', 'can:gerir-equipamentos'])->group(function () {
    Route::get('emprestimos', [EmprestimoController::class, 'index']);
    Route::get('emprestimos/{id}', [EmprestimoController::class, 'show']);
    Route::delete('emprestimos/{id}', [EmprestimoController::class, 'destroy']);
    Route::post('emprestimos', [EmprestimoController::class, 'store']);
    Route::put('emprestimos/{id}', [EmprestimoController::class, 'update']);
});


Route::middleware(['auth:sanctum', 'can:administrar'])->group(function () {
    Route::get('utilizadores', [UtilizadorController::class, 'index']);
    Route::get('utilizadores/{id}', [UtilizadorController::class, 'show']);
    Route::delete('utilizadores/{id}', [UtilizadorController::class, 'destroy']);
    Route::post('utilizadores', [UtilizadorController::class, 'store']);
    Route::put('utilizadores/{id}', [UtilizadorController::class, 'update']);
});
