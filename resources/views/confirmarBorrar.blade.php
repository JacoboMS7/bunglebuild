@extends('layout')

@section('contenido')
    <h1>¿Borrar esta tarea?</h1>

    <table border="1">
        <tr><th>ID</th><td>{{ $tarea->id }}</td></tr>
        <tr><th>NIF/CIF</th><td>{{ $tarea->nif_cif }}</td></tr>
        <tr><th>Persona de contacto</th><td>{{ $tarea->persona_contacto }}</td></tr>
        <tr><th>Descripción</th><td>{{ $tarea->descripcion }}</td></tr>
        <tr><th>Estado</th><td>{{ $tarea->estado }}</td></tr>
        <tr>
            <th>Fecha de realización</th>
            <td>{{ $tarea->fecha_realizacion ? date('d/m/Y', strtotime($tarea->fecha_realizacion)) : '—' }}</td>
        </tr>
    </table>

    <form method="POST" action="{{ route('tareas.borrar.procesar', $tarea->id) }}">
        @csrf
        <button type="submit">Sí, borrar</button>
    </form>

    <p><a href="{{ route('tareas.index') }}">No, volver al listado</a></p>
@endsection