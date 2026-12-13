@extends('layout')

@section('contenido')
    <h1>Tarea nº {{ $tarea->id ?? '' }}</h1>
    <p>id de la tarea {{ $tarea->id ?? '' }}</p>
    <p>persona de contacto {{ $tarea->persona_contacto ?? '' }}</p>
    <p>telefono {{ $tarea->telefono ?? '' }}</p>
    <p>email {{ $tarea->email ?? '' }}</p>
    <p>descripcion {{ $tarea->descripcion ?? '' }}</p>
    <p>direccion {{ $tarea->direccion ?? '' }}</p>
    <p>poblacion {{ $tarea->poblacion ?? '' }}</p>
    <p>codigo postal {{ $tarea->codigo_postal ?? '' }}</p>
    <p>provincia {{ $tarea->provincia ?? '' }}</p>
    <p>estado {{ $tarea->estado ?? '' }}</p>
    <p>fecha creacion {{ $tarea->fecha_creacion ?? '' }}</p>
    <p>id del operario {{ $tarea->operario_id ?? '' }}</p>
    <p>fecha de realizacion {{ $tarea->fecha_realizacion ?? '' }}</p>
    <p>anotaciones anteriores {{ $tarea->anotaciones_anteriores ?? '' }}</p>
    <p>anotaciones posteriores {{ $tarea->anotaciones_posteriores ?? '' }}</p>
    <p>
        fichero resumen
        @if (!empty($tarea->fichero_resumen))
            <a href="{{ route('tareas.fichero', $tarea->id) }}">{{ $tarea->fichero_resumen }}</a>
        @endif
    </p>
    <h2>Fotos</h2>
    @forelse ($fotos as $foto)
        <img src="{{ route('tareas.foto', [$tarea->id, $foto->nombre_fichero]) }}" width="200" alt="Foto de la tarea">
    @empty
        <p>No hay fotos.</p>
    @endforelse
@endsection