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
                    @switch($tarea->estado)
                        @case('P')
                        <td>Pendiente</td>
                        @break
                        @case('B')
                        <td>Esperando a ser aprobada</td>
                        @break
                        @case('R')
                        <td>Realizada</td>
                        @break
                        @case('C')
                        <td>Cancelada</td>
                        @break
                    @endswitch
                    <td>
                        <a href="{{ route('tareas.mostrar', $tarea->id) }}">Ver</a>
                        @if ($_SESSION['rol'] === 'A')
                            <a href="{{ route('tareas.modificar', $tarea->id) }}">Modificar</a>
                            <a href="{{ route('tareas.borrar', $tarea->id) }}">Borrar</a>
                        @endif
                        @if ($_SESSION['rol'] === 'O' && $tarea->estado === 'P')
                            <a href="{{ route('tareas.completar', $tarea->id) }}">Completar</a>
                        @endif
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