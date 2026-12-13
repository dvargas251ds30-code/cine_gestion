@extends('layouts.app')

@section('titulo', 'Detalle de Función')

@section('contenido')
    <hgroup>
        <h1>{{ $funcion->pelicula->titulo }} ({{ $funcion->pelicula->clasificacion }})</h1>
        <p>
            {{ $funcion->fecha_hora_inicio->format('d/m/Y H:i') }} – {{ $funcion->fecha_hora_fin->format('H:i') }}
            · {{ $funcion->sala->nombre }} ({{ $funcion->sala->tipo }})
            · Precio: <strong>S/ {{ number_format($funcion->precio_base, 2) }}</strong>
        </p>
    </hgroup>

    <article>
        <header style="text-align:center;">
            <strong>PANTALLA</strong><br>
            <small>Disponibles: {{ $funcion->sala->butacas->count() - count($ocupadas) }} · Ocupadas: {{ count($ocupadas) }}</small>
        </header>

        @foreach ($mapaButacas as $fila => $butacas)
            <div style="display:flex; gap:0.4rem; justify-content:center; margin-bottom:0.4rem;">
                <strong>{{ $fila }}</strong>
                @foreach ($butacas as $butaca)
                    @if (in_array($butaca->id, $ocupadas))
                        <mark class="estado-inactivo">{{ $butaca->codigo }}</mark>
                    @else
                        <kbd>{{ $butaca->codigo }}</kbd>
                    @endif
                @endforeach
            </div>
        @endforeach
    </article>

    <div class="acciones">
        @can('update', $funcion)
            <a href="{{ route('funciones.edit', $funcion) }}" role="button">Editar</a>
            <form method="POST" action="{{ route('funciones.destroy', $funcion) }}"
                  onsubmit="return confirm('¿Eliminar esta función de la cartelera?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="secondary">Eliminar</button>
            </form>
        @endcan
        <a href="{{ route('funciones.index') }}">Volver a cartelera</a>
    </div>
@endsection