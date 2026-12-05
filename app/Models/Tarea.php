<?php

namespace App\Models;

use PDO;

class Tarea
{
    function listar($pagina,$porPagina)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "SELECT * FROM tareas
            ORDER BY fecha_realizacion DESC
            LIMIT :limite OFFSET :desplazamiento";
        $stm = $pdo->prepare($sql);
        $stm->bindValue(':limite', $porPagina, PDO::PARAM_INT);
        $stm->bindValue(':desplazamiento', ($pagina - 1) * $porPagina, PDO::PARAM_INT);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_OBJ);
    }
    public function contar(): int
    {
        return (int) AccesoDB::getInstance()->conexion()
            ->query('SELECT COUNT(*) FROM tareas')
            ->fetchColumn();
    }
}
