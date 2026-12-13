<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name'             => 'Administrador Cine',
            'email'            => 'admin@cine.test',
            'dni'              => '10000001',
            'fecha_nacimiento' => '1990-01-01',
            'rol'              => 'administrador',
        ]);

        User::factory()->create([
            'name'             => 'Carlos Taquilla',
            'email'            => 'taquilla@cine.test',
            'dni'              => '10000002',
            'fecha_nacimiento' => '1995-05-10',
            'rol'              => 'taquillero',
        ]);

        User::factory()->create([
            'name'             => 'Ana Cliente',
            'email'            => 'cliente@cine.test',
            'dni'              => '10000003',
            'fecha_nacimiento' => '2000-08-20',
            'rol'              => 'cliente',
        ]);
    }
}