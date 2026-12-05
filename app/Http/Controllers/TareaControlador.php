<?php

namespace App\Http\Controllers;

use App\Models\Tarea;

class TareaControlador extends Controller
{
    function listarTodas()
    {
        $listaTareas = (new Tarea())->listar();
        return view("contenido", ["tareas" => $listaTareas]);
    }
}
