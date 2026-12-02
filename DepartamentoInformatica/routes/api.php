<?php

use App\Http\Controllers\EmprestimoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('emprestimos', [EmprestimoController::class, 'index']);
Route::get('emprestimos/{id}', [EmprestimoController::class, 'show']);
Route::delete('emprestimos/{id}', [EmprestimoController::class, 'destroy']);
Route::post('emprestimos', [EmprestimoController::class, 'store']);
Route::put('emprestimos/{id}', [EmprestimoController::class, 'update']);

