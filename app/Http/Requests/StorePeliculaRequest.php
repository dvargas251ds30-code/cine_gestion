<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePeliculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo'           => ['required', 'string', 'max:150'],
            'anio_estreno'     => ['required', 'integer', 'min:1900', 'max:2100'],
            'genero'           => ['required', 'string', 'max:100'],
            'duracion_minutos' => ['required', 'integer', 'min:1', 'max:500'],
            'clasificacion'    => ['required', 'string', 'max:20'],
            'estado'           => ['required', 'in:cartelera,proximo_estreno,inactiva'],
            'sinopsis'         => ['required', 'string', 'min:5'],
            'imagen_archivo'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'imagen_url'       => ['nullable', 'string', 'max:1000'],
        ];
    }
}

