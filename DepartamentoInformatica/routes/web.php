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

// Equipamentos: gerir, criar, editar e apagar só Gestor ou Administrador
Route::middleware(['auth', 'can:gerir-equipamentos'])->group(function () {
    Route::get('/equipamentos/gerir', [EquipamentoController::class, 'gerir']
    );

    Route::resource('equipamentos', EquipamentoController::class)
        ->except(['index', 'show']);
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

Route::resource('categorias',
    CategoriaController::class)->except('show');

// Reservas: ver é público
Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index');

/*
Reservas com login:
- qualquer utilizador pode pedir uma reserva;
- editar/eliminar usa o Gate "gerir-reserva": Gestor/Administrador em todas,
  utilizador normal só nas suas. "reserva" é o {reserva} do URL.
*/
Route::middleware('auth')->group(function () {
    Route::get('/reservas/create', [ReservaController::class, 'create'])->name('reservas.create');
    Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');

    Route::get('/reservas/{reserva}/edit', [ReservaController::class, 'edit'])
        ->middleware('can:gerir-reserva,reserva')->name('reservas.edit');
    Route::put('/reservas/{reserva}', [ReservaController::class, 'update'])
        ->middleware('can:gerir-reserva,reserva')->name('reservas.update');
    Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])
        ->middleware('can:gerir-reserva,reserva')->name('reservas.destroy');
});

// Reservas: aprovar só Gestor ou Administrador
Route::middleware(['auth', 'can:gerir-equipamentos'])->group(function () {
    Route::patch('/reservas/{reserva}/aprovar', [ReservaController::class, 'aprovar'])->name('reservas.aprovar');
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

// Categorias: a lista é pública
Route::resource('categorias', CategoriaController::class)
    ->only(['index']);

// Categorias: criar, editar e eliminar só Gestor ou Administrador
Route::middleware(['auth', 'can:gerir-equipamentos'])->group(function () {
    Route::resource('categorias', CategoriaController::class)
        ->except(['index', 'show']);
});

Route::resource('equipamentos', EquipamentoController::class)
    ->only(['index', 'show']);
