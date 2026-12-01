<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('inicio');

Route::view('/equipamentos', 'equipamentos')->name('equipamentos');

Route::view('/reservas', 'reservas')->name('reservas');
