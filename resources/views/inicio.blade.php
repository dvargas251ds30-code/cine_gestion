@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    @php
        $usuario           = $usuario ?? auth()->user();
        $enCartelera       = $enCartelera ?? \App\Models\Pelicula::where('estado', 'cartelera')->orderBy('titulo')->take(4)->get();
        $totalPeliculas    = $totalPeliculas ?? \App\Models\Pelicula::where('estado', 'cartelera')->count();
        $totalSalas        = $totalSalas ?? \App\Models\Sala::activas()->count();
        $proximasFunciones = $proximasFunciones ?? \App\Models\Funcion::visiblesPara($usuario)->orderBy('fecha_hora_inicio')->take(6)->get();
    @endphp

    <section class="hero-cine">
        <span class="badge-rol">{{ ucfirst($usuario->rol) }}</span>
        <h1>Bienvenido a {{ config('app.name') }}, {{ $usuario->name }}</h1>
        <p>Vive la mejor experiencia en pantalla grande. Consulta la cartelera vigente, salas disponibles y horarios al instante.</p>

        <div class="acciones">
            <a href="{{ route('funciones.index') }}" role="button" class="btn-cine" style="width:auto;">
                🎟️ Ver Cartelera Completa
            </a>
            <a href="{{ route('programacion.sala') }}" role="button" class="secondary">
                🕒 Horarios por Sala
            </a>
            @if ($usuario->tieneRol('administrador'))
                <a href="{{ route('funciones.create') }}" role="button" class="contrast">
                    + Programar Función
                </a>
            @endif
        </div>
    </section>

    <div class="grid" style="margin-bottom: 2rem;">
        <article style="text-align:center;">
            <small>PELÍCULAS EN CARTELERA</small>
            <h2 style="margin:0; color:#ff6b00;">{{ $totalPeliculas }}</h2>
        </article>
        <article style="text-align:center;">
            <small>SALAS ACTIVAS</small>
            <h2 style="margin:0; color:#ff6b00;">{{ $totalSalas }}</h2>
        </article>
        <article style="text-align:center;">
            <small>PRÓXIMAS FUNCIONES</small>
            <h2 style="margin:0; color:#ff6b00;">{{ $proximasFunciones->count() }}</h2>
        </article>
    </div>

    <h2>🎬 En Cartelera Ahora</h2>
    <div class="grid-cartelera">
        @forelse ($enCartelera as $p)
            <div class="card-pelicula">
                <div>
                    <div style="position: relative; margin-bottom: 0.9rem;">
    <img src="{{ $p->urlImagen() }}" alt="{{ $p->titulo }}"
         style="width: 100%; height: 260px; object-fit: cover; border-radius: 8px; display: block;">
    <span class="tag-clasif" style="position: absolute; top: 10px; right: 10px;">
        {{ $p->clasificacion }}
    </span>
</div>
                    <h3 style="margin-bottom:0.3rem;">{{ $p->titulo }}</h3>
                    <small style="color:#94a3b8;">⏱ {{ $p->duracion_minutos }} min · Estreno {{ $p->anio_estreno }}</small>
                    <p style="font-size:0.88rem; margin-top:0.6rem; color:#cbd5e1;">
                        {{ \Illuminate\Support\Str::limit($p->sinopsis, 95) }}
                    </p>
                </div>
                <a href="{{ route('funciones.index', ['pelicula' => $p->id]) }}" role="button" class="outline" style="width:100%;">
                    Ver horarios
                </a>
            </div>
        @empty
            <p>No hay películas activas en cartelera.</p>
        @endforelse
    </div>
@endsection