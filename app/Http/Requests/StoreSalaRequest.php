<?php

namespace App\Http\Requests;

use App\Models\Sala;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSalaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'   => ['required', 'string', 'max:60', 'unique:salas,nombre'],
            'tipo'     => ['required', Rule::in(Sala::TIPOS)],
            'filas'    => ['required', 'integer', 'min:1', 'max:26'],
            'columnas' => ['required', 'integer', 'min:1', 'max:30'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'      => 'El campo :attribute es obligatorio.',
            'nombre.unique' => 'Ya existe una sala con ese nombre.',
            'tipo.in'       => 'Seleccione un tipo de sala válido.',
            'filas.max'     => 'El máximo de filas permitido es 26 (A-Z).',
        ];
    }
}