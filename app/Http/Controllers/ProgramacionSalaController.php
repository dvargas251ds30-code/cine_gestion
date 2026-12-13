<?php

namespace App\Http\Controllers;

use App\Models\Funcion;
use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ProgramacionSalaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'sala'  => ['nullable', 'integer'],
        ]);

        $dia = $request->filled('fecha')
            ? Carbon::parse($request->input('fecha'))
            : today();

        $salas = Sala::activas()->orderBy('nombre')->get();
        $sala  = $salas->firstWhere('id', $request->integer('sala')) ?? $salas->first();

        abort_if(! $sala, 404, 'No hay salas activas registradas.');

        $funciones = Funcion::query()
            ->where('sala_id', $sala->id)
            ->delDia($dia)
            ->with('pelicula')
            ->withCount('boletos')
            ->orderBy('fecha_hora_inicio')
            ->get();

        return view('programacion.index', [
            'dia'       => $dia,
            'anterior'  => $dia->copy()->subDay(),
            'siguiente' => $dia->copy()->addDay(),
            'sala'      => $sala,
            'salas'     => $salas,
            'funciones' => $funciones,
        ]);
    }
}