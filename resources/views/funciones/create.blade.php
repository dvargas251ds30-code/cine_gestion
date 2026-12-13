<!-- resources/views/funciones/create.blade.php -->
@extends('layouts.app')

@section('titulo', 'Programar función')

@section('contenido')
    <h1>Programar función</h1>
    <p>El sistema añadirá automáticamente {{ \App\Models\Funcion::MINUTOS_LIMPIEZA }} minutos de limpieza al finalizar la película (RN03).</p>

    <form method="POST" action="{{ route('funciones.store') }}" novalidate>
        @csrf
        @include('funciones._form')
        <div class="acciones">
            <button type="submit">Programar</button>
            <a href="{{ route('funciones.index') }}">Cancelar</a>
        </div>
    </form>
@endsection