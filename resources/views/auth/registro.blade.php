@extends('layouts.app')

@section('titulo', 'Registro de Cliente')

@section('contenido')
    <article>
        <h1>Crear cuenta de Cliente</h1>
        <form method="POST" action="{{ route('registro.store') }}" novalidate>
            @csrf
            <div class="grid">
                <label>Nombre completo
                    <input name="name" value="{{ old('name') }}" @error('name') aria-invalid="true" @enderror>
                    @error('name') <small>{{ $message }}</small> @enderror
                </label>
                <label>DNI (8 dígitos)
                    <input name="dni" maxlength="8" value="{{ old('dni') }}" @error('dni') aria-invalid="true" @enderror>
                    @error('dni') <small>{{ $message }}</small> @enderror
                </label>
            </div>

            <div class="grid">
                <label>Correo electrónico
                    <input type="email" name="email" value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror>
                    @error('email') <small>{{ $message }}</small> @enderror
                </label>
                <label>Fecha de nacimiento
                    <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" @error('fecha_nacimiento') aria-invalid="true" @enderror>
                    @error('fecha_nacimiento') <small>{{ $message }}</small> @enderror
                </label>
            </div>

            <div class="grid">
                <label>Contraseña
                    <input type="password" name="password" @error('password') aria-invalid="true" @enderror>
                    @error('password') <small>{{ $message }}</small> @enderror
                </label>
                <label>Confirmar contraseña
                    <input type="password" name="password_confirmation">
                </label>
            </div>

            <button type="submit">Registrarme</button>
        </form>
    </article>
@endsection