<?php

namespace App\Models;

use PDO;

class Tarea
{
    function listar($pagina, $porPagina, $soloPendientes, $descripcion)
    {
        $condiciones = [];
        if ($soloPendientes) {
            $condiciones[] = "estado = 'P'";
        }
        if ($descripcion !== null && $descripcion !== '') {
            $condiciones[] = "descripcion LIKE :descripcion";
        }
        $where = $condiciones ? 'WHERE ' . implode(' AND ', $condiciones) : '';
        $desplazamiento = ($pagina - 1) * $porPagina;
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "SELECT * FROM tareas
            $where
            ORDER BY fecha_realizacion DESC
            LIMIT :limite OFFSET :desplazamiento";
        $stm = $pdo->prepare($sql);
        $stm->bindValue(':limite', $porPagina, PDO::PARAM_INT);
        $stm->bindValue(':desplazamiento', $desplazamiento, PDO::PARAM_INT);
        if ($descripcion !== null && $descripcion !== '') {
            $stm->bindValue(':descripcion', "%$descripcion%", PDO::PARAM_STR);
        }
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_OBJ);
    }
    function contar($soloPendientes, $descripcion)
    {
        $condiciones = [];
        if ($soloPendientes) {
            $condiciones[] = "estado = 'P'";
        }
        if ($descripcion !== null && $descripcion !== '') {
            $condiciones[] = "descripcion LIKE :descripcion";
        }
        $where = $condiciones ? 'WHERE ' . implode(' AND ', $condiciones) : '';
        $stm = AccesoDB::getInstance()->conexion()->prepare("SELECT COUNT(*) FROM tareas $where");
        if ($descripcion !== null && $descripcion !== '') {
            $stm->bindValue(':descripcion', "%$descripcion%", PDO::PARAM_STR);
        }
        $stm->execute();
        return (int) $stm->fetchColumn();
    }
}
