<?php

namespace Database\Factories;

use App\Models\Pelicula;
use Illuminate\Database\Eloquent\Factories\Factory;

class PeliculaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titulo'           => fake()->unique()->sentence(3),
            'anio_estreno'     => fake()->numberBetween(2023, 2026),
            'sinopsis'         => fake()->paragraph(),
            'genero'           => fake()->randomElement(['Acción', 'Comedia', 'Terror', 'Ciencia Ficción', 'Animación', 'Drama']),
            'duracion_minutos' => fake()->randomElement([95, 110, 125, 140, 155]),
            'clasificacion'    => fake()->randomElement(Pelicula::CLASIFICACIONES),
            'estado'           => fake()->randomElement(['cartelera', 'proximo_estreno']),
        ];
    }
}