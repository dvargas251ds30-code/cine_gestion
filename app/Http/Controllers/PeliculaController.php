<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeliculaRequest;
use App\Http\Requests\UpdatePeliculaRequest;
use App\Models\Pelicula;
use Illuminate\Http\Request;

class PeliculaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $peliculas = Pelicula::query()
            ->when($buscar, function ($q, $buscar) {
                $q->where('titulo', 'ilike', "%$buscar%")
                  ->orWhere('genero', 'ilike', "%$buscar%");
            })
            ->orderBy('titulo')
            ->paginate(10)
            ->withQueryString();

        return view('peliculas.index', compact('peliculas', 'buscar'));
    }

    public function create()
    {
        return view('peliculas.create', ['pelicula' => new Pelicula()]);
    }

    public function store(StorePeliculaRequest $request)
    {
        $pelicula = Pelicula::create($request->validated());

        return redirect()->route('peliculas.show', $pelicula)
            ->with('ok', 'Película registrada correctamente.');
        
        
        $datos = $request->validated();

        if ($request->hasFile('imagen_archivo')) {
        $datos['imagen'] = $request->file('imagen_archivo')->store('peliculas', 'public');
}       elseif ($request->filled('imagen_url')) {
        $datos['imagen'] = $request->input('imagen_url');
}
    }

    public function show(Pelicula $pelicula)
    {
        $funciones = $pelicula->funciones()
            ->with('sala')
            ->where('fecha_hora_inicio', '>=', now())
            ->orderBy('fecha_hora_inicio')
            ->take(10)
            ->get();

        return view('peliculas.show', compact('pelicula', 'funciones'));
    }

    public function edit(Pelicula $pelicula)
    {
        return view('peliculas.edit', compact('pelicula'));
    }

    public function update(UpdatePeliculaRequest $request, Pelicula $pelicula)
    {
        $datos = $request->validated();

        if ($datos['estado'] === 'inactiva' && $pelicula->funciones()->whereHas('boletos')->exists()) {
            return back()->withInput()
                ->with('error', 'No se puede ocultar la película: tiene funciones con boletos vendidos (RN01).');
        }

        $pelicula->update($datos);

        return redirect()->route('peliculas.show', $pelicula)
            ->with('ok', 'Película actualizada.');
        $datos = $request->validated();

if ($request->hasFile('imagen_archivo')) {
    $datos['imagen'] = $request->file('imagen_archivo')->store('peliculas', 'public');
} elseif ($request->filled('imagen_url')) {
    $datos['imagen'] = $request->input('imagen_url');
}
    }

    public function destroy(Pelicula $pelicula)
    {
        if ($pelicula->funciones()->whereHas('boletos')->exists()) {
            return back()->with('error',
                'No se puede eliminar: la película tiene funciones con boletos ya vendidos (RN01).');
        }

        $pelicula->delete();

        return redirect()->route('peliculas.index')
            ->with('ok', 'Película eliminada del catálogo.');
    }
}
