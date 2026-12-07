<?php

require_once __DIR__ . '/validarNuevaTarea.php';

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