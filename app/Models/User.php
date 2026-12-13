<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = [
        'administrador' => 'Administrador',
        'taquillero'    => 'Taquillero',
        'cliente'       => 'Cliente',
    ];

    protected $fillable = [
        'name',
        'email',
        'dni',
        'fecha_nacimiento',
        'password',
        'rol',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'fecha_nacimiento'  => 'date',
            'password'          => 'hashed',
        ];
    }

    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->rol, $roles, true);
    }

    public function nombreRol(): string
    {
        return self::ROLES[$this->rol] ?? 'Sin rol';
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }
}
