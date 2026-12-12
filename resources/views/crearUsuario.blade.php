@extends('layout')

@section('barraLateral')
    @include('barraLateralUsuarios')
@endsection

@section('contenido')
    <h1>Añadir usuario</h1>

    @if (!empty($errores))
        <div>
            <p><strong>No se ha podido crear el usuario. Revisa los siguientes errores:</strong></p>
            <ul>
                @foreach ($errores as $mensaje)
                    <li>{{ $mensaje }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('usuarios.guardar') }}" method="POST">
        @csrf
        <div>
            <label for="username">Usuario</label>
            <input type="text" id="username" name="username" value="{{ $valores['username'] }}">
            @if (isset($errores['username'])) <span>{{ $errores['username'] }}</span> @endif
        </div>
        <br>
        <div>
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password">
            @if (isset($errores['password'])) <span>{{ $errores['password'] }}</span> @endif
        </div>
        <br>
        <div>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="{{ $valores['nombre'] }}">
            @if (isset($errores['nombre'])) <span>{{ $errores['nombre'] }}</span> @endif
        </div>
        <br>
        <div>
            <label for="rol">Rol</label>
            <select id="rol" name="rol">
                <option value="">Elige un rol</option>
                <option value="A" @selected($valores['rol'] === 'A')>Administrador</option>
                <option value="O" @selected($valores['rol'] === 'O')>Operario</option>
            </select>
            @if (isset($errores['rol'])) <span>{{ $errores['rol'] }}</span> @endif
        </div>
        <br>
        <button type="submit">Guardar usuario</button>
    </form>

    <p><a href="{{ route('usuarios.index') }}">Cancelar</a></p>
@endsection