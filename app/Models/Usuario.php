<?php

namespace App\Models;
use PDO;

class Usuario
{
    function login($usuario, $contrasena)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "SELECT * FROM usuarios WHERE username = :username AND password = :password";
        $stm = $pdo->prepare($sql);
        $stm->execute(["username" => $usuario, "password" => $contrasena]);
        return $stm->fetch(PDO::FETCH_OBJ);
    }
    function buscarRol($rol)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "SELECT * FROM usuarios WHERE rol = :rol";
        $stm = $pdo->prepare($sql);
        $stm->bindValue(":rol", $rol, PDO::PARAM_STR);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_OBJ);
    }
    function buscarPorID($id)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stm = $pdo->prepare($sql);
        $stm->execute(["id" => $id]);
        return $stm->fetch(PDO::FETCH_OBJ);
    }
}
