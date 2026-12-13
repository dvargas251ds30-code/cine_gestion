@extends('layouts.app')

@section('titulo', 'Catálogo de Películas')

@section('contenido')
    <div class="header-modulo">
        <div>
            <h1>🎬 Catálogo de Películas</h1>
            <small>Administra los estrenos, películas en cartelera e historial</small>
        </div>
        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('peliculas.create') }}" role="button" class="btn-cine" style="width:auto;">
                + Nueva Película
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('peliculas.index') }}" class="grid">
        <input type="search" name="buscar" placeholder="Buscar por título o género..." value="{{ request('buscar') }}">
        <select name="estado">
            <option value="">Todos los estados</option>
            <option value="cartelera" @selected(request('estado') === 'cartelera')>En Cartelera</option>
            <option value="proximo_estreno" @selected(request('estado') === 'proximo_estreno')>Próximo Estreno</option>
            <option value="inactiva" @selected(request('estado') === 'inactiva')>Inactiva</option>
        </select>
        <button type="submit">Filtrar</button>
    </form>

    <div class="grid-cartelera">
        @forelse ($peliculas as $pelicula)
            <div class="card-pelicula">
                <div>
                    <div class="poster-simulado">
                        <span>{{ strtoupper($pelicula->genero) }}</span>
                        <span class="tag-clasif">{{ $pelicula->clasificacion }}</span>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.4rem;">
                        <span class="est-{{ $pelicula->estado }}">
                            {{ ucfirst(str_replace('_', ' ', $pelicula->estado)) }}
                        </span>
                        <small style="color:#94a3b8;">⏱ {{ $pelicula->duracion_minutos }} min · {{ $pelicula->anio_estreno }}</small>
                    </div>

                    <h3 style="margin-bottom:0.35rem;">{{ $pelicula->titulo }}</h3>
                    <p style="font-size:0.88rem; color:#cbd5e1;">
                        {{ \Illuminate\Support\Str::limit($pelicula->sinopsis, 90) }}
                    </p>
                </div>

                <div class="acciones" style="margin-top:0.8rem;">
                    <a href="{{ route('peliculas.show', $pelicula) }}" role="button" class="outline" style="flex:1; text-align:center;">
                        Detalles
                    </a>
                    @if (auth()->user()->tieneRol('administrador'))
                        <a href="{{ route('peliculas.edit', $pelicula) }}" role="button" class="secondary">
                            Editar
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p>No se encontraron películas registradas.</p>
        @endforelse
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $peliculas->links() }}
    </div>
@endsection