<?php

namespace Database\Seeders;

use App\Models\Pelicula;
use Illuminate\Database\Seeder;

class PeliculaSeeder extends Seeder
{
    public function run(): void
    {
        Pelicula::factory()->count(15)->create(['estado' => 'cartelera']);
        Pelicula::factory()->count(5)->create(['estado' => 'proximo_estreno']);
    }
}
