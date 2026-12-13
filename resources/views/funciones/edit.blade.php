<!-- resources/views/funciones/edit.blade.php -->
@extends('layouts.app')

@section('titulo', 'Editar función')

@section('contenido')
    <h1>Editar función</h1>
    <form method="POST" action="{{ route('funciones.update', $funcion) }}" novalidate>
        @csrf
        @method('PUT')
        @include('funciones._form')
        <div class="acciones">
            <button type="submit">Actualizar</button>
            <a href="{{ route('funciones.show', $funcion) }}">Cancelar</a>
        </div>
    </form>
@endsection