<?php
/**
 * @var mixed
 */
$letrasMinusculas = [
    'a',
    'b',
    'c',
    'd',
    'e',
    'f',
    'g',
    'h',
    'i',
    'j',
    'k',
    'l',
    'm',
    'n',
    'o',
    'p',
    'q',
    'r',
    's',
    't',
    'u',
    'v',
    'w',
    'x',
    'y',
    'z'
];
/**
 * @var mixed
 */
$letrasMayusculas = [
    'A',
    'B',
    'C',
    'D',
    'E',
    'F',
    'G',
    'H',
    'I',
    'J',
    'K',
    'L',
    'M',
    'N',
    'O',
    'P',
    'Q',
    'R',
    'S',
    'T',
    'U',
    'V',
    'W',
    'X',
    'Y',
    'Z'
];
/**
 * @var mixed
 */
$numeros = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
/**
 * @var mixed
 */
$separadoresDireccion = [' ', ',', '.', '-', '/', 'º', 'ª'];
/**
 * @var mixed
 */
$caracteresEspanol = [
    'ñ',
    'á',
    'é',
    'í',
    'ó',
    'ú',
    'ü',
    'à',
    'è',
    'ò',
    'ç',
    'Ñ',
    'Á',
    'É',
    'Í',
    'Ó',
    'Ú',
    'Ü',
    'À',
    'È',
    'Ò',
    'Ç'
];
/**
 * @var mixed
 */
$provincias = [
    '01' => 'Álava',
    '02' => 'Albacete',
    '03' => 'Alicante',
    '04' => 'Almería',
    '05' => 'Ávila',
    '06' => 'Badajoz',
    '07' => 'Baleares',
    '08' => 'Barcelona',
    '09' => 'Burgos',
    '10' => 'Cáceres',
    '11' => 'Cádiz',
    '12' => 'Castellón',
    '13' => 'Ciudad Real',
    '14' => 'Córdoba',
    '15' => 'A Coruña',
    '16' => 'Cuenca',
    '17' => 'Girona',
    '18' => 'Granada',
    '19' => 'Guadalajara',
    '20' => 'Gipuzkoa',
    '21' => 'Huelva',
    '22' => 'Huesca',
    '23' => 'Jaén',
    '24' => 'León',
    '25' => 'Lleida',
    '26' => 'La Rioja',
    '27' => 'Lugo',
    '28' => 'Madrid',
    '29' => 'Málaga',
    '30' => 'Murcia',
    '31' => 'Navarra',
    '32' => 'Ourense',
    '33' => 'Asturias',
    '34' => 'Palencia',
    '35' => 'Las Palmas',
    '36' => 'Pontevedra',
    '37' => 'Salamanca',
    '38' => 'S.C. Tenerife',
    '39' => 'Cantabria',
    '40' => 'Segovia',
    '41' => 'Sevilla',
    '42' => 'Soria',
    '43' => 'Tarragona',
    '44' => 'Teruel',
    '45' => 'Toledo',
    '46' => 'Valencia',
    '47' => 'Valladolid',
    '48' => 'Bizkaia',
    '49' => 'Zamora',
    '50' => 'Zaragoza',
    '51' => 'Ceuta',
    '52' => 'Melilla'
];
$GLOBALS['letrasMinusculas'] = $letrasMinusculas;
$GLOBALS['letrasMayusculas'] = $letrasMayusculas;
$GLOBALS['numeros'] = $numeros;
$GLOBALS['separadoresDireccion'] = $separadoresDireccion;
$GLOBALS['caracteresEspanol'] = $caracteresEspanol;
$GLOBALS['provincias'] = $provincias;
/**
 * Summary of validarDniCifNie
 * @param mixed $dni
 * @return bool
 */
