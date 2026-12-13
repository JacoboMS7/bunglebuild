@extends('layout')

@section('barraLateral')
    <div>
        <span><a href="{{ route('tareas.index') }}">Volver al listado</a></span>
    </div>
@endsection

@section('contenido')
    <h1>Modificar tarea {{ $tarea->id }}</h1>
    @if (!empty($errores))
        <div>
            <p><strong>No se ha podido modificar la tarea. Revisa los siguientes errores:</strong></p>
            <ul>
                @foreach ($errores as $mensaje)
                    <li>{{ $mensaje }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <p><strong>Fecha de creación:</strong> {{ $tarea->fecha_creacion }}</p>
    <form action="{{ route('tareas.modificar.procesar', $tarea->id) }}" method="POST">
        @csrf
        <div>
            <label>NIF/CIF</label>
            <input type="text" id="nif_cif" name="nif_cif" value="{{ $valores['nif_cif'] }}">
            @if (isset($errores['nif_cif'])) <span>{{ $errores['nif_cif'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Persona de contacto</label>
            <input type="text" id="persona_contacto" name="persona_contacto" value="{{ $valores['persona_contacto'] }}">
            @if (isset($errores['persona_contacto'])) <span>{{ $errores['persona_contacto'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Teléfono de contacto</label>
            <input type="text" id="telefono" name="telefono" value="{{ $valores['telefono'] }}">
            @if (isset($errores['telefono'])) <span>{{ $errores['telefono'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Correo electrónico</label>
            <input type="text" id="email" name="email" value="{{ $valores['email'] }}">
            @if (isset($errores['email'])) <span>{{ $errores['email'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Descripción</label>
            <textarea id="descripcion" name="descripcion">{{ $valores['descripcion'] }}</textarea>
            @if (isset($errores['descripcion'])) <span>{{ $errores['descripcion'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Dirección</label>
            <input type="text" id="direccion" name="direccion" value="{{ $valores['direccion'] }}">
            @if (isset($errores['direccion'])) <span>{{ $errores['direccion'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Población</label>
            <input type="text" id="poblacion" name="poblacion" value="{{ $valores['poblacion'] }}">
            @if (isset($errores['poblacion'])) <span>{{ $errores['poblacion'] }}</span> 
            @endif
        </div>
        <br>

        <div>
            <label>Código postal</label>
            <input type="text" id="codigo_postal" name="codigo_postal" value="{{ $valores['codigo_postal'] }}">
            @if (isset($errores['codigo_postal'])) <span>{{ $errores['codigo_postal'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Provincia</label>
            <select id="provincia" name="provincia">
                <option value="">Elige una provincia</option>
                @foreach ($provincias as $prov)
                    <option value="{{ $prov->codigo }}" @selected($valores['provincia'] === $prov->codigo)>
                        {{ $prov->nombre }}
                    </option>
                @endforeach
            </select>
            @if (isset($errores['provincia'])) <span>{{ $errores['provincia'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Estado</label>
            <select id="estado" name="estado">
                <option value="">Elige un estado</option>
                <option value="B" @selected($valores['estado'] === 'B')>Esperando a ser aprobada</option>
                <option value="P" @selected($valores['estado'] === 'P')>Pendiente</option>
                <option value="R" @selected($valores['estado'] === 'R')>Realizada</option>
                <option value="C" @selected($valores['estado'] === 'C')>Cancelada</option>
            </select>
            @if (isset($errores['estado'])) <span>{{ $errores['estado'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Operario encargado</label>
            <select id="operario_id" name="operario_id">
                <option value="">Elige un operario</option>
                @foreach ($operarios as $op)
                    <option value="{{ $op->id }}" @selected((string) $valores['operario_id'] === (string) $op->id)>
                        {{ $op->nombre }}
                    </option>
                @endforeach
            </select>
            @if (isset($errores['operario_id'])) <span>{{ $errores['operario_id'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Fecha de realización (aaaa-mm-dd)</label>
            <input type="text" id="fecha_realizacion" name="fecha_realizacion" placeholder="aaaa-mm-dd"
                value="{{ $valores['fecha_realizacion'] }}">
            @if (isset($errores['fecha_realizacion'])) <span>{{ $errores['fecha_realizacion'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Anotaciones anteriores</label>
            <textarea id="anotaciones_anteriores" name="anotaciones_anteriores">{{ $valores['anotaciones_anteriores'] }}</textarea>
            @if (isset($errores['anotaciones_anteriores'])) <span>{{ $errores['anotaciones_anteriores'] }}</span> 
            @endif
        </div>
        <br>
        <div>
            <label>Anotaciones posteriores</label>
            <textarea id="anotaciones_posteriores" name="anotaciones_posteriores">{{ $valores['anotaciones_posteriores'] }}</textarea>
            @if (isset($errores['anotaciones_posteriores'])) <span>{{ $errores['anotaciones_posteriores'] }}</span> 
            @endif
        </div>
        <br>
        <p>Fichero resumen {{ $tarea->fichero_resumen ?? '—' }}</p>
        <button type="submit">Guardar cambios</button>
    </form>
    <p><a href="{{ route('tareas.index') }}">Cancelar</a></p>
@endsection