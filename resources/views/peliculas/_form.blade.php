<div class="grid">
    <label>Título
        <input type="text" name="titulo" value="{{ old('titulo', $pelicula->titulo) }}" required>
    </label>

    <label>Año de estreno
        <input type="number" name="anio_estreno" value="{{ old('anio_estreno', $pelicula->anio_estreno ?? date('Y')) }}" required>
    </label>
</div>

<div class="grid">
    <label>Género
        <input type="text" name="genero" value="{{ old('genero', $pelicula->genero) }}" required>
    </label>

    <label>Duración (minutos)
        <input type="number" name="duracion_minutos" value="{{ old('duracion_minutos', $pelicula->duracion_minutos) }}" required>
    </label>
</div>

<div class="grid">
    <label>Clasificación
        <select name="clasificacion" required>
            @foreach (['APT', '+14', '+18'] as $clasif)
                <option value="{{ $clasif }}" @selected(old('clasificacion', $pelicula->clasificacion) === $clasif)>
                    {{ $clasif }}
                </option>
            @endforeach
        </select>
    </label>

    <label>Estado
        <select name="estado" required>
            <option value="cartelera" @selected(old('estado', $pelicula->estado) === 'cartelera')>En cartelera</option>
            <option value="proximo_estreno" @selected(old('estado', $pelicula->estado) === 'proximo_estreno')>Próximo estreno</option>
            <option value="inactiva" @selected(old('estado', $pelicula->estado) === 'inactiva')>Inactiva</option>
        </select>
    </label>
</div>

<label>Sinopsis
    <textarea name="sinopsis" rows="3" required>{{ old('sinopsis', $pelicula->sinopsis) }}</textarea>
</label>

<div class="grid">
    <label>Subir póster (JPG, PNG, WEBP)
        <input type="file" name="imagen_archivo" accept="image/jpeg,image/png,image/webp">
    </label>

    <label>O pegar enlace (URL) de imagen
        <input type="text" name="imagen_url"
               value="{{ old('imagen_url', str_starts_with($pelicula->imagen ?? '', 'http') ? $pelicula->imagen : '') }}"
               placeholder="https://...">
    </label>
</div>

<div style="display:flex; gap:1rem; align-items:center; margin-top:1rem;">
    <button type="submit" class="btn-cine" style="margin:0;">Guardar</button>
    <a href="{{ route('peliculas.index') }}" role="button" class="secondary outline">Cancelar</a>
</div>