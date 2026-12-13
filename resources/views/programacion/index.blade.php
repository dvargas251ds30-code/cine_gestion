@extends('layouts.app')

@section('titulo', 'Programación por Sala')

@section('contenido')
    <h1>Programación del día por Sala</h1>

    <form method="GET" action="{{ route('programacion.sala') }}" class="grid">
        <label>Sala
            <select name="sala" onchange="this.form.submit()">
                @foreach ($salas as $s)
                    <option value="{{ $s->id }}" @selected($s->id === $sala->id)>
                        {{ $s->nombre }} ({{ $s->tipo }})
                    </option>
                @endforeach
            </select>
        </label>
        <label>Fecha
            <input type="date" name="fecha" value="{{ $dia->toDateString() }}" onchange="this.form.submit()">
        </label>
    </form>

    <div class="acciones">
        <a href="{{ route('programacion.sala', ['sala' => $sala->id, 'fecha' => $anterior->toDateString()]) }}">← Día anterior</a>
        <strong>{{ $dia->copy()->locale('es')->translatedFormat('l d \d\e F \d\e Y') }}</strong>
        <a href="{{ route('programacion.sala', ['sala' => $sala->id, 'fecha' => $siguiente->toDateString()]) }}">Día siguiente →</a>

        @if (auth()->user()->tieneRol('administrador') && $dia->copy()->endOfDay()->isFuture())
            <a href="{{ route('funciones.create', ['sala' => $sala->id, 'fecha' => $dia->toDateString()]) }}" role="button">
                + Programar en {{ $sala->nombre }}
            </a>
        @endif
    </div>

    <h2>{{ $sala->nombre }} · {{ $sala->tipo }} <small>({{ $funciones->count() }} funciones programadas)</small></h2>

    <table>
        <thead>
            <tr>
                <th>Inicio</th><th>Fin (con limpieza)</th><th>Película</th><th>Duración</th><th>Boletos</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($funciones as $f)
            <tr>
                <td><strong>{{ $f->fecha_hora_inicio->format('H:i') }}</strong></td>
                <td>{{ $f->fecha_hora_fin->format('H:i') }}</td>
                <td>{{ $f->pelicula->titulo }} ({{ $f->pelicula->clasificacion }})</td>
                <td>{{ $f->pelicula->duracion_minutos }} min + 20 min</td>
                <td>{{ $f->boletos_count }} / {{ $sala->filas * $sala->columnas }}</td>
                <td><a href="{{ route('funciones.show', $f) }}">Ver sala</a></td>
            </tr>
        @empty
            <tr><td colspan="6"><em>Sala libre todo el día.</em></td></tr>
        @endforelse
        </tbody>
    </table>
@endsection