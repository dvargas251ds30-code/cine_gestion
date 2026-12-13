@extends('layouts.app')

@section('titulo', 'Cartelera y Funciones')

@section('contenido')
    <hgroup>
        <h1>🍿 Cartelera {{ config('app.name') }}</h1>
        <p>Filtra por fecha, película o tipo de sala y selecciona tu horario preferido</p>
    </hgroup>

    <form method="GET" action="{{ route('funciones.index') }}" class="grid">
        <label>Fecha
            <input type="date" name="fecha" value="{{ request('fecha') }}">
        </label>
        <label>Película
            <select name="pelicula">
                <option value="">Todas las películas</option>
                @foreach ($peliculas as $p)
                    <option value="{{ $p->id }}" @selected(request('pelicula') == $p->id)>
                        {{ $p->titulo }} ({{ $p->clasificacion }})
                    </option>
                @endforeach
            </select>
        </label>
        <label>Sala
            <select name="sala">
                <option value="">Todas las salas</option>
                @foreach ($salas as $s)
                    <option value="{{ $s->id }}" @selected(request('sala') == $s->id)>
                        {{ $s->nombre }} · {{ $s->tipo }}
                    </option>
                @endforeach
            </select>
        </label>
        <button type="submit">Buscar</button>
    </form>

    <div class="acciones">
        <a href="{{ route('funciones.index', ['fecha' => today()->toDateString()]) }}">Funciones de hoy</a>
        <a href="{{ route('funciones.index') }}">Ver todas</a>
        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('funciones.create') }}" role="button" class="btn-cine" style="width:auto;">
                + Programar función
            </a>
        @endif
    </div>

    <div class="grid-cartelera">
        @forelse ($funciones as $f)
            @php
                $capacidad = $f->sala->filas * $f->sala->columnas;
                $disponibles = $capacidad - $f->boletos_count;
            @endphp
            <div class="card-pelicula">
                <div>
                    <div style="position: relative; margin-bottom: 0.9rem;">
    <img src="{{ $p->urlImagen() }}" alt="{{ $p->titulo }}"
         style="width: 100%; height: 260px; object-fit: cover; border-radius: 8px; display: block;">
    <span class="tag-clasif" style="position: absolute; top: 10px; right: 10px;">
        {{ $p->clasificacion }}
    </span>
</div>

                    <h3 style="margin-bottom:0.25rem;">{{ $f->pelicula->titulo }}</h3>
                    <small style="color:#94a3b8;">{{ $f->pelicula->genero }} · {{ $f->pelicula->duracion_minutos }} min</small>

                    <div style="margin: 0.9rem 0;">
                        <span class="hora-pill">📅 {{ $f->fecha_hora_inicio->format('d/m') }} · ⏰ {{ $f->fecha_hora_inicio->format('H:i') }}</span>
                    </div>

                    <p style="font-size:0.9rem; margin-bottom:0.8rem;">
                        Precio: <strong style="color:#ff6b00;">S/ {{ number_format($f->precio_base, 2) }}</strong><br>
                        <small>Butacas libres: <strong>{{ $disponibles }}</strong> de {{ $capacidad }}</small>
                    </p>
                </div>

                <a href="{{ route('funciones.show', $f) }}" role="button" class="btn-cine" style="text-align:center;">
                    {{ auth()->user()->tieneRol('administrador') ? 'Gestionar / Ver Sala' : 'Seleccionar Butacas' }}
                </a>
            </div>
        @empty
            <p>No hay funciones programadas con esos filtros.</p>
        @endforelse
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $funciones->links() }}
    </div>
@endsection