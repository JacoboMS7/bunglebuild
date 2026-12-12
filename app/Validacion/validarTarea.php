<?php

require_once __DIR__ . '/funcionesValidacion.php';

function validarFormularioNuevaTarea(array $datos, array $provincias, array $operarios)
{
    $errores = [];
    $nif = trim($datos['nif_cif'] ?? '');
    if ($nif === '') {
        $errores['nif_cif'] = 'El NIF/CIF es obligatorio.';
    } elseif (!validarDniCifNie($nif)) {
        $errores['nif_cif'] = 'El NIF/CIF no es válido.';
    }
    $personaContacto = trim($datos['persona_contacto'] ?? '');
    if ($personaContacto === '') {
        $errores['persona_contacto'] = 'La persona de contacto es obligatoria.';
    }
    $telefono = trim($datos['telefono'] ?? '');
    if ($telefono === '') {
        $errores['telefono'] = 'El teléfono de contacto es obligatorio.';
    } elseif (!validarTelefono($telefono)) {
        $errores['telefono'] = 'El teléfono debe tener 9 dígitos (puede llevar espacios, guiones o puntos).';
    }
    $email = trim($datos['email'] ?? '');
    if ($email === '') {
        $errores['email'] = 'El correo electrónico es obligatorio.';
    } elseif (!validarEmail($email)) {
        $errores['email'] = 'El correo electrónico no es válido.';
    }
    $descripcion = trim($datos['descripcion'] ?? '');
    if ($descripcion === '') {
        $errores['descripcion'] = 'La descripción es obligatoria.';
    }
    $direccion = trim($datos['direccion'] ?? '');
    if ($direccion === '') {
        $errores['direccion'] = 'La dirección es obligatoria.';
    } elseif (!validarDireccion($direccion)) {
        $errores['direccion'] = 'La dirección no es válida.';
    }
    $poblacion = trim($datos['poblacion'] ?? '');
    if ($poblacion === '') {
        $errores['poblacion'] = 'La población es obligatoria.';
    } elseif (!validarPoblacion($poblacion)) {
        $errores['poblacion'] = 'La población no es válida.';
    }
    $provincia = trim($datos['provincia'] ?? '');
    $codigosProvincias = [];
    foreach ($provincias as $p) {
        $codigosProvincias[] = $p->codigo;
    }
    if ($provincia === '') {
        $errores['provincia'] = 'La provincia es obligatoria.';
    } elseif (!validarProvinciaBD($provincia, $codigosProvincias)) {
        $errores['provincia'] = 'La provincia seleccionada no es válida.';
    }
    $codigoPostal = trim($datos['codigo_postal'] ?? '');
    if ($codigoPostal === '') {
        $errores['codigo_postal'] = 'El código postal es obligatorio.';
    } elseif (!validarCodigoPostal($codigoPostal)) {
        $errores['codigo_postal'] = 'El código postal debe tener 5 números.';
    } elseif ($provincia !== '' && !coincidePostalProvincia($codigoPostal, $provincia)) {
        $errores['codigo_postal'] = 'Los dos primeros dígitos del código postal no coinciden con la provincia.';
    }
    $estado = trim($datos['estado'] ?? '');
    if ($estado === '') {
        $errores['estado'] = 'El estado es obligatorio.';
    } elseif (!validarEstado($estado)) {
        $errores['estado'] = 'El estado no es válido.';
    }
    $operarioId = trim($datos['operario_id'] ?? '');
    $idsOperarios = [];
    foreach ($operarios as $o) {
        $idsOperarios[] = (string) $o->id;
    }
    if ($operarioId === '') {
        $errores['operario_id'] = 'El operario encargado es obligatorio.';
    } elseif (!in_array($operarioId, $idsOperarios, true)) {
        $errores['operario_id'] = 'El operario seleccionado no es válido.';
    }
    $fechaRealizacion = trim($datos['fecha_realizacion'] ?? '');
    if ($fechaRealizacion === '') {
        $errores['fecha_realizacion'] = 'La fecha de realización es obligatoria.';
    } elseif (!validarFecha($fechaRealizacion)) {
        $errores['fecha_realizacion'] = 'La fecha de realización debe tener formato aaaa-mm-dd y ser válida.';
    } elseif (!fechaPosteriorAHoy($fechaRealizacion)) {
        $errores['fecha_realizacion'] = 'La fecha de realización debe ser posterior a la fecha actual.';
    }
    $anotacionesAnteriores = trim($datos['anotaciones_anteriores'] ?? '');
    if ($anotacionesAnteriores === '') {
        $errores['anotaciones_anteriores'] = 'Las anotaciones anteriores son obligatorias.';
    }
    return [
        'validado' => count($errores) === 0,
        'errores' => $errores,
    ];
}
function validarFormularioModificarTarea(array $datos, array $provincias, array $operarios): array
{
    $resultado = validarFormularioNuevaTarea($datos, $provincias, $operarios);
    $errores = $resultado['errores'];
    $estado = trim($datos['estado'] ?? '');
    $fechaRealizacion = trim($datos['fecha_realizacion'] ?? '');
    if (in_array($estado, ['R', 'C'], true) && validarFecha($fechaRealizacion)) {
        unset($errores['fecha_realizacion']);
    }
    $anotacionesPosteriores = trim($datos['anotaciones_posteriores'] ?? '');
    if ($anotacionesPosteriores === '') {
        $errores['anotaciones_posteriores'] = 'Las anotaciones posteriores son obligatorias.';
    }
    return [
        'validado' => count($errores) === 0,
        'errores' => $errores,
    ];
}