<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;

class TareaControlador extends Controller
{
    public function listarTodas(Request $request)
    {
        $porPagina = 10;
        $soloPendientes = $request->boolean('pendientes');
        $totalPaginas = max(1, (int) ceil((new Tarea())->contar($soloPendientes) / $porPagina));
        $pagina = min(max(1, (int) $request->query('pagina', 1)), $totalPaginas);
        $tareas = (new Tarea())->listar($pagina, $porPagina, $soloPendientes);
        return view('contenido', [
            'tareas' => $tareas,
            'pagina' => $pagina,
            'totalPaginas' => $totalPaginas,
            'soloPendientes' => $soloPendientes,
        ]);
    }
}

