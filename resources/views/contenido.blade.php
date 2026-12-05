@extends('layout')

@section('contenido')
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
    <p>
        @if ($pagina > 1)
            <a href="{{ route('tareas.index', ['pagina' => 1]) }}">Primera</a>
            <a href="{{ route('tareas.index', ['pagina' => $pagina - 1]) }}">Anterior</a>
        @endif

        Página {{ $pagina }} de {{ $totalPaginas }}

        @if ($pagina < $totalPaginas)
            <a href="{{ route('tareas.index', ['pagina' => $pagina + 1]) }}">Siguiente</a>
            <a href="{{ route('tareas.index', ['pagina' => $totalPaginas]) }}">Última</a>
        @endif
    </p>
@endsection