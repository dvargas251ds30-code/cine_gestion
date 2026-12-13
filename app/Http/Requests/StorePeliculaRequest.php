<?php

namespace App\Http\Requests;

use App\Models\Pelicula;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePeliculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => [
                'required', 'string', 'max:150',
                Rule::unique('peliculas')->where('anio_estreno', $this->anio_estreno),
            ],
            'anio_estreno'     => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 2)],
            'sinopsis'         => ['required', 'string'],
            'genero'           => ['required', 'string', 'max:50'],
            'duracion_minutos' => ['required', 'integer', 'min:30', 'max:300'],
            'clasificacion'    => ['required', Rule::in(Pelicula::CLASIFICACIONES)],
            'estado'           => ['required', Rule::in(array_keys(Pelicula::ESTADOS))],
        ];
    }

    public function messages(): array
    {
        return [
            'required'         => 'El campo :attribute es obligatorio.',
            'titulo.unique'    => 'Ya existe una película con ese título y año de estreno (RN01).',
            'clasificacion.in' => 'Seleccione una clasificación válida.',
            'estado.in'        => 'Seleccione un estado válido.',
        ];
    }

    public function attributes(): array
    {
        return [
            'titulo'           => 'título',
            'anio_estreno'     => 'año de estreno',
            'duracion_minutos' => 'duración en minutos',
            'clasificacion'    => 'clasificación',
            'imagen_archivo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'imagen_url'     => ['nullable', 'url', 'max:255'],
        ];
    }
    
}
