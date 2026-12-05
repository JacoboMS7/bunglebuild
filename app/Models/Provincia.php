<?php

namespace App\Models;
use PDO;
class Provincia
{
    function todasProvincias()
    {
        $sql = "SELECT * FROM provincias";
        return AccesoDB::getInstance()->conexion()->query($sql)->fetchAll(PDO::FETCH_OBJ);
    }
}
