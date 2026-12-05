@extends('layout')

@section('contenido')
    <h1>Tareas</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tareas as $tarea)
                <tr>
                    <td>{{ $tarea->id }}</td>
                    <td>{{ $tarea->descripcion }}</td>
                    <td>{{ $tarea->estado }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection