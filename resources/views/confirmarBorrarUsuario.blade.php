@extends('layout')

@section('contenido')
    <h1>¿Dar de baja a este usuario?</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <td>{{ $usuario->id }}</td>
        </tr>
        <tr>
            <th>Usuario</th>
            <td>{{ $usuario->username }}</td>
        </tr>
        <tr>
            <th>Contraseña</th>
            <td>{{ $usuario->password }}</td>
        </tr>
        <tr>
            <th>Nombre</th>
            <td>{{ $usuario->nombre }}</td>
        </tr>
        <tr>
            <th>Rol</th>
            <td>{{ $usuario->rol === 'A' ? 'Administrador' : 'Operario' }}</td>
        </tr>
    </table>

    @if ($bloqueo)
        <p>No puedes dar de baja tu propio usuario.</p>
    @else
        <form method="POST" action="{{ route('usuarios.borrar.procesar', $usuario->id) }}">
            @csrf
            <button type="submit">Confirmar baja</button>
        </form>
    @endif
@endsection