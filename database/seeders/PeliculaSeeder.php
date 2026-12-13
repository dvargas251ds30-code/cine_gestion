<?php

namespace Database\Seeders;

use App\Models\Pelicula;
use Illuminate\Database\Seeder;

class PeliculaSeeder extends Seeder
{
    public function run(): void
    {
        $peliculas = [
            [
                'titulo'           => 'Duna: Parte Dos',
                'anio_estreno'     => 2024,
                'sinopsis'         => 'Paul Atreides se une a Chani y a los Fremen mientras busca venganza contra los conspiradores que destruyeron a su familia.',
                'genero'           => 'Ciencia Ficción',
                'duracion_minutos' => 166,
                'clasificacion'    => '+14',
                'estado'           => 'cartelera',
            ],
            [
                'titulo'           => 'Intensamente 2',
                'anio_estreno'     => 2024,
                'sinopsis'         => 'Las voces en la mente de Riley reciben la inesperada llegada de nuevas emociones como Ansiedad y Envidia.',
                'genero'           => 'Animación',
                'duracion_minutos' => 96,
                'clasificacion'    => 'APT',
                'estado'           => 'cartelera',
            ],
            [
                'titulo'           => 'Deadpool & Wolverine',
                'anio_estreno'     => 2024,
                'sinopsis'         => 'Wade Wilson une fuerzas con un reticente Wolverine para salvar su universo de una amenaza existencial.',
                'genero'           => 'Acción',
                'duracion_minutos' => 128,
                'clasificacion'    => '+18',
                'estado'           => 'cartelera',
            ],
            [
                'titulo'           => 'Alien: Romulus',
                'anio_estreno'     => 2024,
                'sinopsis'         => 'Un grupo de jóvenes colonizadores espaciales se enfrenta a la forma de vida más aterradora del universo.',
                'genero'           => 'Terror',
                'duracion_minutos' => 119,
                'clasificacion'    => '+18',
                'estado'           => 'cartelera',
            ],
            [
                'titulo'           => 'Gladiador II',
                'anio_estreno'     => 2024,
                'sinopsis'         => 'Años después de presenciar la muerte de Máximo, Lucio se ve obligado a entrar en el Coliseo.',
                'genero'           => 'Acción',
                'duracion_minutos' => 148,
                'clasificacion'    => '+14',
                'estado'           => 'cartelera',
            ],
            [
                'titulo'           => 'Robot Salvaje',
                'anio_estreno'     => 2024,
                'sinopsis'         => 'Una robot naufraga en una isla deshabitada y aprende a adaptarse al entorno y cuidar de un ganso huérfano.',
                'genero'           => 'Animación',
                'duracion_minutos' => 102,
                'clasificacion'    => 'APT',
                'estado'           => 'cartelera',
            ],
            [
                'titulo'           => 'Oppenheimer',
                'anio_estreno'     => 2023,
                'sinopsis'         => 'La historia del físico J. Robert Oppenheimer y su papel en el desarrollo de la primera arma nuclear.',
                'genero'           => 'Drama',
                'duracion_minutos' => 180,
                'clasificacion'    => '+14',
                'estado'           => 'cartelera',
            ],
            [
                'titulo'           => 'Avatar: Fuego y Ceniza',
                'anio_estreno'     => 2025,
                'sinopsis'         => 'Jake Sully y Neytiri exploran nuevas regiones volcánicas de Pandora y conocen al Pueblo de la Ceniza.',
                'genero'           => 'Ciencia Ficción',
                'duracion_minutos' => 175,
                'clasificacion'    => 'APT',
                'estado'           => 'proximo_estreno',
            ],
        ];

        foreach ($peliculas as $pelicula) {
            Pelicula::create($pelicula);
        }
    }
}
