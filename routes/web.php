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
Route::get('borrarTarea')->name('tareas.borrar');
Route::get('modificarTarea')->name('tareas.modificar');
Route::get('completarTarea')->name('tareas.completar');
Route::get('crearTarea')->name('tareas.crear');
Route::get('mostrarTarea')->name('tareas.mostrar');