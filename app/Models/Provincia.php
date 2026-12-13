<?php

namespace App\Models;
use PDO;
/**
 * Summary of Provincia
 */
class Provincia
{
    /**
     * Summary of todasProvincias
     * @return array
     */
    function todasProvincias()
    {
        $sql = "SELECT * FROM provincias";
        return AccesoDB::getInstance()->conexion()->query($sql)->fetchAll(PDO::FETCH_OBJ);
    }
}
