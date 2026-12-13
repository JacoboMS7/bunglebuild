<?php

/**
 * Summary of validarFormularioNuevoUsuario
 * @param mixed $datos
 * @param mixed $usernameExiste
 * @return array{errores: string[], validado: bool}
 */
function validarFormularioNuevoUsuario($datos, $usernameExiste)
{
    $errores = [];
    $username = trim($datos['username'] ?? '');
    if ($username === '') {
        $errores['username'] = 'El nombre de usuario es obligatorio.';
    } elseif (mb_strlen($username) > 30) {
        $errores['username'] = 'El nombre de usuario no puede tener más de 30 caracteres.';
    } elseif ($usernameExiste) {
        $errores['username'] = 'Ya existe un usuario con ese nombre.';
    }
    $password = $datos['password'] ?? '';
    if ($password === '') {
        $errores['password'] = 'La contraseña es obligatoria.';
    }
    $nombre = trim($datos['nombre'] ?? '');
    if ($nombre === '') {
        $errores['nombre'] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($nombre) > 100) {
        $errores['nombre'] = 'El nombre no puede tener más de 100 caracteres.';
    }
    $rol = trim($datos['rol'] ?? '');
    if ($rol === '') {
        $errores['rol'] = 'El rol es obligatorio.';
    } elseif (!in_array($rol, ['A', 'O'], true)) {
        $errores['rol'] = 'El rol no es válido.';
    }
    return [
        'validado' => count($errores) === 0,
        'errores' => $errores,
    ];
}
/**
 * Summary of validarFormularioEditarUsuario
 * @param mixed $datos
 * @param mixed $usernameExisteOtro
 * @return array{errores: string[], validado: bool}
 */
function validarFormularioEditarUsuario($datos, $usernameExisteOtro)
{
    $errores = [];
    $username = trim($datos['username'] ?? '');
    if ($username === '') {
        $errores['username'] = 'El nombre de usuario es obligatorio.';
    } elseif (mb_strlen($username) > 30) {
        $errores['username'] = 'El nombre de usuario no puede tener más de 30 caracteres.';
    } elseif ($usernameExisteOtro) {
        $errores['username'] = 'Ya existe otro usuario con ese nombre.';
    }
    $password = $datos['password'] ?? '';
    if ($password === '') {
        $errores['password'] = 'La contraseña es obligatoria.';
    }
    return [
        'validado' => count($errores) === 0,
        'errores' => $errores,
    ];
}