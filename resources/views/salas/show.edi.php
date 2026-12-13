@extends('layouts.app')

@section('titulo', $sala->nombre)

@section('contenido')
    <hgroup>
        <h1>{{ $sala->nombre }} · {{ $sala->tipo }}</h1>
        <p><x-estado :activo="$sala->activa" /> · Capacidad: {{ $sala->butacas->count() }} asientos</p>
    </hgroup>

    <article>
        <header style="text-align:center;"><strong>PANTALLA</strong></header>
        @foreach ($mapaButacas as $fila => $butacas)
            <div style="display:flex; gap:0.4rem; justify-content:center; margin-bottom:0.4rem;">
                <strong>{{ $fila }}</strong>
                @foreach ($butacas as $butaca)
                    <kbd>{{ $butaca->codigo }}</kbd>
                @endforeach
            </div>
        @endforeach
    </article>

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador'))
            <a href="{{ route('salas.edit', $sala) }}" role="button">Editar</a>
            <form method="POST" action="{{ route('salas.estado', $sala) }}"
                  onsubmit="return confirm('¿Cambiar el estado de esta sala?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="secondary">
                    {{ $sala->activa ? 'Desactivar' : 'Activar' }}
                </button>
            </form>
        @endif
        <a href="{{ route('salas.index') }}">Volver al listado</a>
    </div>
@endsection