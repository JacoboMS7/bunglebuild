<?php

use App\Http\Controllers\TareaControlador;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/tareas', [TareaControlador::class, 'listarTodas'])->name('tareas.index');