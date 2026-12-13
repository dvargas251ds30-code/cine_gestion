<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends StoreUserRequest
{
    public function rules(): array
    {
        $usuario = $this->route('usuario');

        return [
            'name'             => ['required', 'string', 'max:100'],
            'email'            => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($usuario)],
            'dni'              => ['required', 'digits:8', Rule::unique('users', 'dni')->ignore($usuario)],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
            'rol'              => ['required', Rule::in(array_keys(User::ROLES))],
            'password'         => ['nullable', 'confirmed', 'min:8'],
        ];
    }
}