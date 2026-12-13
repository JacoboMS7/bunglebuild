<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
require_once app_path('Validacion/validarUsuario.php');

/**
 * Summary of UsuarioControlador
 */
class UsuarioControlador extends Controller
{
    /**
     * Summary of asegurarSesionAdmin
     * @return void
     */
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
    /**
     * Summary of listarUsuarios
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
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
    /**
     * Summary of mostrarFormularioCrear
     * @return \Illuminate\Contracts\View\View
     */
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
    /**
     * Summary of procesarCrearUsuario
     * @param Request $request
     * @return never
     */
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
    /**
     * Summary of mostrarConfirmarBorrarUsuario
     * @param mixed $id
     * @return \Illuminate\Contracts\View\View
     */
    function mostrarConfirmarBorrarUsuario($id)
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
            'bloqueo' => $id === (int) $_SESSION['usuario_id'],
        ]);
    }
    /**
     * Summary of procesarBorrarUsuario
     * @param int $id
     * @return never
     */
    function procesarBorrarUsuario(int $id)
    {
        $this->asegurarSesionAdmin();
        if ($id !== (int) $_SESSION['usuario_id']) {
            (new Usuario())->darDeBaja($id);
        }
        header('Location: ' . route('usuarios.index'));
        exit;
    }
    /**
     * Summary of mostrarFormularioEditarUsuario
     * @param mixed $id
     * @return \Illuminate\Contracts\View\View
     */
    function mostrarFormularioEditarUsuario($id)
    {
        $this->asegurarSesionAdmin();
        $usuario = (new Usuario())->buscarPorID($id);
        if (!$usuario) {
            header('Location: ' . route('usuarios.index'));
            exit;
        }
        $valores = ['username' => $usuario->username, 'password' => ''];
        $errores = [];
        if (isset($_SESSION['editar_usuario']) && $_SESSION['editar_usuario']['id'] === $id) {
            $valores = $_SESSION['editar_usuario']['valores'];
            $errores = $_SESSION['editar_usuario']['errores'];
        }
        unset($_SESSION['editar_usuario']);
        return view('editarUsuario', [
            'usuario' => $usuario,
            'valores' => $valores,
            'errores' => $errores,
            'barraLateral' => 'barraLateralVolverUsuarios',
        ]);
    }
    /**
     * Summary of procesarEditarUsuario
     * @param Request $request
     * @param mixed $id
     * @return never
     */
    function procesarEditarUsuario(Request $request, $id)
    {
        $this->asegurarSesionAdmin();
        $modeloUsuario = new Usuario();
        $usuarioActual = $modeloUsuario->buscarPorID($id);
        if (!$usuarioActual) {
            header('Location: ' . route('usuarios.index'));
            exit;
        }
        $valores = [
            'username' => trim((string) $request->input('username', '')),
            'password' => (string) $request->input('password', ''),
        ];
        $existeOtro = $valores['username'] !== '' && $modeloUsuario->existeUsernameOtro($valores['username'], $id);
        $resultado = validarFormularioEditarUsuario($valores, $existeOtro);
        if (!$resultado['validado']) {
            $_SESSION['editar_usuario'] = [
                'id' => $id,
                'valores' => ['username' => $valores['username'], 'password' => ''],
                'errores' => $resultado['errores'],
            ];
            header('Location: ' . route('usuarios.modificar', $id));
            exit;
        }
        $modeloUsuario->actualizar($id, $valores);
        header('Location: ' . route('usuarios.index'));
        exit;
    }
}