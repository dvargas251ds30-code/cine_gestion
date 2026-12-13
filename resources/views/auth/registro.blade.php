@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
    <article class="caja-auth caja-registro">
        <h1>🍿 Crea tu cuenta</h1>
        <p class="subtitulo-auth">Únete a <strong>{{ config('app.name') }}</strong> y reserva tus butacas favoritas al instante</p>

        <form method="POST" action="{{ route('registro.store') }}" novalidate>
            @csrf

            <div class="grid">
                <label>Nombre completo
                    <input name="name" value="{{ old('name') }}" placeholder="Ej: Juan Pérez"
                           @error('name') aria-invalid="true" @enderror>
                    @error('name') <small>{{ $message }}</small> @enderror
                </label>

                <label>DNI (8 dígitos)
                    <input name="dni" maxlength="8" value="{{ old('dni') }}" placeholder="12345678"
                           @error('dni') aria-invalid="true" @enderror>
                    @error('dni') <small>{{ $message }}</small> @enderror
                </label>
            </div>

            <div class="grid">
                <label>Correo electrónico
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="correo@ejemplo.com"
                           @error('email') aria-invalid="true" @enderror>
                    @error('email') <small>{{ $message }}</small> @enderror
                </label>

                <label>Fecha de nacimiento
                    <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}"
                           @error('fecha_nacimiento') aria-invalid="true" @enderror>
                    @error('fecha_nacimiento') <small>{{ $message }}</small> @enderror
                </label>
            </div>

            <div class="grid">
                <label>Contraseña (mín. 8 caracteres)
                    <input type="password" name="password" placeholder="••••••••"
                           @error('password') aria-invalid="true" @enderror>
                    @error('password') <small>{{ $message }}</small> @enderror
                </label>

                <label>Confirmar contraseña
                    <input type="password" name="password_confirmation" placeholder="••••••••">
                </label>
            </div>

            <button type="submit" class="btn-cine">Crear mi cuenta</button>
        </form>

        <div class="pie-auth">
            ¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión aquí</a>
        </div>
    </article>
@endsection