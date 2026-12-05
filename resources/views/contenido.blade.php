@extends('layout')

@section('contenido')
    <p>
        <a href="{{ route('tareas.index') }}">Todas</a>
        <a href="{{ route('tareas.index', ['pendientes' => 1]) }}">Pendientes</a>
    </p>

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
    @php
        $filtro = $soloPendientes ? ['pendientes' => 1] : [];
    @endphp
    <p>
        @if ($pagina > 1)
            <a href="{{ route('tareas.index', $filtro + ['pagina' => 1]) }}">Primera</a>
            <a href="{{ route('tareas.index', $filtro + ['pagina' => $pagina - 1]) }}">Anterior</a>
        @endif

        Página {{ $pagina }} de {{ $totalPaginas }}

        @if ($pagina < $totalPaginas)
            <a href="{{ route('tareas.index', $filtro + ['pagina' => $pagina + 1]) }}">Siguiente</a>
            <a href="{{ route('tareas.index', $filtro + ['pagina' => $totalPaginas]) }}">Última</a>
        @endif
    </p>
@endsection