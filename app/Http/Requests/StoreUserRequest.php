<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'             => ['required', 'string', 'max:100'],
            'email'            => ['required', 'email', 'max:150', 'unique:users,email'],
            'dni'              => ['required', 'digits:8', 'unique:users,dni'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
            'rol'              => ['required', Rule::in(array_keys(User::ROLES))],
            'password'         => ['required', 'confirmed', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'           => 'El campo :attribute es obligatorio.',
            'email.unique'       => 'Ya existe un usuario con ese correo (RN09).',
            'dni.digits'         => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'         => 'Ya existe un usuario con ese DNI (RN09).',
            'rol.in'             => 'Selecciona un rol válido.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }
}
