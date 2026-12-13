<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateSalaRequest extends StoreSalaRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();
        $sala = $this->route('sala');

        $reglas['nombre'] = [
            'required', 'string', 'max:60',
            Rule::unique('salas', 'nombre')->ignore($sala),
        ];

        return $reglas;
    }
}