@extends('layouts.app')

@section('titulo', 'Editar película')

@section('contenido')
    <h1>Editar película</h1>
    <form method="POST" action="{{ route('peliculas.update', $pelicula) }}" novalidate>
        @csrf
        @method('PUT')
        @include('peliculas._form')
        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('peliculas.show', $pelicula) }}">Cancelar</a>
        </div>
    </form>
@endsection