function validarDniCifNie($dni)
{
    $dni = trim($dni);
    $dni = strtoupper($dni);
    $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
    $letrasControl = 'JABCDEFGHI';

    if (!preg_match('/^[A-Z0-9]{9}$/', $dni)) {
        return false;
    }

    if (preg_match('/^[0-9]{8}[A-Z]$/', $dni)) {
        $numero = substr($dni, 0, 8);
        $letra = substr($dni, -1);
        return $letra === $letras[$numero % 23];
    }

    if (preg_match('/^[XYZ][0-9]{7}[A-Z]$/', $dni)) {
        $numero = str_replace(['X', 'Y', 'Z'], ['0', '1', '2'], substr($dni, 0, 1)) . substr($dni, 1, 7);
        $letra = substr($dni, -1);
        return $letra === $letras[$numero % 23];
    }

    if (preg_match('/^[ABCDEFGHJNPQRSUVW][0-9]{7}[A-Z0-9]$/', $dni)) {
        $sumaPar = 0;
        $sumaImpar = 0;

        for ($i = 2; $i <= 6; $i += 2) {
            $sumaPar += (int) $dni[$i];
        }
        for ($i = 1; $i <= 7; $i += 2) {
            $doble = (int) $dni[$i] * 2;
            $sumaImpar += $doble > 9 ? $doble - 9 : $doble;
        }

        $sumaTotal = $sumaPar + $sumaImpar;
        $control = (10 - ($sumaTotal % 10)) % 10;

        $controlEsperado = $dni[8];
        if (ctype_alpha($controlEsperado)) {
            return $controlEsperado === $letrasControl[$control];
        } else {
            return (int) $controlEsperado === $control;
        }
    }

    return false;
}
/**
 * Summary of validarTelefono
 * @param mixed $telefono
 * @return bool
 */
function validarTelefono($telefono)
{
    $separadores = [' ', '-', '.'];
    $telefono = trim($telefono);
    $totalDigitos = 0;
    foreach (mb_str_split($telefono) as $caracter) {
        if (in_array($caracter, $separadores, true)) {
            continue;
        }
        if (!is_numeric($caracter)) {
            return false;
        }
        $totalDigitos++;
    }
    if ($totalDigitos !== 9) {
        return false;
    }
    return true;
}
/**
 * Summary of validarEmail
 * @param mixed $email
 * @return bool
 */
function validarEmail($email)
{
    $email = trim($email);
    if (strpos($email, '@') === false || strpos($email, '..') !== false) {
        return false;
    }

    $partes = explode('@', $email);
    $local = $partes[0];
    $dominio = $partes[1];
    if ($local === '' || $dominio === '') {
        return false;
    }

    global $letrasMinusculas, $letrasMayusculas, $numeros;
    $charsPermitidosEnLocal = array_merge(
        $letrasMinusculas,
        $letrasMayusculas,
        $numeros,
    );
    foreach (str_split($local) as $caracter) {
        if (!in_array($caracter, $charsPermitidosEnLocal)) {
            return false;
        }
    }

    if (substr_count($dominio, '.') !== 1) {
        return false;
    }
    $partesDominio = explode('.', $dominio);
    $nombreDominio = $partesDominio[0];
    $extension = $partesDominio[1];
    if (strlen($extension) < 2) {
        return false;
    }
    $charsPermitidosEnDominio = array_merge(
        $letrasMinusculas,
        $letrasMayusculas,
        $numeros,
        ["-"]
    );
    foreach ([$nombreDominio, $extension] as $parte) {
        if ($parte === '' || strlen($parte) > 63) {
            return false;
        }
        if ($parte[0] === '-' || $parte[strlen($parte) - 1] === '-') {
            return false;
        }
        foreach (str_split($parte) as $caracter) {
            if (!in_array($caracter, $charsPermitidosEnDominio)) {
                return false;
            }
        }
    }
    return true;
}
/**
 * Summary of validarDireccion
 * @param mixed $direccion
 * @return bool
 */
function validarDireccion($direccion)
{
    $direccion = trim($direccion);
    $longitud = mb_strlen($direccion);
    if ($longitud < 5) {
        return false;
    }

    global $letrasMinusculas, $letrasMayusculas, $numeros, $separadoresDireccion, $caracteresEspanol;
    $charsPermitidos = array_merge(
        $letrasMinusculas,
        $letrasMayusculas,
        $numeros,
        $separadoresDireccion,
        $caracteresEspanol
    );
    foreach (mb_str_split($direccion) as $caracter) {
        if (!in_array($caracter, $charsPermitidos)) {
            return false;
        }
    }
    return true;
}
/**
 * Summary of validarPoblacion
 * @param mixed $poblacion
 * @return bool
 */
