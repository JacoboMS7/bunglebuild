<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class LoginControlador extends Controller
{
    function mostrarFormulario()
    {
        session_start();
        if ($this->restaurarSesion()) {
            header('Location: ' . $this->destinoSegunRol());
            exit;
        }
        return view('login', ['username' => $_COOKIE['usuario_recordado'] ?? '']);
    }
    function login(Request $request)
    {
        session_start();
        if ($this->restaurarSesion()) {
            header('Location: ' . $this->destinoSegunRol());
            exit;
        }
        $usuario = $request->input('username');
        $contrasena = $request->input('password');
        $recuerdame = $request->has('recuerdame');
        $loginCorrecto = (new Usuario)->login($usuario, $contrasena);
        if (!$loginCorrecto) {
            header('Location: ' . route('login.index'));
            exit;
        }
        $_SESSION['usuario_id'] = $loginCorrecto->id;
        $_SESSION['usuario_nombre'] = $loginCorrecto->nombre;
        $_SESSION['rol'] = $loginCorrecto->rol;
        $_SESSION['hora_inicio'] = date('H:i:s');
        $duracion = 60 * 60 * 24 * 3;
        setcookie('usuario_recordado', $usuario, time() + $duracion, '/');
        if ($recuerdame) {
            setcookie('loginCookie', $loginCorrecto->id, time() + $duracion, '/');
            setcookie('usuario_recordado', $usuario, time() + $duracion, '/');
        } else {
            setcookie('loginCookie', '', time() - 3600, '/');
        }
        header('Location: ' . $this->destinoSegunRol());
        exit;
    }
    function restaurarSesion()
    {
        if (!isset($_SESSION['usuario_id']) && isset($_COOKIE['loginCookie'])) {
            $idUsuario = $_COOKIE['loginCookie'];
            $usuario = (new Usuario)->buscarPorId($idUsuario);
            if ($usuario && (int) $usuario->activo === 1) {
                $_SESSION['usuario_id'] = $usuario->id;
                $_SESSION['usuario_nombre'] = $usuario->nombre;
                $_SESSION['rol'] = $usuario->rol;
                $_SESSION['hora_inicio'] = date('H:i:s');
                return true;
            }
        }
        return isset($_SESSION['usuario_id']);
    }
    function logout()
    {
        session_start();
        $_SESSION = [];
        session_destroy();
        setcookie('loginCookie', '', time() - 3600, '/');
        header('Location: ' . route('login.index'));
        exit;
    }
    function destinoSegunRol()
    {
        return $_SESSION['rol'] === 'A' ? route('menu') : route('tareas.index');
    }
}
