<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;

require_once app_path('Validacion/validarTarea.php');

class TareaControlador extends Controller
{
    function listarTodas(Request $request)
    {
        $this->asegurarSesion();
        $porPagina = 10;
        $descripcion = $request->query('descripcion');
        $soloPendientes = $request->boolean('pendientes');
        $totalPaginas = max(1, (int) ceil((new Tarea())->contar($soloPendientes, $descripcion) / $porPagina));
        $pagina = min(max(1, (int) $request->query('pagina', 1)), $totalPaginas);
        $tareas = (new Tarea())->listar($pagina, $porPagina, $soloPendientes, $descripcion);
        return view('listarTareas', [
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
        header('Location: ' . route('tareas.index'));
        exit;
    }
    function mostrarConfirmarBorrar($id)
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

    function procesarBorrarTarea($id)
    {
        $this->asegurarSesionAdmin();
        (new Tarea())->eliminar($id);
        header('Location: ' . route('tareas.index'));
        exit;
    }
    function camposModificar()
    {
        return $this->camposVacios() + ['anotaciones_posteriores' => ''];
    }

    function valoresDesdeTarea($tarea)
    {
        $valores = $this->camposModificar();
        foreach ($valores as $campo => $valorInicial) {
            $valores[$campo] = (string) ($tarea->$campo ?? '');
        }
        return $valores;
    }

    function mostrarFormularioModificar($id)
    {
        $this->asegurarSesionAdmin();
        $modeloTarea = new Tarea();
        $tarea = $modeloTarea->buscar($id);
        if (!$tarea) {
            header('Location: ' . route('tareas.index'));
            exit;
        }
        $valores = $this->valoresDesdeTarea($tarea);
        $errores = [];
        if (isset($_SESSION['modificar_tarea']) && $_SESSION['modificar_tarea']['id'] === $id) {
            $valores = $_SESSION['modificar_tarea']['valores'];
            $errores = $_SESSION['modificar_tarea']['errores'];
        }
        unset($_SESSION['modificar_tarea']);
        return view('modificarTarea', [
            'tarea' => $tarea,
            'provincias' => $modeloTarea->obtenerProvincias(),
            'operarios' => $modeloTarea->obtenerOperarios(),
            'valores' => $valores,
            'errores' => $errores,
            'barraLateral' => 'barraLateralVolver',
        ]);
    }

    function procesarModificarTarea(Request $request, $id)
    {
        $this->asegurarSesionAdmin();
        $modeloTarea = new Tarea();
        $tareaActual = $modeloTarea->buscar($id);
        if (!$tareaActual) {
            header('Location: ' . route('tareas.index'));
            exit;
        }
        $provincias = $modeloTarea->obtenerProvincias();
        $operarios = $modeloTarea->obtenerOperarios();
        $valores = $this->camposModificar();
        foreach ($valores as $campo => $valorInicial) {
            $valores[$campo] = trim((string) $request->input($campo, ''));
        }
        $resultado = validarFormularioModificarTarea($valores, $provincias, $operarios);
        if (!$resultado['validado']) {
            $_SESSION['modificar_tarea'] = [
                'id' => $id,
                'valores' => $valores,
                'errores' => $resultado['errores'],
            ];
            header('Location: ' . route('tareas.modificar', $id));
            exit;
        }
        $modeloTarea->actualizar($id, $valores);
        header('Location: ' . route('tareas.index'));
        exit;
    }
    function mostrarInformacionTarea($id)
    {
        $this->asegurarSesion();
        $modeloTarea = new Tarea();
        $tarea = $modeloTarea->buscar($id);
        if (!$tarea) {
            header('Location: ' . route('tareas.index'));
            exit;
        }
        return view('mostrarTarea', [
            'tarea' => $tarea,
            'fotos' => $modeloTarea->listarFotos($id),
            'barraLateral' => 'barraLateralVolver',
        ]);
    }
    function asegurarSesion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . route('login.index'));
            exit;
        }
    }
    function asegurarSesionOperario()
    {
        $this->asegurarSesion();
        if ($_SESSION['rol'] !== 'O') {
            header('Location: ' . route('tareas.index'));
            exit;
        }
    }
    function mostrarCompletarTarea($id)
    {
        $this->asegurarSesionOperario();
        $tarea = (new Tarea())->buscar($id);
        if (!$tarea || $tarea->estado !== 'P') {
            header('Location: ' . route('tareas.index'));
            exit;
        }
        $valores = ['estado' => 'R', 'fecha_realizacion' => '', 'anotaciones_posteriores' => ''];
        $errores = [];
        if (isset($_SESSION['completar_tarea']) && $_SESSION['completar_tarea']['id'] === $id) {
            $valores = $_SESSION['completar_tarea']['valores'];
            $errores = $_SESSION['completar_tarea']['errores'];
        }
        unset($_SESSION['completar_tarea']);
        return view('completarTarea', [
            'tarea' => $tarea,
            'valores' => $valores,
            'errores' => $errores,
            'barraLateral' => 'barraLateralVolver',
        ]);
    }
    function procesarCompletarTarea(Request $request, $id)
    {
        $this->asegurarSesionOperario();
        $modeloTarea = new Tarea();
        $tarea = $modeloTarea->buscar($id);
        if (!$tarea || $tarea->estado !== 'P') {
            header('Location: ' . route('tareas.index'));
            exit;
        }
        $valores = [
            'estado' => trim((string) $request->input('estado', '')),
            'fecha_realizacion' => trim((string) $request->input('fecha_realizacion', '')),
            'anotaciones_posteriores' => trim((string) $request->input('anotaciones_posteriores', '')),
        ];
        $fichero = $_FILES['fichero_resumen'] ?? [
            'name' => '',
            'tmp_name' => '',
            'error' => UPLOAD_ERR_NO_FILE,
            'size' => 0,
        ];
        $fotos = isset($_FILES['fotos']) ? archivosMultiples($_FILES['fotos']) : [];
        $resultado = validarFormularioCompletarTarea($valores, $fichero, $fotos);
        if (!$resultado['validado']) {
            $_SESSION['completar_tarea'] = [
                'id' => $id,
                'valores' => $valores,
                'errores' => $resultado['errores'],
            ];
            header('Location: ' . route('tareas.completar', $id));
            exit;
        }
        $carpeta = storage_path('app/private/tareas');
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0775, true);
        }
        $extension = strtolower(pathinfo($fichero['name'], PATHINFO_EXTENSION));
        move_uploaded_file($fichero['tmp_name'], $carpeta . '/' . $id . '.' . $extension);
        $valores['fichero_resumen'] = $fichero['name'];
        $numero = 0;
        foreach ($fotos as $foto) {
            if ($foto['error'] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $numero++;
            $extensionFoto = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
            $nombre = $id . '_' . $numero . '.' . $extensionFoto;
            move_uploaded_file($foto['tmp_name'], $carpeta . '/' . $nombre);
            $modeloTarea->crearFoto($id, $nombre);
        }
        $modeloTarea->actualizarCompletar($id, $valores);
        header('Location: ' . route('tareas.index'));
        exit;
    }
    function descargarFichero($id)
    {
        $this->asegurarSesion();
        $tarea = (new Tarea())->buscar($id);
        if (!$tarea || empty($tarea->fichero_resumen)) {
            http_response_code(404);
            exit('Fichero no encontrado.');
        }
        $extension = strtolower(pathinfo($tarea->fichero_resumen, PATHINFO_EXTENSION));
        $ruta = storage_path('app/private/tareas/' . $id . '.' . $extension);
        if (!file_exists($ruta)) {
            http_response_code(404);
            exit('Fichero no encontrado.');
        }
        return response()->download($ruta, $tarea->fichero_resumen);
    }
    function verFoto($id, $nombre)
    {
        $this->asegurarSesion();
        if (basename($nombre) !== $nombre || strpos($nombre, $id . '_') !== 0) {
            http_response_code(404);
            exit('Foto no encontrada.');
        }
        $ruta = storage_path('app/private/tareas/' . $nombre);
        if (!file_exists($ruta)) {
            http_response_code(404);
            exit('Foto no encontrada.');
        }
        return response()->file($ruta);
    }
}