function validarPoblacion($poblacion)
{
    $poblacion = trim($poblacion);
    $longitud = mb_strlen($poblacion);
    if ($longitud < 1) {
        return false;
    }
    global $letrasMinusculas, $letrasMayusculas, $caracteresEspanol;
    $charsPermitidos = array_merge(
        $letrasMinusculas,
        $letrasMayusculas,
        $caracteresEspanol,
        [" "],
        ["-"],
        ["'"]
    );
    foreach (mb_str_split($poblacion) as $caracter) {
        if (!in_array($caracter, $charsPermitidos)) {
            return false;
        }
    }
    return true;
}
/**
 * Summary of validarEstado
 * @param mixed $estado
 * @return bool
 */
function validarEstado($estado)
{
    $estadosValidos = ["B", "P", "R", "C"];
    $estado = trim($estado);
    if (!in_array($estado, $estadosValidos)) {
        return false;
    }
    return true;
}
/**
 * Summary of validarProvincia
 * @param mixed $codigo
 * @return bool
 */
function validarProvincia($codigo)
{
    global $provincias;
    $codigo = trim($codigo);
    if (!array_key_exists($codigo, $provincias)) {
        return false;
    }
    return true;
}
/**
 * Summary of validarProvinciaBD
 * @param mixed $codigo
 * @param array $codigosProvincias
 * @return bool
 */
function validarProvinciaBD($codigo, array $codigosProvincias)
{
    return in_array(trim($codigo), $codigosProvincias, true);
}
/**
 * Summary of validarCodigoPostal
 * @param mixed $codigoPostal
 * @return bool
 */
function validarCodigoPostal($codigoPostal)
{
    $codigoPostal = trim($codigoPostal);
    if (strlen($codigoPostal) !== 5 || !is_numeric($codigoPostal)) {
        return false;
    }
    return true;
}
/**
 * Summary of coincidePostalProvincia
 * @param mixed $codigoPostal
 * @param mixed $provincia
 * @return bool
 */
function coincidePostalProvincia($codigoPostal, $provincia)
{
    $codigoPostal = substr(trim($codigoPostal), 0, 2);
    $provincia = trim($provincia);
    if ($codigoPostal !== $provincia) {
        return false;
    }
    return true;
}
/**
 * Summary of validarFecha
 * @param mixed $fecha
 * @return bool
 */
function validarFecha($fecha)
{
    global $numeros;
    $fecha = trim($fecha);
    $partes = explode('-', $fecha);
    if (count($partes) !== 3) {
        return false;
    }
    $año = $partes[0];
    $mes = $partes[1];
    $dia = $partes[2];
    if (strlen($año) !== 4 || strlen($mes) !== 2 || strlen($dia) !== 2) {
        return false;
    }
    foreach (str_split($año . $mes . $dia) as $caracter) {
        if (!in_array($caracter, $numeros)) {
            return false;
        }
    }
    if (!checkdate((int) $mes, (int) $dia, (int) $año)) {
        return false;
    }
    return true;
}
/**
 * Summary of fechaPosteriorAHoy
 * @param mixed $fecha
 * @return bool
 */
function fechaPosteriorAHoy($fecha)
{
    $fecha = trim($fecha);
    if (!validarFecha($fecha)) {
        return false;
    }
    return $fecha > date('Y-m-d');
}
/**
 * Summary of validarEstadoCompletar
 * @param mixed $estado
 * @return bool
 */
function validarEstadoCompletar($estado)
{
    $estado = trim($estado);
    if (!in_array($estado, ['R', 'C'])) {
        return false;
    }
    return true;
}
/**
 * Summary of validarArchivo
 * @param mixed $archivo
 * @return bool
 */
function validarArchivo($archivo)
{
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    return true;
}
/**
 * Summary of validarFoto
 * @param mixed $archivo
 * @return bool
 */
function validarFoto($archivo)
{
    if (!validarArchivo($archivo)) {
        return false;
    }
    if (getimagesize($archivo['tmp_name']) === false) {
        return false;
    }
    return true;
}
/**
 * Summary of archivosMultiples
 * @param mixed $campo
 * @return array{error: mixed, name: mixed, size: mixed, "tmp_name": mixed[]}
 */
function archivosMultiples($campo)
{
    $lista = [];
    foreach ($campo['name'] as $i => $nombre) {
        $lista[] = [
            'name' => $nombre,
            'tmp_name' => $campo['tmp_name'][$i],
            'error' => $campo['error'][$i],
            'size' => $campo['size'][$i],
        ];
    }
    return $lista;
}