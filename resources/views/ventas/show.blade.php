@extends('layouts.app')

@section('titulo', 'Comprobante de Entrada')

@section('contenido')
    <div class="header-modulo">
        <div>
            <h1>🎟️ Entradas Confirmadas</h1>
            <small>Comprobante #{{ str_pad($venta->id, 6, '0', STR_PAD_LEFT) }} · Emitido por {{ $venta->usuario->name }} ({{ ucfirst($venta->usuario->rol) }})</small>
        </div>
        <a href="{{ route('ventas.index') }}" role="button" class="secondary outline">Ver todas mis entradas</a>
    </div>

    <article style="border-top: 4px solid #e50914;">
        <h2>{{ $venta->funcion->pelicula->titulo }} ({{ $venta->funcion->pelicula->clasificacion }})</h2>
        <p>
            <strong>Sala:</strong> {{ $venta->funcion->sala->nombre }} ({{ $venta->funcion->sala->tipo }})<br>
            <strong>Fecha y Hora:</strong> {{ $venta->funcion->fecha_hora_inicio->format('d/m/Y H:i') }}<br>
            <strong>Total Pagado:</strong> <span style="color:#ff6b00; font-weight:800;">S/ {{ number_format($venta->total, 2) }}</span>
        </p>

        <div class="grid-cartelera">
            @foreach ($venta->boletos as $boleto)
                <div style="background:#111722; border:1px dashed #ff6b00; border-radius:10px; padding:1rem; text-align:center;">
                    <small style="color:#94a3b8;">BUTACA ASIGNADA</small>
                    <h2 style="margin:0.2rem 0; color:#fff;">{{ $boleto->butaca->codigo }}</h2>
                    <code style="color:#4ade80;">{{ $boleto->codigo_unico }}</code>
                </div>
            @endforeach
        </div>
    </article>
@endsection