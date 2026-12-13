@extends('layouts.app')

@section('titulo', 'Mis Entradas')

@section('contenido')
    <div class="header-modulo">
        <div>
            <h1>🎟️ {{ auth()->user()->tieneRol('cliente') ? 'Mis Entradas Compradas' : 'Historial de Ventas' }}</h1>
            <small>Consulta tus tickets emitidos y códigos de ingreso</small>
        </div>
        <a href="{{ route('funciones.index') }}" role="button" class="btn-cine" style="width:auto;">+ Comprar Entradas</a>
    </div>

    <table>
        <thead>
            <tr>
                <th># Ticket</th>
                <th>Película</th>
                <th>Fecha y Sala</th>
                <th>Butacas</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($ventas as $v)
            <tr>
                <td><strong>#{{ str_pad($v->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                <td>{{ $v->funcion->pelicula->titulo }}</td>
                <td>
                    {{ $v->funcion->fecha_hora_inicio->format('d/m H:i') }}<br>
                    <small>{{ $v->funcion->sala->nombre }}</small>
                </td>
                <td>{{ $v->boletos->pluck('butaca.codigo')->join(', ') }}</td>
                <td><strong>S/ {{ number_format($v->total, 2) }}</strong></td>
                <td><a href="{{ route('ventas.show', $v) }}" role="button" class="outline">Ver Ticket</a></td>
            </tr>
        @empty
            <tr><td colspan="6" style="text-align:center; padding:2rem;">Aún no tienes entradas registradas.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top: 1.5rem;">
        {{ $ventas->links() }}
    </div>
@endsection