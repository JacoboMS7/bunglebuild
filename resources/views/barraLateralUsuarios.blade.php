<div>
    @if($_SESSION['rol'] === 'A')
        <span>Rol administrador</span>
        <br>
    @endif
    <span><a href="{{ route('menu') }}">Volver al menú</a></span>
    <br>
    <span><a href="{{ route('usuarios.crear') }}">Añadir usuario</a></span>
    <br>
    <span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </span>
    <br>

</div>