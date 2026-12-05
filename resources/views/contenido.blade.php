@extends('layout')

@section('contenido')

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tareas as $tarea)
                <tr>
                    <td>{{ $tarea->id }}</td>
                    <td>{{ $tarea->descripcion }}</td>
                    <td>{{ $tarea->estado }}</td>
                    <td><button type="button">Modificar</button>
                        <button type="button">Borrar</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @php
        $filtro = [];
        if ($soloPendientes) {
            $filtro['pendientes'] = 1;
        }
        if (!empty($descripcion)) {
            $filtro['descripcion'] = $descripcion;
        }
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