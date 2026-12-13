@extends('layouts.app')

@section('titulo', 'Registrar sala')

@section('contenido')
    <h1>Registrar sala</h1>
    <form method="POST" action="{{ route('salas.store') }}" novalidate>
        @csrf
        @include('salas._form')
        <div class="acciones">
            <button type="submit">Guardar y generar butacas</button>
            <a href="{{ route('salas.index') }}">Cancelar</a>
        </div>
    </form>
@endsection