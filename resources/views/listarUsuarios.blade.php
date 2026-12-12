@extends('layout')

@section('barraLateral')
    @include('barraLateralUsuarios')
@endsection

@section('contenido')
    <h1>Usuarios</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Nombre</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->username }}</td>
                    <td>{{ $usuario->nombre }}</td>
                    <td>{{ $usuario->rol === 'A' ? 'Administrador' : 'Operario' }}</td>
                    <td>
                        <a href="{{ route('usuarios.modificar', $usuario->id) }}">Modificar</a>
                        <a href="{{ route('usuarios.borrar', $usuario->id) }}">Borrar</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>
        @if ($usuarios->currentPage() > 1)
            <a href="{{ route('usuarios.index', ['pagina' => 1]) }}">Primera</a>
            <a href="{{ route('usuarios.index', ['pagina' => $usuarios->currentPage() - 1]) }}">Anterior</a>
        @endif

        Página {{ $usuarios->currentPage() }} de {{ $usuarios->lastPage() }}

        @if ($usuarios->hasMorePages())
            <a href="{{ route('usuarios.index', ['pagina' => $usuarios->currentPage() + 1]) }}">Siguiente</a>
            <a href="{{ route('usuarios.index', ['pagina' => $usuarios->lastPage()]) }}">Última</a>
        @endif
    </p>
@endsection