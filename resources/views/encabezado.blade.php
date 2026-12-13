<nav class="navbar border-bottom px-3">
    <span class="navbar-brand mb-0 h1">Gestión BungleBuild</span>

    <div class="d-flex align-items-center gap-3">
        <span class="text-secondary small">
            {{ ($_SESSION['rol'] ?? null) === 'A' ? 'Administrador' : 'Operario' }}
        </span>
        <span class="text-secondary small">
            Inicio: {{ $_SESSION['hora_inicio'] ?? '' }}
        </span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary">Cerrar sesión</button>
        </form>
    </div>
</nav>