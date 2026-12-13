@extends('layouts.app')

@section('titulo', 'Registrar película')

@section('contenido')
    <div class="header-modulo">
        <div>
            <h1>🎬 Registrar película</h1>
            <small>Completa los datos y sube un póster o pega el enlace de imagen</small>
        </div>
        <a href="{{ route('peliculas.index') }}" role="button" class="secondary outline">← Volver</a>
    </div>

    @if ($errors->any())
        <article style="border-left: 4px solid #e50914; background: rgba(229,9,20,0.12); color:#fca5a5;">
            <strong>No se pudo guardar por lo siguiente:</strong>
            <ul style="margin-bottom:0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </article>
    @endif

    <form method="POST" action="{{ route('peliculas.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('peliculas._form')
    </form>
@endsection