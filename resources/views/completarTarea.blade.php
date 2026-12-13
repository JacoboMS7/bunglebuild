@extends('layout')

@section('contenido')
    <h1>Completar tarea {{ $tarea->id }}</h1>
    @if (!empty($errores))
        <ul>
            @foreach ($errores as $mensaje)
                <li>{{ $mensaje }}</li>
            @endforeach
        </ul>
    @endif
    <table border="1">
        <tr>
            <th>NIF/CIF</th>
            <td>{{ $tarea->nif_cif }}</td>
        </tr>
        <tr>
            <th>Persona de contacto</th>
            <td>{{ $tarea->persona_contacto }}</td>
        </tr>
        <tr>
            <th>Teléfono</th>
            <td>{{ $tarea->telefono }}</td>
        </tr>
        <tr>
            <th>Correo electrónico</th>
            <td>{{ $tarea->email }}</td>
        </tr>
        <tr>
            <th>Descripción</th>
            <td>{{ $tarea->descripcion }}</td>
        </tr>
        <tr>
            <th>Dirección</th>
            <td>{{ $tarea->direccion }}</td>
        </tr>
        <tr>
            <th>Población</th>
            <td>{{ $tarea->poblacion }}</td>
        </tr>
        <tr>
            <th>Código postal</th>
            <td>{{ $tarea->codigo_postal }}</td>
        </tr>
        <tr>
            <th>Provincia</th>
            <td>{{ $tarea->provincia }}</td>
        </tr>
        <tr>
            <th>Anotaciones anteriores</th>
            <td>{{ $tarea->anotaciones_anteriores }}</td>
        </tr>
    </table>

    <form action="{{ route('tareas.completar.procesar', $tarea->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <h2>Estado</h2>
        <label><input type="radio" name="estado" value="R" @checked($valores['estado'] === 'R')> Realizada</label>
        <br>
        <label><input type="radio" name="estado" value="C" @checked($valores['estado'] === 'C')> Cancelada</label>

        <h2>Trabajo realizado</h2>
        <p>
            <label>Fecha de realización (aaaa-mm-dd)</label><br>
            <input type="text" id="fecha_realizacion" name="fecha_realizacion" value="{{ $valores['fecha_realizacion'] }}">
        </p>
        <p>
            <label>Anotaciones posteriores</label><br>
            <textarea id="anotaciones_posteriores"
                name="anotaciones_posteriores">{{ $valores['anotaciones_posteriores'] }}</textarea>
        </p>
        <p>
            <label>Fichero resumen (PDF, DOC, DOCX o TXT, máx. 5 MB)</label><br>
            <input type="file" id="fichero_resumen" name="fichero_resumen">
        </p>
        <p>
            <label>Fotos del trabajo (JPG o PNG, máx. 5 MB cada una)</label><br>
            <input type="file" id="fotos" name="fotos[]" multiple accept="image/*">
        </p>
        <button type="submit">Completar tarea</button>
    </form>
    <p><a href="{{ route('tareas.index') }}">Cancelar</a></p>
@endsection