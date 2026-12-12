<div>
    @if($_SESSION['rol'] === 'O')
        <span>Rol operario</span>
        <br>
    @else
        <span>Rol administrador</span>
        <br>
    @endif
    <span><a href="{{ route('tareas.index', ['descripcion' => $descripcion]) }}">Todas</a></span>
    <br>
    <span><a
            href="{{ route('tareas.index', ['pendientes' => 1, 'descripcion' => $descripcion]) }}">Pendientes</a></span>
    <br>
    @if ($_SESSION['rol'] === 'A')
        <span><a href="{{ route('tareas.crear') }}">Nueva tarea</a></span>
    @endif
    <br>
    <span>
        <form method="GET" action="{{ route('tareas.index') }}">
            @if ($soloPendientes)
                <input type="hidden" name="pendientes" value="1">
            @endif
            <input type="text" name="descripcion" value="{{ $descripcion ?? '' }}">
            <button type="submit">Buscar</button>
        </form>
    </span>
    <br>
    @if($_SESSION['rol'] === 'A')
        <span><a href="{{ route('menu') }}">Volver al menú</a></span>
        <br>
    @endif
    <span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </span>
    <br>
</div>