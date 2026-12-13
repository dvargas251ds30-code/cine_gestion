@extends('layouts.app')

@section('titulo', 'Registrar película')

@section('contenido')
    <h1>Registrar película</h1>
    <form method="POST" action="{{ route('peliculas.store') }}" novalidate>
        @csrf
        @include('peliculas._form')
        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('peliculas.index') }}">Cancelar</a>
        </div>
    </form>
@endsection