<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSalaRequest;
use App\Http\Requests\UpdateSalaRequest;
use App\Models\Butaca;
use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $tipo   = $request->input('tipo');
        $estado = $request->input('estado', 'activas');

        $salas = Sala::query()
            ->deTipo($tipo)
            ->when($estado === 'activas', fn ($q) => $q->activas())
            ->when($estado === 'inactivas', fn ($q) => $q->where('activa', false))
            ->when($buscar, fn ($q, $buscar) => $q->where('nombre', 'ilike', "%$buscar%"))
            ->withCount(['butacas', 'funciones'])
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('salas.index', compact('salas', 'buscar', 'tipo', 'estado'));
    }

    public function create()
    {
        return view('salas.create', ['sala' => new Sala()]);
    }

    public function store(StoreSalaRequest $request)
    {
        DB::transaction(function () use ($request) {
            $sala = Sala::create($request->validated());
            $this->generarButacas($sala);
        });

        return redirect()->route('salas.index')
            ->with('ok', 'Sala y mapa de butacas creados correctamente.');
    }

    public function show(Sala $sala)
    {
        $sala->load('butacas');
        $mapaButacas = $sala->butacas->groupBy('fila');

        return view('salas.show', compact('sala', 'mapaButacas'));
    }

    public function edit(Sala $sala)
    {
        return view('salas.edit', compact('sala'));
    }

    public function update(UpdateSalaRequest $request, Sala $sala)
    {
        $datos = $request->validated();
        $dimensionesCambiaron = ($sala->filas != $datos['filas'] || $sala->columnas != $datos['columnas']);

        // RN02: Inmutabilidad de salas con funciones futuras
        if ($dimensionesCambiaron && $sala->funciones()->where('fecha_hora_inicio', '>=', now())->exists()) {
            return back()->withInput()
                ->with('error', 'No se puede modificar filas/columnas: la sala tiene funciones futuras programadas (RN02).');
        }

        DB::transaction(function () use ($sala, $datos, $dimensionesCambiaron) {
            $sala->update($datos);
            if ($dimensionesCambiaron) {
                $sala->butacas()->delete();
                $this->generarButacas($sala);
            }
        });

        return redirect()->route('salas.show', $sala)
            ->with('ok', 'Sala actualizada correctamente.');
    }

    public function cambiarEstado(Sala $sala)
    {
        // RN02: No desactivar si tiene funciones futuras
        if ($sala->activa && $sala->funciones()->where('fecha_hora_inicio', '>=', now())->exists()) {
            return back()->with('error',
                'No se puede desactivar: la sala tiene funciones futuras programadas (RN02).');
        }

        $sala->update(['activa' => ! $sala->activa]);

        return back()->with('ok', $sala->activa ? 'Sala activada.' : 'Sala desactivada.');
    }

    private function generarButacas(Sala $sala): void
    {
        $letras = range('A', 'Z');
        $butacas = [];

        for ($f = 0; $f < $sala->filas; $f++) {
            for ($c = 1; $c <= $sala->columnas; $c++) {
                $butacas[] = [
                    'sala_id'    => $sala->id,
                    'fila'       => $letras[$f],
                    'numero'     => $c,
                    'codigo'     => $letras[$f] . $c,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        Butaca::insert($butacas);
    }
}