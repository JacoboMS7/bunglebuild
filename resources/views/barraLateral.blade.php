<div>
    <span><a href="{{ route('tareas.index', ['descripcion' => $descripcion]) }}">Todas</a></span>
    <br>
    <span><a
            href="{{ route('tareas.index', ['pendientes' => 1, 'descripcion' => $descripcion]) }}">Pendientes</a></span>
    <br>
    @if (session('rol') === 'A')
        <span><a href="{{ route('tareas.create') }}">Nueva tarea</a></span>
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
    <span><button type="button">Cerrar sesión</button></span>
    <br>
</div>