@extends('layouts.app')

@section('titulo', 'Editar sala')

@section('contenido')
    <h1>Editar sala</h1>
    <form method="POST" action="{{ route('salas.update', $sala) }}" novalidate>
        @csrf
        @method('PUT')
        @include('salas._form')
        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('salas.show', $sala) }}">Cancelar</a>
        </div>
    </form>
@endsection