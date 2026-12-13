<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use PDO;

class Usuario extends Model
{
    protected $table = 'usuarios';
    public $timestamps = false;
    protected $fillable = ['username', 'password', 'nombre', 'rol'];
    function login($usuario, $contrasena)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "SELECT * FROM usuarios WHERE username = :username AND password = :password AND activo = 1";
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
    function listarTodos($porPagina, $pagina)
    {
        return $this->newQuery()
            ->where('activo', 1)
            ->orderBy('nombre')
            ->paginate($porPagina, ['*'], 'pagina', $pagina);
    }
    function crearUsuario($datos)
    {
        return $this->newQuery()->create($datos);
    }
    function existeUsername($username)
    {
        return $this->newQuery()->where('username', $username)->exists();
    }
    function darDeBaja($id)
    {
        return $this->newQuery()
            ->where('id', $id)
            ->update(['activo' => 0]);
    }
    function existeUsernameOtro($username, $id)
    {
        return $this->newQuery()
            ->where('username', $username)
            ->where('id', '!=', $id)
            ->exists();
    }
    function actualizar($id, $datos)
    {
        return $this->newQuery()->where('id', $id)->update($datos);
    }
}
