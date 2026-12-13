@extends('layouts.app')

@section('titulo', 'Programación por Sala')

@section('contenido')
    <div class="header-modulo">
        <div>
            <h1>🕒 Horarios por Sala</h1>
            <small>Control de ocupación diaria y tiempos de limpieza (20 min)</small>
        </div>
        @if (auth()->user()->tieneRol('administrador') && $dia->copy()->endOfDay()->isFuture())
            <a href="{{ route('funciones.create', ['sala' => $sala->id, 'fecha' => $dia->toDateString()]) }}"
               role="button" class="btn-cine" style="width:auto;">
                + Programar en {{ $sala->nombre }}
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('programacion.sala') }}" class="grid">
        <label>Seleccionar Sala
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

    <article style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <a href="{{ route('programacion.sala', ['sala' => $sala->id, 'fecha' => $anterior->toDateString()]) }}" role="button" class="secondary outline">
            ← Día anterior
        </a>
        <div style="text-align:center;">
            <strong style="font-size:1.1rem; color:#ff6b00;">
                {{ ucfirst($dia->copy()->locale('es')->translatedFormat('l d \d\e F \d\e Y')) }}
            </strong><br>
            <small>{{ $sala->nombre }} ({{ $sala->tipo }}) · {{ $funciones->count() }} funciones</small>
        </div>
        <a href="{{ route('programacion.sala', ['sala' => $sala->id, 'fecha' => $siguiente->toDateString()]) }}" role="button" class="secondary outline">
            Día siguiente →
        </a>
    </article>

    <table>
        <thead>
            <tr>
                <th>Horario</th>
                <th>Fin (c/ limpieza)</th>
                <th>Película</th>
                <th>Ocupación</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($funciones as $f)
            @php $cap = $sala->filas * $sala->columnas; @endphp
            <tr>
                <td><span class="hora-pill">{{ $f->fecha_hora_inicio->format('H:i') }}</span></td>
                <td>{{ $f->fecha_hora_fin->format('H:i') }}</td>
                <td>
                    <strong>{{ $f->pelicula->titulo }}</strong>
                    <small>({{ $f->pelicula->clasificacion }} · {{ $f->pelicula->duracion_minutos }} min)</small>
                </td>
                <td>
                    <span class="badge-info">{{ $f->boletos_count }} / {{ $cap }}</span>
                </td>
                <td><a href="{{ route('funciones.show', $f) }}" role="button" class="outline">Ver sala</a></td>
            </tr>
        @empty
            <tr><td colspan="5" style="text-align:center; padding:2rem;"><em>Sala libre todo el día.</em></td></tr>
        @endforelse
        </tbody>
    </table>
@endsection