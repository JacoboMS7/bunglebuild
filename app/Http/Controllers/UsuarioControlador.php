<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
require_once app_path('Validacion/validarUsuario.php');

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
    function mostrarFormularioCrear()
    {
        $this->asegurarSesionAdmin();
        $valores = $_SESSION['crear_usuario_valores'] ?? [
            'username' => '',
            'password' => '',
            'nombre' => '',
            'rol' => '',
        ];
        $errores = $_SESSION['crear_usuario_errores'] ?? [];
        unset($_SESSION['crear_usuario_valores'], $_SESSION['crear_usuario_errores']);

        return view('crearUsuario', [
            'valores' => $valores,
            'errores' => $errores,
            'barraLateral' => 'barraLateralUsuarios',
        ]);
    }

    function procesarCrearUsuario(Request $request)
    {
        $this->asegurarSesionAdmin();
        $valores = [
            'username' => trim((string) $request->input('username', '')),
            'password' => (string) $request->input('password', ''),
            'nombre' => trim((string) $request->input('nombre', '')),
            'rol' => trim((string) $request->input('rol', '')),
        ];
        $modeloUsuario = new Usuario();
        $existe = $valores['username'] !== '' && $modeloUsuario->existeUsername($valores['username']);
        $resultado = validarFormularioNuevoUsuario($valores, $existe);
        if (!$resultado['validado']) {
            $valoresSesion = $valores;
            unset($valoresSesion['password']);
            $_SESSION['crear_usuario_valores'] = $valoresSesion;
            $_SESSION['crear_usuario_errores'] = $resultado['errores'];
            header('Location: ' . route('usuarios.crear'));
            exit;
        }

        $modeloUsuario->crearUsuario($valores);
        header('Location: ' . route('usuarios.index'));
        exit;
    }
    function mostrarConfirmarBorrarUsuario(int $id)
    {
        $this->asegurarSesionAdmin();
        $usuario = (new Usuario())->buscarPorID($id);
        if (!$usuario) {
            header('Location: ' . route('usuarios.index'));
            exit;
        }
        return view('confirmarBorrarUsuario', [
            'usuario' => $usuario,
            'barraLateral' => 'barraLateralVolverUsuarios',
        ]);
    }
    function procesarBorrarUsuario(int $id)
    {
        $this->asegurarSesionAdmin();
        (new Usuario())->eliminar($id);
        header('Location: ' . route('usuarios.index'));
        exit;
    }
}