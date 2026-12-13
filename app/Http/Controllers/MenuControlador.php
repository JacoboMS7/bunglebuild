<?php

namespace App\Http\Controllers;

/**
 * Summary of MenuControlador
 */
class MenuControlador extends Controller
{
    /**
     * Summary of mostrarMenu
     * @return \Illuminate\Contracts\View\View
     */
    function mostrarMenu()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . route('login.index'));
            exit;
        }
        if ($_SESSION['rol'] !== 'A') {
            header('Location: ' . route('tareas.index'));
            exit;
        }
        return view('menu');
    }
}