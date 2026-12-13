<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-dark">
    <div class="container mt-5" style="max-width: 360px;">
        <h1 class="h4 mb-4 text-center">Menú</h1>

        <div class="d-grid gap-2">
            <a href="{{ route('usuarios.index') }}" class="btn btn-primary">Gestión de usuarios</a>
            <a href="{{ route('tareas.index') }}" class="btn btn-primary">Gestión de tareas</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary w-100">Cerrar sesión</button>
            </form>
        </div>
    </div>
</body>

</html>