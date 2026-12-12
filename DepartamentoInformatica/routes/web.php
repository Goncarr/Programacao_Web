<?php

use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\UtilizadorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;


Route::view('/', 'welcome')->name('inicio');

/*
Dashboard do Jetstream
auth:sanctum -> tem de ter sessão iniciada
jetstream.auth_session -> middleware de sessão do Jetstream
verified -> o email tem de estar verificado
*/
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

/*
Utilizadores: só para Administradores
auth -> tem de ter login
can:administrar -> usa o Gate "administrar" definido no AppServiceProvider (role === 'Administrador').
                   Se falhar, o Laravel responde 403 (proibido).
Todas as rotas dentro do group() herdam estes dois middlewares.
*/
Route::middleware(['auth', 'can:administrar'])->group(function () {
    Route::get('/utilizadores', [UtilizadorController::class, 'index'])->name('utilizadores.index'); //lista
    Route::get('/utilizadores/create', [UtilizadorController::class, 'create'])->name('utilizadores.create'); //form criar
    Route::post('/utilizadores', [UtilizadorController::class, 'store'])->name('utilizadores.store'); //grava novo
    Route::get('/utilizadores/{id}', [UtilizadorController::class, 'show'])->name('utilizadores.show'); //detalhe
    Route::get('/utilizadores/{id}/edit', [UtilizadorController::class, 'edit'])->name('utilizadores.edit'); //forms editar
    Route::put('/utilizadores/{id}', [UtilizadorController::class, 'update'])->name('utilizadores.update'); //grava alterações
    Route::delete('/utilizadores/{id}', [UtilizadorController::class, 'destroy'])->name('utilizadores.destroy'); //apaga
});

// Reservas: ver é público
Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index');

// Reservas: qualquer utilizador com login pode pedir uma reserva
Route::middleware('auth')->group(function () {
    Route::get('/reservas/create', [ReservaController::class, 'create'])->name('reservas.create');
    Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
});

// Reservas: aprovar, editar e eliminar só Gestor ou Administrador
Route::middleware(['auth', 'can:gerir-equipamentos'])->group(function () {
    Route::patch('/reservas/{reserva}/aprovar', [ReservaController::class, 'aprovar'])->name('reservas.aprovar');
    Route::get('/reservas/{reserva}/edit', [ReservaController::class, 'edit'])->name('reservas.edit');
    Route::put('/reservas/{reserva}', [ReservaController::class, 'update'])->name('reservas.update');
    Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])->name('reservas.destroy');
});

Route::middleware(['auth:sanctum', 'can:gerir-equipamentos'])->group(function () {
    Route::get('/emprestimos', [EmprestimoController::class, 'index'])->name('emprestimos.index');
    Route::get('/emprestimos/create', [EmprestimoController::class, 'create'])->name('emprestimos.create');
    Route::post('/emprestimos', [EmprestimoController::class, 'store'])->name('emprestimos.store');
    Route::get('/emprestimos/{id}', [EmprestimoController::class, 'show'])->name('emprestimos.show');
    Route::get('/emprestimos/{id}/edit', [EmprestimoController::class, 'edit'])->name('emprestimos.edit');
    Route::put('/emprestimos/{id}', [EmprestimoController::class, 'update'])->name('emprestimos.update');
    Route::delete('/emprestimos/{id}/delete', [EmprestimoController::class, 'destroy'])->name('emprestimos.destroy');
});

// Categorias: consultar com login; criar, editar e eliminar só o gestor/administrador
Route::middleware('auth')->group(function () {
    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
});

Route::middleware(['auth', 'can:gerir-equipamentos'])->group(function () {
    Route::get('/categorias/create', [CategoriaController::class, 'create'])->name('categorias.create');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::get('/categorias/{id}/edit', [CategoriaController::class, 'edit'])->name('categorias.edit');
    Route::put('/categorias/{id}', [CategoriaController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
});

// Equipamentos: consultar e pesquisar com login; gerir só o gestor/administrador
Route::middleware('auth')->group(function () {
    Route::get('/equipamentos', [EquipamentoController::class, 'index'])->name('equipamentos.index');
});

Route::middleware(['auth', 'can:gerir-equipamentos'])->group(function () {
    Route::get('/equipamentos/create', [EquipamentoController::class, 'create'])->name('equipamentos.create');
    Route::post('/equipamentos', [EquipamentoController::class, 'store'])->name('equipamentos.store');
    Route::get('/equipamentos/{id}/edit', [EquipamentoController::class, 'edit'])->name('equipamentos.edit');
    Route::put('/equipamentos/{id}', [EquipamentoController::class, 'update'])->name('equipamentos.update');
    Route::delete('/equipamentos/{id}', [EquipamentoController::class, 'destroy'])->name('equipamentos.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/equipamentos/{id}', [EquipamentoController::class, 'show'])->whereNumber('id')->name('equipamentos.show');
});
