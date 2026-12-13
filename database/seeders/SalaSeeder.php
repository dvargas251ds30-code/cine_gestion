<?php

namespace Database\Seeders;

use App\Models\Butaca;
use App\Models\Sala;
use Illuminate\Database\Seeder;

class SalaSeeder extends Seeder
{
    public function run(): void
    {
        $salas = [
            ['nombre' => 'Sala 1', 'tipo' => '2D',     'filas' => 6, 'columnas' => 8,  'activa' => true],
            ['nombre' => 'Sala 2', 'tipo' => '3D',     'filas' => 7, 'columnas' => 10, 'activa' => true],
            ['nombre' => 'Sala 3', 'tipo' => 'Xtreme', 'filas' => 8, 'columnas' => 12, 'activa' => true],
            ['nombre' => 'Sala 4', 'tipo' => 'IMAX',   'filas' => 8, 'columnas' => 14, 'activa' => false],
        ];

        $letras = range('A', 'Z');

        foreach ($salas as $datos) {
            $sala = Sala::create($datos);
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
}
