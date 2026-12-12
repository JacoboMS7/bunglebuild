<?php

use App\Http\Controllers\LoginControlador;
use App\Http\Controllers\TareaControlador;
use App\Http\Controllers\MenuControlador;
use App\Http\Controllers\UsuarioControlador;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [LoginControlador::class, 'mostrarFormulario'])->name('login.index');
Route::post('/login', [LoginControlador::class, 'login'])->name('login.submit');
Route::get('/tareas', [TareaControlador::class, 'listarTodas'])->name('tareas.index');
Route::get('completarTarea', [TareaControlador::class, 'completar'])->name('tareas.completar');
Route::get('crearTarea', [TareaControlador::class, 'crear'])->name('tareas.crear');
Route::get('/crearTarea', [TareaControlador::class, 'mostrarFormularioCrear'])->name('tareas.crear');
Route::post('/crearTarea', [TareaControlador::class, 'procesarCrearTarea'])->name('tareas.guardar');
Route::get('/tareaCreada', [TareaControlador::class, 'tareaCreada'])->name('tareas.exito');
Route::get('/tareas/{id}/borrar', [TareaControlador::class, 'mostrarConfirmarBorrar'])->name('tareas.borrar');
Route::post('/tareas/{id}/borrar', [TareaControlador::class, 'procesarBorrarTarea'])->name('tareas.borrar.procesar');
Route::get('/tareas/{id}/modificar', [TareaControlador::class, 'mostrarFormularioModificar'])->name('tareas.modificar');
Route::post('/tareas/{id}/modificar', [TareaControlador::class, 'procesarModificarTarea'])->name('tareas.modificar.procesar');
Route::get('/tareas/{id}/mostrar', [TareaControlador::class, 'mostrarInformacionTarea'])->name('tareas.mostrar');
Route::post('/logout', [LoginControlador::class, 'logout'])->name('logout');
Route::get('/menu', [MenuControlador::class, 'mostrarMenu'])->name('menu');
Route::get('/usuarios', [UsuarioControlador::class, 'listarUsuarios'])->name('usuarios.index');
Route::get('/usuarios/crear', [UsuarioControlador::class, 'mostrarFormularioCrear'])->name('usuarios.crear');
Route::post('/usuarios', [UsuarioControlador::class, 'procesarCrearUsuario'])->name('usuarios.guardar');
Route::get('/usuarios/{id}/borrar', [UsuarioControlador::class, 'mostrarConfirmarBorrarUsuario'])->name('usuarios.borrar');
Route::post('/usuarios/{id}/borrar', [UsuarioControlador::class, 'procesarBorrarUsuario'])->name('usuarios.borrar.procesar');
Route::get('/usuarios/{id}/modificar', [UsuarioControlador::class, 'mostrarFormularioEditarUsuario'])->name('usuarios.modificar');
Route::post('/usuarios/{id}/modificar', [UsuarioControlador::class, 'procesarEditarUsuario'])->name('usuarios.modificar.procesar');