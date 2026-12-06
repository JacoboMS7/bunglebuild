<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;

require_once app_path('Validacion/validarNuevaTarea.php');

class TareaControlador extends Controller
{
    function listarTodas(Request $request)
    {
        session_start();
        $porPagina = 10;
        $descripcion = $request->query('descripcion');
        $soloPendientes = $request->boolean('pendientes');
        $totalPaginas = max(1, (int) ceil((new Tarea())->contar($soloPendientes, $descripcion) / $porPagina));
        $pagina = min(max(1, (int) $request->query('pagina', 1)), $totalPaginas);
        $tareas = (new Tarea())->listar($pagina, $porPagina, $soloPendientes, $descripcion);
        return view('contenido', [
            'tareas' => $tareas,
            'pagina' => $pagina,
            'totalPaginas' => $totalPaginas,
            'soloPendientes' => $soloPendientes,
            'descripcion' => $descripcion,
            'barraLateral' => 'barraLateral',
        ]);
    }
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
    function camposVacios()
    {
        return [
            'nif_cif' => '',
            'persona_contacto' => '',
            'telefono' => '',
            'email' => '',
            'descripcion' => '',
            'direccion' => '',
            'poblacion' => '',
            'codigo_postal' => '',
            'provincia' => '',
            'estado' => '',
            'operario_id' => '',
            'fecha_realizacion' => '',
            'anotaciones_anteriores' => '',
        ];
    }
    function mostrarFormularioCrear()
    {
        $this->asegurarSesionAdmin();
        $modeloTarea = new Tarea();
        $provincias = $modeloTarea->obtenerProvincias();
        $operarios = $modeloTarea->obtenerOperarios();
        $valores = $_SESSION['crear_tarea_valores'] ?? $this->camposVacios();
        $errores = $_SESSION['crear_tarea_errores'] ?? [];
        unset($_SESSION['crear_tarea_valores'], $_SESSION['crear_tarea_errores']);
        return view('crearTarea', [
            'provincias' => $provincias,
            'operarios' => $operarios,
            'valores' => $valores,
            'errores' => $errores,
            'barraLateral' => 'barraLateralVolver',
        ]);
    }

    function procesarCrearTarea(Request $request)
    {
        $this->asegurarSesionAdmin();
        $modeloTarea = new Tarea();
        $provincias = $modeloTarea->obtenerProvincias();
        $operarios = $modeloTarea->obtenerOperarios();
        $valores = $this->camposVacios();
        foreach ($valores as $campo => $valorInicial) {
            $valores[$campo] = trim((string) $request->input($campo, ''));
        }
        $resultado = validarFormularioNuevaTarea($valores, $provincias, $operarios);
        if (!$resultado['validado']) {
            $_SESSION['crear_tarea_valores'] = $valores;
            $_SESSION['crear_tarea_errores'] = $resultado['errores'];
            header('Location: ' . route('tareas.crear'));
            exit;
        }
        $modeloTarea->crear($valores);
        header('Location: ' . route('tareas.exito'));
        exit;
    }
    function tareaCreada()
    {
        $this->asegurarSesionAdmin();
        return view('exito');
    }
    function mostrarConfirmarBorrar(int $id)
    {
        $this->asegurarSesionAdmin();
        $tarea = (new Tarea())->buscar($id);
        if (!$tarea) {
            header('Location: ' . route('tareas.index'));
            exit;
        }
        return view('confirmarBorrar', [
            'tarea' => $tarea,
            'barraLateral' => 'barraLateralVolver',
        ]);
    }

    function procesarBorrarTarea(int $id)
    {
        $this->asegurarSesionAdmin();
        (new Tarea())->eliminar($id);
        header('Location: ' . route('tareas.index'));
        exit;
    }
}

