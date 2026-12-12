@extends('layout')

@section('barraLateral')
    @include('barraLateralVolverUsuarios')
@endsection

@section('contenido')
    <h1>Modificar usuario nº {{ $usuario->id }}</h1>

    @if (!empty($errores))
        <div>
            <p><strong>No se ha podido modificar el usuario. Revisa los siguientes errores:</strong></p>
            <ul>
                @foreach ($errores as $mensaje)
                    <li>{{ $mensaje }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('usuarios.modificar.procesar', $usuario->id) }}" method="POST">
        @csrf
        <div>
            <label for="username">Usuario</label>
            <input type="text" id="username" name="username" value="{{ $valores['username'] }}">
            @if (isset($errores['username']))
                <span>{{ $errores['username'] }}</span>
            @endif
        </div>
        <br>
        <div>
            <label for="password">Nueva contraseña</label>
            <input type="password" id="password" name="password">
            @if (isset($errores['password']))
                <span>{{ $errores['password'] }}</span>
            @endif
        </div>
        <br>
        <button type="submit">Guardar cambios</button>
    </form>

    <p><a href="{{ route('usuarios.index') }}">Cancelar</a></p>
@endsection