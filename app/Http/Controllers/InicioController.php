<?php

namespace App\Http\Controllers;

use App\Models\Funcion;
use App\Models\Pelicula;
use App\Models\Sala;
use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function __invoke(Request $request)
    {
        $enCartelera = Pelicula::where('estado', 'cartelera')
            ->orderBy('titulo')
            ->take(4)
            ->get();

        $proximasFunciones = Funcion::query()
            ->visiblesPara($request->user())
            ->with(['pelicula', 'sala'])
            ->orderBy('fecha_hora_inicio')
            ->take(6)
            ->get();

        return view('inicio', [
            'usuario'           => $request->user(),
            'enCartelera'       => $enCartelera,
            'proximasFunciones' => $proximasFunciones,
            'totalPeliculas'    => Pelicula::where('estado', 'cartelera')->count(),
            'totalSalas'        => Sala::activas()->count(),
        ]);
    }
}
