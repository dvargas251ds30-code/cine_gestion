<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistroClienteController extends Controller
{
    public function create()
    {
        return view('auth.registro');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name'             => ['required', 'string', 'max:100'],
            'email'            => ['required', 'email', 'max:150', 'unique:users,email'],
            'dni'              => ['required', 'digits:8', 'unique:users,dni'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
            'password'         => ['required', 'confirmed', 'min:8'],
        ], [
            'dni.digits'   => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'   => 'Este DNI ya está registrado (RN09).',
            'email.unique' => 'Este correo ya está registrado (RN09).',
        ]);

        $datos['rol'] = 'cliente'; // RN09: Solo un admin puede crear taquilleros o admins
        $usuario = User::create($datos);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('inicio')->with('ok', '¡Cuenta creada! Bienvenido al cine.');
    }
}