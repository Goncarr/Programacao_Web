<?php

use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\UtilizadorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;


Route::view('/', 'welcome')->name('inicio');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'can:administrar'])->group(function () {
    Route::get('/utilizadores', [UtilizadorController::class, 'index'])->name('utilizadores.index');
    Route::get('/utilizadores/create', [UtilizadorController::class, 'create'])->name('utilizadores.create');
    Route::post('/utilizadores', [UtilizadorController::class, 'store'])->name('utilizadores.store');
    Route::get('/utilizadores/{id}', [UtilizadorController::class, 'show'])->name('utilizadores.show');
    Route::get('/utilizadores/{id}/edit', [UtilizadorController::class, 'edit'])->name('utilizadores.edit');
    Route::put('/utilizadores/{id}', [UtilizadorController::class, 'update'])->name('utilizadores.update');
    Route::delete('/utilizadores/{id}', [UtilizadorController::class, 'destroy'])->name('utilizadores.destroy');
});


// Reservas: é preciso login. As permissões de cada operação estão em app/Policies/ReservaPolicy.php
//  - Utilizador: vê, cria e edita as SUAS reservas (não apaga)
//  - Gestor/Administrador: CRUD completo sobre todas as reservas
Route::middleware('auth')->group(function () {
    Route::get('/reservas', [ReservaController::class, 'index'])
        ->middleware('can:viewAny,App\Models\Reserva')->name('reservas.index');
    Route::get('/reservas/create', [ReservaController::class, 'create'])
        ->middleware('can:create,App\Models\Reserva')->name('reservas.create');
    Route::post('/reservas', [ReservaController::class, 'store'])
        ->middleware('can:create,App\Models\Reserva')->name('reservas.store');
    Route::get('/reservas/{reserva}/edit', [ReservaController::class, 'edit'])
        ->middleware('can:update,reserva')->name('reservas.edit');
    Route::put('/reservas/{reserva}', [ReservaController::class, 'update'])
        ->middleware('can:update,reserva')->name('reservas.update');
    Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])
        ->middleware('can:delete,reserva')->name('reservas.destroy');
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
