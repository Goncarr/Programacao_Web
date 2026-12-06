<?php


use App\Http\Controllers\Api\EmprestimoController;
use App\Http\Controllers\UtilizadorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware(['auth:sanctum', 'can:gerir-equipamentos'])->group(function () {
    Route::get('emprestimos', [EmprestimoController::class, 'index']);
    Route::get('emprestimos/{id}', [EmprestimoController::class, 'show']);
    Route::delete('emprestimos/{id}', [EmprestimoController::class, 'destroy']);
    Route::post('emprestimos', [EmprestimoController::class, 'store']);
    Route::put('emprestimos/{id}', [EmprestimoController::class, 'update']);;
});

Route::middleware(['auth:sanctum', 'can:administrar'])->group(function () {
    Route::get('utilizadores', [UtilizadorController::class, 'index']);
    Route::get('utilizadores/{id}', [UtilizadorController::class, 'show']);
    Route::delete('utilizadores/{id}', [UtilizadorController::class, 'destroy']);
    Route::post('utilizadores', [UtilizadorController::class, 'store']);
    Route::put('utilizadores/{id}', [UtilizadorController::class, 'update']);
});

