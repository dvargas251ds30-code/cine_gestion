@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <article class="caja-auth">
        <h1>🎟️ Bienvenido</h1>
        <p class="subtitulo-auth">Ingresa a <strong>{{ config('app.name') }}</strong> para gestionar o comprar tus entradas</p>

        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            <label>Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="ejemplo@cine.test" autofocus
                       @error('email') aria-invalid="true" @enderror>
                @error('email') <small>{{ $message }}</small> @enderror
            </label>

            <label>Contraseña
                <input type="password" name="password" placeholder="••••••••"
                       @error('password') aria-invalid="true" @enderror>
                @error('password') <small>{{ $message }}</small> @enderror
            </label>

            <label>
                <input type="checkbox" name="recordar" value="1">
                Mantener la sesión iniciada
            </label>

            <button type="submit" class="btn-cine">Ingresar al Cine</button>
        </form>

        <div class="pie-auth">
            ¿Aún no tienes cuenta? <a href="{{ route('registro') }}">Crear cuenta aquí</a>
        </div>
    </article>
@endsection