<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PeliculaController extends Controller
{
   public function index(Request $request)
    {
        $buscar = $request->string('buscar')->trim()->value();

        $peliculas = Pelicula::query()
            ->when($buscar !== '', function ($q) use ($buscar) {
                $q->where(function ($sub) use ($buscar) {
                    $sub->where('titulo', 'ilike', "%{$buscar}%")
                        ->orWhere('genero', 'ilike', "%{$buscar}%");
                });
            })
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('peliculas.index', compact('peliculas', 'buscar'));
    }

    public function create()
    {
        return view('peliculas.create', ['pelicula' => new Pelicula()]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'titulo'           => ['required', 'string', 'max:150'],
            'anio_estreno'     => ['required', 'integer', 'min:1900', 'max:2100'],
            'genero'           => ['required', 'string', 'max:100'],
            'duracion_minutos' => ['required', 'integer', 'min:1', 'max:500'],
            'clasificacion'    => ['required', 'string', 'max:20'],
            'estado'           => ['required', 'in:cartelera,proximo_estreno,inactiva'],
            'sinopsis'         => ['required', 'string', 'min:5'],
            'imagen_archivo'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'imagen_url'       => ['nullable', 'string', 'max:1500'],
        ], [
            'titulo.required'           => 'El campo título es obligatorio.',
            'anio_estreno.required'     => 'El campo año de estreno es obligatorio.',
            'anio_estreno.integer'      => 'El año de estreno debe ser un número válido.',
            'genero.required'           => 'El campo género es obligatorio.',
            'duracion_minutos.required' => 'El campo duración (minutos) es obligatorio.',
            'duracion_minutos.integer'  => 'La duración debe ser un número entero en minutos.',
            'clasificacion.required'    => 'Debes seleccionar una clasificación.',
            'estado.required'           => 'Debes seleccionar un estado.',
            'sinopsis.required'         => 'El campo sinopsis es obligatorio.',
            'sinopsis.min'              => 'La sinopsis debe tener al menos 5 caracteres.',
            'imagen_archivo.image'      => 'El archivo seleccionado debe ser una imagen.',
            'imagen_archivo.mimes'      => 'El póster debe estar en formato JPG, PNG o WEBP.',
            'imagen_archivo.max'        => 'El póster no debe pesar más de 5 MB.',
        ]);

        if ($request->hasFile('imagen_archivo')) {
            $datos['imagen'] = $request->file('imagen_archivo')->store('peliculas', 'public');
        } elseif (! empty($datos['imagen_url'])) {
            $datos['imagen'] = $datos['imagen_url'];
        }

        unset($datos['imagen_archivo'], $datos['imagen_url']);

        Pelicula::create($datos);

        return redirect()->route('peliculas.index')
            ->with('ok', '¡Película registrada correctamente!');
            
    }

    public function show(Pelicula $pelicula)
    {
        $funciones = $pelicula->funciones()
            ->with('sala')
            ->where('fecha_hora_inicio', '>=', now())
            ->orderBy('fecha_hora_inicio')
            ->get();

        return view('peliculas.show', compact('pelicula', 'funciones'));
    }

    public function edit(Pelicula $pelicula)
    {
        return view('peliculas.edit', compact('pelicula'));
    }

    public function update(Request $request, Pelicula $pelicula)
    {
       $datos = $request->validate([
            'titulo'           => ['required', 'string', 'max:150'],
            'anio_estreno'     => ['required', 'integer', 'min:1900', 'max:2100'],
            'genero'           => ['required', 'string', 'max:100'],
            'duracion_minutos' => ['required', 'integer', 'min:1', 'max:500'],
            'clasificacion'    => ['required', 'string', 'max:20'],
            'estado'           => ['required', 'in:cartelera,proximo_estreno,inactiva'],
            'sinopsis'         => ['required', 'string', 'min:5'],
            'imagen_archivo'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'imagen_url'       => ['nullable', 'string', 'max:1500'],
        ], [
            'titulo.required'           => 'El campo título es obligatorio.',
            'anio_estreno.required'     => 'El campo año de estreno es obligatorio.',
            'anio_estreno.integer'      => 'El año de estreno debe ser un número válido.',
            'genero.required'           => 'El campo género es obligatorio.',
            'duracion_minutos.required' => 'El campo duración (minutos) es obligatorio.',
            'duracion_minutos.integer'  => 'La duración debe ser un número entero en minutos.',
            'clasificacion.required'    => 'Debes seleccionar una clasificación.',
            'estado.required'           => 'Debes seleccionar un estado.',
            'sinopsis.required'         => 'El campo sinopsis es obligatorio.',
            'sinopsis.min'              => 'La sinopsis debe tener al menos 5 caracteres.',
            'imagen_archivo.image'      => 'El archivo seleccionado debe ser una imagen.',
            'imagen_archivo.mimes'      => 'El póster debe estar en formato JPG, PNG o WEBP.',
            'imagen_archivo.max'        => 'El póster no debe pesar más de 5 MB.',
        ]);

        if ($request->hasFile('imagen_archivo')) {
            if ($pelicula->imagen && ! str_starts_with($pelicula->imagen, 'http')) {
                Storage::disk('public')->delete($pelicula->imagen);
            }
            $datos['imagen'] = $request->file('imagen_archivo')->store('peliculas', 'public');
        } elseif (! empty($datos['imagen_url'])) {
            $datos['imagen'] = $datos['imagen_url'];
        }

        unset($datos['imagen_archivo'], $datos['imagen_url']);

        $pelicula->update($datos);

        return redirect()->route('peliculas.index')
            ->with('ok', '¡Película actualizada correctamente!');
        
    }

    public function destroy(Pelicula $pelicula)
    {
        if ($pelicula->funciones()->exists()) {
            return redirect()->route('peliculas.show', $pelicula)
                ->with('error', 'No se puede eliminar esta película porque tiene funciones programadas. Cámbiala a estado "Inactiva" desde Editar.');
        }

        if ($pelicula->imagen && ! str_starts_with($pelicula->imagen, 'http')) {
            Storage::disk('public')->delete($pelicula->imagen);
        }

        $pelicula->delete();

        return redirect()->route('peliculas.index')
            ->with('ok', 'Película eliminada correctamente.');
    }
}