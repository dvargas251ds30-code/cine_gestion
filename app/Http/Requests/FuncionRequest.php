<?php

namespace App\Http\Requests;

use App\Models\Funcion;
use App\Models\Pelicula;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class FuncionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('fecha') && $this->filled('hora')) {
            $this->merge([
                'fecha_hora_inicio' => $this->input('fecha') . ' ' . $this->input('hora'),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'pelicula_id' => [
                'required',
                Rule::exists('peliculas', 'id')->where('estado', 'cartelera'),
            ],
            'sala_id' => [
                'required',
                Rule::exists('salas', 'id')->where('activa', true),
            ],
            'fecha'             => ['required', 'date_format:Y-m-d'],
            'hora'              => ['required', 'date_format:H:i'],
            'fecha_hora_inicio' => ['sometimes', 'date', 'after:now'],
            'precio_base'       => ['required', 'numeric', 'min:5', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'pelicula_id.required'    => 'Selecciona una película.',
            'pelicula_id.exists'      => 'La película no existe o no está en cartelera.',
            'sala_id.required'        => 'Selecciona una sala.',
            'sala_id.exists'          => 'La sala no existe o está inactiva (RN02).',
            'fecha.required'          => 'Elige la fecha de la función.',
            'hora.required'           => 'Elige la hora de inicio.',
            'hora.date_format'        => 'La hora debe tener formato HH:MM.',
            'fecha_hora_inicio.after' => 'La función debe programarse en una fecha y hora futura.',
            'precio_base.required'    => 'Ingresa el precio base de la entrada.',
            'precio_base.min'         => 'El precio base mínimo es S/ 5.00.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $pelicula = Pelicula::find($this->input('pelicula_id'));
            $inicio   = Carbon::parse($this->input('fecha_hora_inicio'));
            // RN03: duración de película + 20 minutos obligatorios de limpieza
            $fin      = $inicio->copy()->addMinutes($pelicula->duracion_minutos + Funcion::MINUTOS_LIMPIEZA);
            $actual   = $this->route('funcion');

            $cruce = Funcion::query()
                ->where('sala_id', $this->input('sala_id'))
                ->queSeCruzan($inicio, $fin)
                ->when($actual, fn ($q) => $q->whereKeyNot($actual->getKey()))
                ->with('pelicula')
                ->first();

            if ($cruce) {
                $validator->errors()->add(
                    'hora',
                    "Cruce de horario en la sala (RN03): ya está programada «{$cruce->pelicula->titulo}» de "
                    . $cruce->fecha_hora_inicio->format('H:i') . ' a '
                    . $cruce->fecha_hora_fin->format('H:i') . ' (incluye 20 min de limpieza).'
                );
            }
        });
    }
}
