<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\EmprestimoController;
use App\Http\Controllers\Api\EquipamentoController;
use App\Http\Controllers\Api\ReservaController;
use App\Http\Controllers\Api\IndisponibilidadeController;
use App\Http\Controllers\Api\UtilizadorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// Login na API: devolve um token Sanctum (não precisa de token)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Categorias e equipamentos na API: consultar com token; criar, editar e apagar só Gestor ou Administrador
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('categorias', CategoriaController::class)->only(['index', 'show'])->names('api.categorias');
    Route::get('equipamentos', [EquipamentoController::class, 'index']);
    Route::get('equipamentos/{id}', [EquipamentoController::class, 'show']);
});
Route::middleware(['auth:sanctum', 'can:gerir-equipamentos'])->group(function () {
    Route::apiResource('categorias', CategoriaController::class)->except(['index', 'show'])->names('api.categorias');
    Route::post('equipamentos', [EquipamentoController::class, 'store']);
    Route::put('equipamentos/{id}', [EquipamentoController::class, 'update']);
    Route::delete('equipamentos/{id}', [EquipamentoController::class, 'destroy']);
});
// Reservas na API: é preciso login (token Sanctum)
//  - Utilizador: vê e cria as SUAS reservas (verificado no controller)
//  - Gestor/Administrador: vê e gere todas; só eles podem editar e apagar
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/reservas', [ReservaController::class, 'index']);
    Route::get('/reservas/{id}', [ReservaController::class, 'show']);
    Route::post('/reservas', [ReservaController::class, 'store']);
    Route::put('/reservas/{id}', [ReservaController::class, 'update'])
        ->middleware('can:gerir-equipamentos');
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

// Indisponibilidades na API: só Gestor ou Administrador
Route::middleware(['auth:sanctum', 'can:gerir-equipamentos'])->group(function () {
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
