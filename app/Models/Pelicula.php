<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelicula extends Model
{
    use HasFactory;

    public const CLASIFICACIONES = ['APT', '+14', '+18'];

    public const ESTADOS = [
        'cartelera'       => 'En cartelera',
        'proximo_estreno' => 'Próximo estreno',
        'inactiva'        => 'Inactiva',
    ];

    protected $fillable = [
    'titulo',
    'anio_estreno',
    'sinopsis',
    'imagen',
    'genero',
    'duracion_minutos',
    'clasificacion',
    'estado',
];

public function urlImagen(): string
{
    if (! $this->imagen) {
        return 'https://placehold.co/400x600/18202c/ff6b00?text=' . urlencode($this->titulo);
    }

    return str_starts_with($this->imagen, 'http')
        ? $this->imagen
        : asset('storage/' . $this->imagen);
}

    public function funciones(): HasMany
    {
        return $this->hasMany(Funcion::class);
    }
}
