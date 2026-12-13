<?php

namespace App\Http\Controllers;

class MenuControlador extends Controller
{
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