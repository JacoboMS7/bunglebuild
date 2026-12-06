<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;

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
        ]);
    }
}

