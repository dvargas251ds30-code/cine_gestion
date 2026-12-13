<?php

namespace App\Http\Controllers;

use App\Http\Requests\FuncionRequest;
use App\Http\Requests\StoreFuncionRequest;
use App\Http\Requests\UpdateFuncionRequest;
use App\Models\Funcion;
use App\Models\Pelicula;
use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class FuncionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha'    => ['nullable', 'date_format:Y-m-d'],
            'pelicula' => ['nullable', 'integer'],
            'sala'     => ['nullable', 'integer'],
        ]);

        $funciones = Funcion::query()
            ->visiblesPara($request->user())
            ->with(['pelicula', 'sala'])
            ->withCount('boletos')
            ->when($request->filled('fecha'),
                fn ($q) => $q->delDia(Carbon::parse($request->input('fecha'))))
            ->when($request->filled('pelicula'),
                fn ($q) => $q->where('pelicula_id', $request->input('pelicula')))
            ->when($request->filled('sala'),
                fn ($q) => $q->where('sala_id', $request->input('sala')))
            ->orderBy('fecha_hora_inicio')
            ->paginate(15)
            ->withQueryString();

        return view('funciones.index', [
            'funciones' => $funciones,
            'peliculas' => Pelicula::where('estado', 'cartelera')->orderBy('titulo')->get(),
            'salas'     => Sala::activas()->orderBy('nombre')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $funcion = new Funcion([
            'pelicula_id' => $request->query('pelicula'),
            'sala_id'     => $request->query('sala'),
            'precio_base' => 18.50,
        ]);

        return view('funciones.create', $this->datosFormulario(
            $funcion,
            $request->query('fecha', today()->toDateString()),
            $request->query('hora')
        ));
    }

    public function store(StoreFuncionRequest $request)
    {
        $funcion = Funcion::create($this->datosDe($request));

        return redirect()->route('funciones.show', $funcion)
            ->with('ok', 'Función programada correctamente (incluye 20 min de limpieza).');
    }

    public function show(Funcion $funcion)
    {
        Gate::authorize('view', $funcion);

        $funcion->load(['pelicula', 'sala.butacas']);
        $ocupadas = $funcion->boletos()->pluck('butaca_id')->toArray();
        $mapaButacas = $funcion->sala->butacas->groupBy('fila');

        return view('funciones.show', compact('funcion', 'mapaButacas', 'ocupadas'));
    }

    public function edit(Funcion $funcion)
    {
        Gate::authorize('update', $funcion);

        return view('funciones.edit', $this->datosFormulario(
            $funcion,
            $funcion->fecha_hora_inicio->toDateString(),
            $funcion->fecha_hora_inicio->format('H:i')
        ));
    }

    public function update(UpdateFuncionRequest $request, Funcion $funcion)
    {
        Gate::authorize('update', $funcion);

        $funcion->update($this->datosDe($request));

        return redirect()->route('funciones.show', $funcion)
            ->with('ok', 'Función actualizada correctamente.');
    }

    public function destroy(Funcion $funcion)
    {
        Gate::authorize('delete', $funcion);

        $funcion->delete();

        return redirect()->route('funciones.index')
            ->with('ok', 'Función eliminada de la cartelera.');
    }

    private function datosFormulario(Funcion $funcion, ?string $fecha, ?string $hora): array
    {
        return [
            'funcion'   => $funcion,
            'peliculas' => Pelicula::where('estado', 'cartelera')->orderBy('titulo')->get(),
            'salas'     => Sala::activas()->orderBy('nombre')->get(),
            'fecha'     => $fecha,
            'hora'      => $hora,
        ];
    }

    private function datosDe(FuncionRequest $request): array
    {
        $datos    = $request->validated();
        $pelicula = Pelicula::findOrFail($datos['pelicula_id']);
        $inicio   = Carbon::parse($datos['fecha_hora_inicio']);

        return [
            'pelicula_id'       => $datos['pelicula_id'],
            'sala_id'           => $datos['sala_id'],
            'fecha_hora_inicio' => $inicio,
            'fecha_hora_fin'    => $inicio->copy()->addMinutes($pelicula->duracion_minutos + Funcion::MINUTOS_LIMPIEZA),
            'precio_base'       => $datos['precio_base'],
        ];
    }
}