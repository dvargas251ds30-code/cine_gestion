@extends('layouts.app')

@section('titulo', 'Películas')

@section('contenido')
    <hgroup>
        <h1>Catálogo de Películas</h1>
        <p>{{ $peliculas->total() }} películas encontradas</p>
    </hgroup>

    <form method="GET" action="{{ route('peliculas.index') }}" role="search">
        <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar por título o género">
        <button type="submit">Buscar</button>
    </form>

    @if (auth()->user()->tieneRol('administrador'))
        <p><a href="{{ route('peliculas.create') }}" role="button">+ Registrar película</a></p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Título</th><th>Año</th><th>Género</th><th>Duración</th><th>Clasif.</th><th>Estado</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peliculas as $pelicula)
                <tr>
                    <td>{{ $pelicula->titulo }}</td>
                    <td>{{ $pelicula->anio_estreno }}</td>
                    <td>{{ $pelicula->genero }}</td>
                    <td>{{ $pelicula->duracion_minutos }} min</td>
                    <td>{{ $pelicula->clasificacion }}</td>
                    <td>{{ \App\Models\Pelicula::ESTADOS[$pelicula->estado] }}</td>
                    <td><a href="{{ route('peliculas.show', $pelicula) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="7">No se encontraron películas.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $peliculas->links('pagination::simple-default') }}
@endsection