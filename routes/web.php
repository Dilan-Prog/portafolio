<?php

use App\Http\Controllers\InicioController;
use App\Http\Controllers\ProyectoController;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');
Route::get('/proyectos/{slug}', ProyectoController::class)->name('proyecto');
