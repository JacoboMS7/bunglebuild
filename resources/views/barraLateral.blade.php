<div>
    <span><a href="{{ route('tareas.index', ['descripcion' => $descripcion]) }}">Todas</a></span>
    <br>
    <span><a
            href="{{ route('tareas.index', ['pendientes' => 1, 'descripcion' => $descripcion]) }}">Pendientes</a></span>
    <br>
    @if ($_SESSION['rol'] === 'A')
        <span><a href="{{ route('tareas.crear') }}">Nueva tarea</a></span>
    @endif
    <br>
    @if($_SESSION['rol'] === 'A')
        <span><a href="{{ route('menu') }}">Volver al menú</a></span>
        <br>
    @endif
    <span>
        <form method="GET" action="{{ route('tareas.index') }}">
            @csrf
            @if ($soloPendientes)
                <input type="hidden" name="pendientes" value="1">
            @endif
            <label for="descripcion">Buscar por descripción</label>
            <input type="text" name="descripcion" value="{{ $descripcion ?? '' }}">
            <button type="submit">Buscar</button>
        </form>
    </span>
    <br>
</div>