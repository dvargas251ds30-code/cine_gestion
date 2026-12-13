<?php

namespace Database\Seeders;

use App\Models\Funcion;
use App\Models\Pelicula;
use App\Models\Sala;
use Illuminate\Database\Seeder;

class FuncionSeeder extends Seeder
{
    public function run(): void
    {
        $peliculas = Pelicula::where('estado', 'cartelera')->get();
        $salas = Sala::activas()->get();
        $horarios = ['15:00', '18:30', '21:45'];

        foreach ($salas as $sala) {
            foreach (range(0, 3) as $dia) {
                $fecha = today()->addDays($dia);
                foreach ($horarios as $hora) {
                    $pelicula = $peliculas->random();
                    $inicio = $fecha->copy()->setTimeFromTimeString($hora);
                    $fin = $inicio->copy()->addMinutes($pelicula->duracion_minutos + 20); // RN03

                    Funcion::create([
                        'pelicula_id'       => $pelicula->id,
                        'sala_id'           => $sala->id,
                        'fecha_hora_inicio' => $inicio,
                        'fecha_hora_fin'    => $fin,
                        'precio_base'       => $sala->tipo === 'Xtreme' ? 28.00 : 18.50,
                    ]);
                }
            }
        }
    }
}
