<h1>Menú</h1>
<span><a href="{{ route('usuarios.index') }}">Gestión de usuarios</a></span>
<br>
<span><a href="{{ route('tareas.index') }}">Gestión de tareas</a></span>
<br>
<span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</span>
<br>