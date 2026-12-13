<?php

use App\Http\Controllers\PeliculaController;
use App\Http\Controllers\RegistroClienteController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Rutas públicas (invitados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/registro', [RegistroClienteController::class, 'create'])->name('registro');
    Route::post('/registro', [RegistroClienteController::class, 'store'])->name('registro.store');
});

// Rutas protegidas (usuarios autenticados)
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');

    // Solo Administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('peliculas', PeliculaController::class)->except(['index', 'show']);

        Route::resource('salas', SalaController::class)->except(['index', 'show', 'destroy']);
        Route::patch('salas/{sala}/estado', [SalaController::class, 'cambiarEstado'])->name('salas.estado');

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
    });

    // Lectura para cualquier rol autenticado (siempre al final para evitar colisión con /create)
    Route::resource('peliculas', PeliculaController::class)->only(['index', 'show']);
    Route::resource('salas', SalaController::class)->only(['index', 'show']);
});