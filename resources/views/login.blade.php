<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <form action="{{ route('login.submit') }}" method="POST">
        usuario: <input type="text" name="username">
        contraseña: <input type="password" name="password">
        recuerdame: <input type="checkbox" name="recuerdame">
        <button type="submit">Entrar</button>
    </form>
</body>

</html>