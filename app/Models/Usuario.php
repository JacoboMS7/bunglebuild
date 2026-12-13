<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use PDO;

/**
 * Summary of Usuario
 */
class Usuario extends Model
{
    /**
     * Summary of table
     * @var string
     */
    protected $table = 'usuarios';
    /**
     * Summary of timestamps
     * @var 
     */
    public $timestamps = false;
    /**
     * Summary of fillable
     * @var array
     */
    protected $fillable = ['username', 'password', 'nombre', 'rol'];
    /**
     * Summary of login
     * @param mixed $usuario
     * @param mixed $contrasena
     */
    function login($usuario, $contrasena)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "SELECT * FROM usuarios WHERE username = :username AND password = :password AND activo = 1";
        $stm = $pdo->prepare($sql);
        $stm->execute(["username" => $usuario, "password" => $contrasena]);
        return $stm->fetch(PDO::FETCH_OBJ);
    }
    /**
     * Summary of buscarRol
     * @param mixed $rol
     * @return array
     */
    function buscarRol($rol)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "SELECT * FROM usuarios WHERE rol = :rol";
        $stm = $pdo->prepare($sql);
        $stm->bindValue(":rol", $rol, PDO::PARAM_STR);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_OBJ);
    }
    /**
     * Summary of buscarPorID
     * @param mixed $id
     */
    function buscarPorID($id)
    {
        $pdo = AccesoDB::getInstance()->conexion();
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stm = $pdo->prepare($sql);
        $stm->execute(["id" => $id]);
        return $stm->fetch(PDO::FETCH_OBJ);
    }
    /**
     * Summary of listarTodos
     * @param mixed $porPagina
     * @param mixed $pagina
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    function listarTodos($porPagina, $pagina)
    {
        return $this->newQuery()
            ->where('activo', 1)
            ->orderBy('nombre')
            ->paginate($porPagina, ['*'], 'pagina', $pagina);
    }
    /**
     * Summary of crearUsuario
     * @param mixed $datos
     * @return Usuario
     */
    function crearUsuario($datos)
    {
        return $this->newQuery()->create($datos);
    }
    /**
     * Summary of existeUsername
     * @param mixed $username
     * @return bool
     */
    function existeUsername($username)
    {
        return $this->newQuery()->where('username', $username)->exists();
    }
    /**
     * Summary of darDeBaja
     * @param mixed $id
     * @return bool|int
     */
    function darDeBaja($id)
    {
        return $this->newQuery()
            ->where('id', $id)
            ->update(['activo' => 0]);
    }
    /**
     * Summary of existeUsernameOtro
     * @param mixed $username
     * @param mixed $id
     * @return bool
     */
    function existeUsernameOtro($username, $id)
    {
        return $this->newQuery()
            ->where('username', $username)
            ->where('id', '!=', $id)
            ->exists();
    }
    /**
     * Summary of actualizar
     * @param mixed $id
     * @param mixed $datos
     * @return bool|int
     */
    function actualizar($id, $datos)
    {
        return $this->newQuery()->where('id', $id)->update($datos);
    }
}
