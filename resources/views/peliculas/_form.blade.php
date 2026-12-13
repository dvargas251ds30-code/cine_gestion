<div class="grid">
    <label>Título
        <input name="titulo" value="{{ old('titulo', $pelicula->titulo) }}"
               @error('titulo') aria-invalid="true" @enderror>
        @error('titulo') <small>{{ $message }}</small> @enderror
    </label>
    <label>Año de estreno
        <input type="number" name="anio_estreno" value="{{ old('anio_estreno', $pelicula->anio_estreno ?? date('Y')) }}"
               @error('anio_estreno') aria-invalid="true" @enderror>
        @error('anio_estreno') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Género
        <input name="genero" value="{{ old('genero', $pelicula->genero) }}"
               @error('genero') aria-invalid="true" @enderror>
        @error('genero') <small>{{ $message }}</small> @enderror
    </label>
    <label>Duración (minutos)
        <input type="number" name="duracion_minutos" value="{{ old('duracion_minutos', $pelicula->duracion_minutos) }}"
               @error('duracion_minutos') aria-invalid="true" @enderror>
        @error('duracion_minutos') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Clasificación
        <select name="clasificacion" @error('clasificacion') aria-invalid="true" @enderror>
            @foreach (\App\Models\Pelicula::CLASIFICACIONES as $clasif)
                <option value="{{ $clasif }}" @selected(old('clasificacion', $pelicula->clasificacion) === $clasif)>
                    {{ $clasif }}
                </option>
            @endforeach
        </select>
        @error('clasificacion') <small>{{ $message }}</small> @enderror
    </label>
    <label>Estado
        <select name="estado" @error('estado') aria-invalid="true" @enderror>
            @foreach (\App\Models\Pelicula::ESTADOS as $clave => $etiqueta)
                <option value="{{ $clave }}" @selected(old('estado', $pelicula->estado) === $clave)>
                    {{ $etiqueta }}
                </option>
            @endforeach
        </select>
        @error('estado') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>Sinopsis
    <textarea name="sinopsis" rows="3" @error('sinopsis') aria-invalid="true" @enderror>{{ old('sinopsis', $pelicula->sinopsis) }}</textarea>
    @error('sinopsis') <small>{{ $message }}</small> @enderror
</label>


<form method="POST" action="..." enctype="multipart/form-data" novalidate></form>

<div class="grid">
    <label>Subir póster (JPG, PNG, WEBP)
        <input type="file" name="imagen_archivo" accept="image/*">
        @error('imagen_archivo') <small>{{ $message }}</small> @enderror
    </label>

    <label>O pegar enlace (URL) de imagen
        <input type="url" name="imagen_url" placeholder="https://..."
               value="{{ old('imagen_url', str_starts_with($pelicula->imagen ?? '', 'http') ? $pelicula->imagen : '') }}">
        @error('imagen_url') <small>{{ $message }}</small> @enderror
    </label>
</div>