@extends('layouts.app')

@section('titulo', 'Salas')

@section('contenido')
    <hgroup>
        <h1>Salas de Cine</h1>
        <p>{{ $salas->total() }} salas registradas</p>
    </hgroup>

    <form method="GET" action="{{ route('salas.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Nombre de sala">
            <select name="tipo">
                <option value="">Todos los formatos</option>
                @foreach (\App\Models\Sala::TIPOS as $t)
                    <option value="{{ $t }}" @selected($tipo === $t)>{{ $t }}</option>
                @endforeach
            </select>
            <select name="estado">
                <option value="activas" @selected($estado === 'activas')>Activas</option>
                <option value="inactivas" @selected($estado === 'inactivas')>Inactivas</option>
                <option value="todas" @selected($estado === 'todas')>Todas</option>
            </select>
            <button type="submit">Filtrar</button>
        </div>
    </form>

    @if (auth()->user()->tieneRol('administrador'))
        <p><a href="{{ route('salas.create') }}" role="button">+ Registrar sala</a></p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nombre</th><th>Formato</th><th>Distribución</th><th>Capacidad</th><th>Estado</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($salas as $sala)
                <tr>
                    <td>{{ $sala->nombre }}</td>
                    <td>{{ $sala->tipo }}</td>
                    <td>{{ $sala->filas }} filas × {{ $sala->columnas }} col.</td>
                    <td>{{ $sala->butacas_count }} butacas</td>
                    <td><x-estado :activo="$sala->activa" /></td>
                    <td><a href="{{ route('salas.show', $sala) }}">Ver mapa</a></td>
                </tr>
            @empty
                <tr><td colspan="6">No se encontraron salas.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $salas->links('pagination::simple-default') }}
@endsection