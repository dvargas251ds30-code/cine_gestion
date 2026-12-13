<?php

namespace App\Policies;

use App\Models\Funcion;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FuncionPolicy
{
    public function view(User $user, Funcion $funcion): Response
    {
        if ($user->tieneRol('administrador')) {
            return Response::allow();
        }

        $disponible = $funcion->fecha_hora_inicio->isFuture()
            && $funcion->pelicula->estado === 'cartelera'
            && $funcion->sala->activa;

        return $disponible
            ? Response::allow()
            : Response::deny('Esta función ya no está disponible en cartelera.');
    }

    public function update(User $user, Funcion $funcion): Response
    {
        if (! $user->tieneRol('administrador')) {
            return Response::deny('Solo el administrador puede editar funciones.');
        }

        return $funcion->esEditable()
            ? Response::allow()
            : Response::deny('No se puede editar una función pasada o que ya tiene boletos vendidos.');
    }

    public function delete(User $user, Funcion $funcion): Response
    {
        return $this->update($user, $funcion);
    }
}