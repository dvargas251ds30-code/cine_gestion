@extends('layouts.app')

@section('titulo', $pelicula->titulo)

@section('contenido')
    <hgroup>
        <h1>{{ $pelicula->titulo }} ({{ $pelicula->anio_estreno }})</h1>
        <p>{{ $pelicula->genero }} · {{ $pelicula->duracion_minutos }} min · Clasificación: {{ $pelicula->clasificacion }}</p>
    </hgroup>

    <article>
        <p><strong>Estado:</strong> {{ \App\Models\Pelicula::ESTADOS[$pelicula->estado] }}</p>
        <p><strong>Sinopsis:</strong> {{ $pelicula->sinopsis }}</p>
    </article>

    <h2>Próximas funciones</h2>
    @forelse ($funciones as $funcion)
        <p>{{ $funcion->fecha_hora_inicio->format('d/m/Y H:i') }} · {{ $funcion->sala->nombre }} ({{ $funcion->sala->tipo }}) · S/ {{ number_format($funcion->precio_base, 2) }}</p>
    @empty
        <p>No hay funciones próximas programadas para esta película.</p>
    @endforelse

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('peliculas.edit', $pelicula) }}" role="button">Editar</a>
            <form method="POST" action="{{ route('peliculas.destroy', $pelicula) }}"
                  onsubmit="return confirm('¿Eliminar esta película?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="secondary">Eliminar</button>
            </form>
        @endif
        <a href="{{ route('peliculas.index') }}">Volver al listado</a>
    </div>
@endsection