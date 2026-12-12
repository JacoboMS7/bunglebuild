<h1>Menú</h1>

<ul>
    <li><a href="{{ route('usuarios.index') }}">Gestión de usuarios</a></li>
    <li><a href="{{ route('tareas.index') }}">Gestión de tareas</a></li>
    <li>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </li>
</ul>