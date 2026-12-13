@extends('layouts.app')

@section('titulo', 'Cartelera y Funciones')

@section('contenido')
    <h1>Cartelera y Funciones</h1>

    <form method="GET" action="{{ route('funciones.index') }}" class="grid">
        <label>Fecha
            <input type="date" name="fecha" value="{{ request('fecha') }}">
        </label>
        <label>Película
            <select name="pelicula">
                <option value="">Todas</option>
                @foreach ($peliculas as $p)
                    <option value="{{ $p->id }}" @selected(request('pelicula') == $p->id)>
                        {{ $p->titulo }} ({{ $p->clasificacion }})
                    </option>
                @endforeach
            </select>
        </label>
        <label>Sala
            <select name="sala">
                <option value="">Todas</option>
                @foreach ($salas as $s)
                    <option value="{{ $s->id }}" @selected(request('sala') == $s->id)>
                        {{ $s->nombre }} ({{ $s->tipo }})
                    </option>
                @endforeach
            </select>
        </label>
        <button type="submit">Filtrar</button>
    </form>

    <div class="acciones">
        <a href="{{ route('funciones.index', ['fecha' => today()->toDateString()]) }}">Funciones de hoy</a>
        <a href="{{ route('funciones.index') }}">Ver todas</a>
        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('funciones.create') }}" role="button">+ Programar función</a>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha y Horario</th><th>Película</th><th>Sala</th><th>Precio</th><th>Vendidos</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($funciones as $f)
            <tr>
                <td>
                    <strong>{{ $f->fecha_hora_inicio->format('d/m/Y') }}</strong><br>
                    {{ $f->fecha_hora_inicio->format('H:i') }} – {{ $f->fecha_hora_fin->format('H:i') }}
                </td>
                <td>
                    {{ $f->pelicula->titulo }}
                    <small>({{ $f->pelicula->clasificacion }} · {{ $f->pelicula->duracion_minutos }} min)</small>
                </td>
                <td>{{ $f->sala->nombre }} ({{ $f->sala->tipo }})</td>
                <td>S/ {{ number_format($f->precio_base, 2) }}</td>
                <td>{{ $f->boletos_count }} / {{ $f->sala->filas * $f->sala->columnas }}</td>
                <td><a href="{{ route('funciones.show', $f) }}">Ver sala</a></td>
            </tr>
        @empty
            <tr><td colspan="6">No hay funciones programadas con esos filtros.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $funciones->links() }}
@endsection