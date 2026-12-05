<?php

namespace App\Models;

use PDO;

class Tarea
{
    function listar($pagina, $porPagina, $soloPendientes)
    {
        $where = $soloPendientes ? "WHERE estado = 'P'" : '';
        $desplazamiento = ($pagina - 1) * $porPagina;
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "SELECT * FROM tareas
            $where
            ORDER BY fecha_realizacion DESC
            LIMIT :limite OFFSET :desplazamiento";
        $stm = $pdo->prepare($sql);
        $stm->bindValue(':limite', $porPagina, PDO::PARAM_INT);
        $stm->bindValue(':desplazamiento', $desplazamiento, PDO::PARAM_INT);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_OBJ);
    }
    public function contar($soloPendientes): int
    {
        $where = $soloPendientes ? "WHERE estado = 'P'" : '';
        return (int) AccesoDB::getInstance()->conexion()
            ->query("SELECT COUNT(*) FROM tareas $where")
            ->fetchColumn();
    }
}
