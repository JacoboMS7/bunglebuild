<?php

namespace App\Models;

use PDO;

/**
 * Summary of Tarea
 */
class Tarea
{
    /**
     * Summary of listar
     * @param mixed $pagina
     * @param mixed $porPagina
     * @param mixed $soloPendientes
     * @param mixed $descripcion
     * @return array
     */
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
    /**
     * Summary of contar
     * @param mixed $soloPendientes
     * @param mixed $descripcion
     * @return int
     */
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
    /**
     * Summary of obtenerProvincias
     * @return array
     */
    function obtenerProvincias()
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $stm = $pdo->prepare("SELECT codigo, nombre FROM provincias ORDER BY nombre ASC");
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_OBJ);
    }
    /**
     * Summary of obtenerOperarios
     * @return array
     */
    function obtenerOperarios()
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $stm = $pdo->prepare("SELECT id, nombre FROM usuarios WHERE rol = 'O' AND activo = 1 ORDER BY nombre ASC");
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_OBJ);
    }
    /**
     * Summary of crear
     * @param mixed $datos
     * @return bool
     */
    function crear($datos)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "INSERT INTO tareas (
            nif_cif,
            persona_contacto,
            telefono,
            email,
            descripcion,
            direccion,
            poblacion,
            codigo_postal,
            provincia,
            estado,
            operario_id,
            fecha_realizacion,
            anotaciones_anteriores
        ) VALUES (
            :nif_cif,
            :persona_contacto,
            :telefono,
            :email,
            :descripcion,
            :direccion,
            :poblacion,
            :codigo_postal,
            :provincia,
            :estado,
            :operario_id,
            :fecha_realizacion,
            :anotaciones_anteriores
        )";

        $stm = $pdo->prepare($sql);
        $stm->bindValue(':nif_cif', $datos['nif_cif'], PDO::PARAM_STR);
        $stm->bindValue(':persona_contacto', $datos['persona_contacto'], PDO::PARAM_STR);
        $stm->bindValue(':telefono', $datos['telefono'], PDO::PARAM_STR);
        $stm->bindValue(':email', $datos['email'], PDO::PARAM_STR);
        $stm->bindValue(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
        $stm->bindValue(':direccion', $datos['direccion'], PDO::PARAM_STR);
        $stm->bindValue(':poblacion', $datos['poblacion'], PDO::PARAM_STR);
        $stm->bindValue(':codigo_postal', $datos['codigo_postal'], PDO::PARAM_STR);
        $stm->bindValue(':provincia', $datos['provincia'], PDO::PARAM_STR);
        $stm->bindValue(':estado', $datos['estado'], PDO::PARAM_STR);
        $stm->bindValue(':operario_id', $datos['operario_id'], PDO::PARAM_INT);
        $stm->bindValue(':fecha_realizacion', $datos['fecha_realizacion'], PDO::PARAM_STR);
        $stm->bindValue(':anotaciones_anteriores', $datos['anotaciones_anteriores'], PDO::PARAM_STR);

        return $stm->execute();
    }
    /**
     * Summary of buscar
     * @param mixed $id
     */
    function buscar($id)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $stm = $pdo->prepare("SELECT * FROM tareas WHERE id = :id");
        $stm->bindValue(':id', $id, PDO::PARAM_INT);
        $stm->execute();
        return $stm->fetch(PDO::FETCH_OBJ);
    }
    /**
     * Summary of eliminar
     * @param mixed $id
     * @return bool
     */
    function eliminar($id)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $stm = $pdo->prepare("DELETE FROM tareas WHERE id = :id");
        $stm->bindValue(':id', $id, PDO::PARAM_INT);
        return $stm->execute();
    }
    /**
     * Summary of actualizar
     * @param mixed $id
     * @param mixed $datos
     * @return bool
     */
    function actualizar($id, $datos)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "UPDATE tareas SET
            nif_cif = :nif_cif,
            persona_contacto = :persona_contacto,
            telefono = :telefono,
            email = :email,
            descripcion = :descripcion,
            direccion = :direccion,
            poblacion = :poblacion,
            codigo_postal = :codigo_postal,
            provincia = :provincia,
            estado = :estado,
            operario_id = :operario_id,
            fecha_realizacion = :fecha_realizacion,
            anotaciones_anteriores = :anotaciones_anteriores,
            anotaciones_posteriores = :anotaciones_posteriores
        WHERE id = :id";
        $stm = $pdo->prepare($sql);
        $stm->bindValue(':nif_cif', $datos['nif_cif'], PDO::PARAM_STR);
        $stm->bindValue(':persona_contacto', $datos['persona_contacto'], PDO::PARAM_STR);
        $stm->bindValue(':telefono', $datos['telefono'], PDO::PARAM_STR);
        $stm->bindValue(':email', $datos['email'], PDO::PARAM_STR);
        $stm->bindValue(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
        $stm->bindValue(':direccion', $datos['direccion'], PDO::PARAM_STR);
        $stm->bindValue(':poblacion', $datos['poblacion'], PDO::PARAM_STR);
        $stm->bindValue(':codigo_postal', $datos['codigo_postal'], PDO::PARAM_STR);
        $stm->bindValue(':provincia', $datos['provincia'], PDO::PARAM_STR);
        $stm->bindValue(':estado', $datos['estado'], PDO::PARAM_STR);
        $stm->bindValue(':operario_id', $datos['operario_id'], PDO::PARAM_INT);
        $stm->bindValue(':fecha_realizacion', $datos['fecha_realizacion'], PDO::PARAM_STR);
        $stm->bindValue(':anotaciones_anteriores', $datos['anotaciones_anteriores'], PDO::PARAM_STR);
        $stm->bindValue(':anotaciones_posteriores', $datos['anotaciones_posteriores'], PDO::PARAM_STR);
        $stm->bindValue(':id', $id, PDO::PARAM_INT);
        return $stm->execute();
    }
    /**
     * Summary of actualizarCompletar
     * @param mixed $id
     * @param mixed $datos
     * @return bool
     */
    function actualizarCompletar($id, $datos)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "UPDATE tareas SET
            estado = :estado,
            fecha_realizacion = :fecha_realizacion,
            anotaciones_posteriores = :anotaciones_posteriores,
            fichero_resumen = :fichero_resumen
        WHERE id = :id";
        $stm = $pdo->prepare($sql);
        $stm->bindValue(':estado', $datos['estado'], PDO::PARAM_STR);
        $stm->bindValue(':fecha_realizacion', $datos['fecha_realizacion'], PDO::PARAM_STR);
        $stm->bindValue(':anotaciones_posteriores', $datos['anotaciones_posteriores'], PDO::PARAM_STR);
        $stm->bindValue(':fichero_resumen', $datos['fichero_resumen'], PDO::PARAM_STR);
        $stm->bindValue(':id', $id, PDO::PARAM_INT);
        return $stm->execute();
    }
    /**
     * Summary of listarFotos
     * @param mixed $tareaId
     * @return array
     */
    function listarFotos($tareaId)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $stm = $pdo->prepare("SELECT * FROM fotos_tarea WHERE tarea_id = :tarea_id ORDER BY id ASC");
        $stm->bindValue(':tarea_id', $tareaId, PDO::PARAM_INT);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_OBJ);
    }
    /**
     * Summary of crearFoto
     * @param mixed $tareaId
     * @param mixed $nombreFichero
     * @return bool
     */
    function crearFoto($tareaId, $nombreFichero)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $stm = $pdo->prepare("INSERT INTO fotos_tarea (tarea_id, nombre_fichero) VALUES (:tarea_id, :nombre_fichero)");
        $stm->bindValue(':tarea_id', $tareaId, PDO::PARAM_INT);
        $stm->bindValue(':nombre_fichero', $nombreFichero, PDO::PARAM_STR);
        return $stm->execute();
    }

}
