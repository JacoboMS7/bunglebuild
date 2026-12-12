@extends('layout')

@section('barraLateral')
    <div>
        <span><a href="{{ route('tareas.index') }}">Volver al listado</a></span>
    </div>
@endsection

@section('contenido')
    <h1></h1>
    <p>id de la tarea {{$tarea->id }}</p>
    <p>persona de contacto {{$tarea->persona_contacto }}</p>
    <p>telefono {{$tarea->telefono}}</p>
    <p>email {{$tarea->email}}</p>
    <p>descripcion {{$tarea->descripcion}}</p>
    <p>direccion {{$tarea->direccion }}</p>
    <p>poblacion {{$tarea->poblacion}}</p>
    <p>codigo postal {{$tarea->codigo_postal}}</p>
    <p>provincia {{$tarea->provincia}}</p>
    <p>estado {{$tarea->estado}}</p>
    <p>fecha creacion {{$tarea->fecha_creacion}}</p>
    <p>id del operario {{$tarea->operario_id}}</p>
    <p>fecha de realizacion {{$tarea->fecha_realizacion}}</p>
    <p>anotaciones anteriores {{$tarea->anotaciones_anteriores}}</p>
    <p>anotaciones posteriores {{$tarea->anotaciones_posteriores}}</p>
@endsection