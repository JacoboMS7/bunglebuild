<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-dark d-flex align-items-center min-vh-100">
    <div class="container" style="max-width: 360px;">
        <h1 class="h4 mb-4 text-center">Gestión de tareas</h1>
        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Usuario</label>
                <input type="text" id="username" name="username" class="form-control" value="{{ $username ?? '' }}">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" id="password" name="password" class="form-control">
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" id="recuerdame" name="recuerdame" value="1" class="form-check-input">
                <label for="recuerdame" class="form-check-label">Recuérdame</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</body>

</html>