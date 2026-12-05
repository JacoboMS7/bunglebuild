<?php

use App\Http\Controllers\LoginControlador;
use App\Http\Controllers\TareaControlador;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [LoginControlador::class, 'mostrarFormulario'])->name('login.index');
Route::post('/login', [LoginControlador::class, 'login'])->name('login.submit');
Route::get('/tareas', [TareaControlador::class, 'listarTodas'])->name('tareas.index');