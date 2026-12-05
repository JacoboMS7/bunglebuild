<?php

namespace App\Models;

use PDO;

class Tarea
{
    function listar()
    {
        $sql = "SELECT * FROM tareas";
        return AccesoDB::getInstance()->conexion()->query($sql)->fetchAll(PDO::FETCH_OBJ);
    }
}
