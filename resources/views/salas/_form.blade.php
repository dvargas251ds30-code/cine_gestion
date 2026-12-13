<div class="grid">
    <label>Nombre de sala
        <input name="nombre" value="{{ old('nombre', $sala->nombre) }}" placeholder="Ej: Sala 5 VIP"
               @error('nombre') aria-invalid="true" @enderror>
        @error('nombre') <small>{{ $message }}</small> @enderror
    </label>
    <label>Tipo / Formato
        <select name="tipo" @error('tipo') aria-invalid="true" @enderror>
            @foreach (\App\Models\Sala::TIPOS as $t)
                <option value="{{ $t }}" @selected(old('tipo', $sala->tipo) === $t)>{{ $t }}</option>
            @endforeach
        </select>
        @error('tipo') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Cantidad de filas (1 - 26)
        <input type="number" name="filas" value="{{ old('filas', $sala->filas) }}"
               @error('filas') aria-invalid="true" @enderror>
        @error('filas') <small>{{ $message }}</small> @enderror
    </label>
    <label>Butacas por fila / columnas (1 - 30)
        <input type="number" name="columnas" value="{{ old('columnas', $sala->columnas) }}"
               @error('columnas') aria-invalid="true" @enderror>
        @error('columnas') <small>{{ $message }}</small> @enderror
    </label>
</div>