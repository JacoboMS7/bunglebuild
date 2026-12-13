<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de tareas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-dark">
    @include('encabezado')

    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 p-3 border-end">
                @include($barraLateral)
            </aside>

            <main class="col-md-9 col-lg-10 p-4">
                @yield('contenido')
            </main>
        </div>
    </div>

    <footer class="text-center text-secondary py-3 border-top">
        @include('piePagina')
    </footer>
</body>

</html>