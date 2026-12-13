<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdatePeliculaRequest extends StorePeliculaRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();

        $reglas['titulo'] = [
            'required', 'string', 'max:150',
            Rule::unique('peliculas')
                ->where('anio_estreno', $this->anio_estreno)
                ->ignore($this->route('pelicula')),
                'imagen_archivo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'imagen_url'     => ['nullable', 'url', 'max:255'],
        ];

        return $reglas;
    }
}
