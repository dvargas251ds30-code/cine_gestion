<div class="grid">
    <label>Nombre completo
        <input name="name" value="{{ old('name', $usuario->name) }}" @error('name') aria-invalid="true" @enderror>
        @error('name') <small>{{ $message }}</small> @enderror
    </label>
    <label>DNI (8 dígitos)
        <input name="dni" maxlength="8" value="{{ old('dni', $usuario->dni) }}" @error('dni') aria-invalid="true" @enderror>
        @error('dni') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Correo electrónico
        <input type="email" name="email" value="{{ old('email', $usuario->email) }}" @error('email') aria-invalid="true" @enderror>
        @error('email') <small>{{ $message }}</small> @enderror
    </label>
    <label>Fecha de nacimiento
        <input type="date" name="fecha_nacimiento"
               value="{{ old('fecha_nacimiento', $usuario->fecha_nacimiento?->format('Y-m-d')) }}"
               @error('fecha_nacimiento') aria-invalid="true" @enderror>
        @error('fecha_nacimiento') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>Rol
    <select name="rol" @error('rol') aria-invalid="true" @enderror>
        <option value="">Selecciona…</option>
        @foreach (\App\Models\User::ROLES as $clave => $etiqueta)
            <option value="{{ $clave }}" @selected(old('rol', $usuario->rol) === $clave)>
                {{ $etiqueta }}
            </option>
        @endforeach
    </select>
    @error('rol') <small>{{ $message }}</small> @enderror
</label>

<div class="grid">
    <label>Contraseña
        <input type="password" name="password" @error('password') aria-invalid="true" @enderror>
        @error('password') <small>{{ $message }}</small> @enderror
    </label>
    <label>Confirmar contraseña
        <input type="password" name="password_confirmation">
    </label>
</div>