@extends('layouts.app')

@section('titulo', 'Salas de Cine')

@section('contenido')
    <div class="header-modulo">
        <div>
            <h1>🏟️ Salas de Cine</h1>
            <small>Configuración de aforo, filas, columnas y disponibilidad operativa</small>
        </div>
        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('salas.create') }}" role="button" class="btn-cine" style="width:auto;">
                + Nueva Sala
            </a>
        @endif
    </div>

    <div class="grid-cartelera">
        @forelse ($salas as $sala)
            <div class="card-sala">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem;">
                    <span class="hora-pill">{{ $sala->tipo }}</span>
                    <span class="{{ $sala->activa ? 'badge-activo' : 'badge-inactivo' }}">
                        {{ $sala->activa ? 'Activa' : 'Inactiva' }}
                    </span>
                </div>

                <h3 style="margin-bottom:0.25rem;">{{ $sala->nombre }}</h3>
                <p style="color:#94a3b8; font-size:0.9rem; margin-bottom:1rem;">
                    Distribución: <strong>{{ $sala->filas }} filas × {{ $sala->columnas }} columnas</strong><br>
                    Capacidad total: <strong style="color:#ff6b00;">{{ $sala->filas * $sala->columnas }} butacas</strong>
                </p>

                <div class="acciones">
                    <a href="{{ route('salas.show', $sala) }}" role="button" class="outline" style="flex:1; text-align:center;">
                        Ver Mapa
                    </a>
                    @if (auth()->user()->tieneRol('administrador'))
                        <a href="{{ route('salas.edit', $sala) }}" role="button" class="secondary">
                            Editar
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p>No hay salas registradas.</p>
        @endforelse
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $salas->links() }}
    </div>
@endsection