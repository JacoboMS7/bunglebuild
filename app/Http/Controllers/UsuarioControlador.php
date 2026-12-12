<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuarioControlador extends Controller
{
    function asegurarSesionAdmin()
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
    }

    function listarUsuarios(Request $request)
    {
        $this->asegurarSesionAdmin();
        $pagina = max(1, (int) $request->query('pagina', 1));
        $usuarios = (new Usuario())->listarTodos(10, $pagina);
        return view('listarUsuarios', [
            'usuarios' => $usuarios,
            'barraLateral' => 'barraLateralUsuarios',
        ]);
    }
}