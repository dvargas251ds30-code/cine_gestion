<div class="grid">
    <label>Película en cartelera
        <select name="pelicula_id" @error('pelicula_id') aria-invalid="true" @enderror>
            <option value="">Selecciona…</option>
            @foreach ($peliculas as $p)
                <option value="{{ $p->id }}" @selected(old('pelicula_id', $funcion->pelicula_id) == $p->id)>
                    {{ $p->titulo }} ({{ $p->duracion_minutos }} min + 20 min limpieza)
                </option>
            @endforeach
        </select>
        @error('pelicula_id') <small>{{ $message }}</small> @enderror
    </label>

    <label>Sala activa
        <select name="sala_id" @error('sala_id') aria-invalid="true" @enderror>
            <option value="">Selecciona…</option>
            @foreach ($salas as $s)
                <option value="{{ $s->id }}" @selected(old('sala_id', $funcion->sala_id) == $s->id)>
                    {{ $s->nombre }} ({{ $s->tipo }} · {{ $s->filas * $s->columnas }} butacas)
                </option>
            @endforeach
        </select>
        @error('sala_id') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Fecha
        <input type="date" name="fecha" value="{{ old('fecha', $fecha) }}"
               @error('fecha') aria-invalid="true" @enderror>
        @error('fecha') <small>{{ $message }}</small> @enderror
    </label>

    <label>Hora de inicio
        <input type="time" name="hora" value="{{ old('hora', $hora) }}"
               @error('hora') aria-invalid="true" @enderror>
        @error('hora') <small>{{ $message }}</small> @enderror
        @error('fecha_hora_inicio') <small>{{ $message }}</small> @enderror
    </label>

    <label>Precio base (S/)
        <input type="number" step="0.50" name="precio_base" value="{{ old('precio_base', $funcion->precio_base) }}"
               @error('precio_base') aria-invalid="true" @enderror>
        @error('precio_base') <small>{{ $message }}</small> @enderror
    </label>
</div>