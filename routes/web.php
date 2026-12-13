<?php

use App\Http\Controllers\SesionController as LoginController;
use App\Http\Controllers\RegistroClienteController as RegistroController;
use App\Http\Controllers\FuncionController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PeliculaController;
use App\Http\Controllers\ProgramacionSalaController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

// Invitados
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');
    Route::get('registro', [RegistroController::class, 'create'])->name('registro');
    Route::post('registro', [RegistroController::class, 'store'])->name('registro.store');
});

// Usuarios autenticados
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/', InicioController::class)->name('inicio');

    // 1. Rutas exclusivas de ADMINISTRADOR (Crear, Editar, Eliminar)
    Route::middleware('rol:administrador')->group(function () {
        Route::get('peliculas/create', [PeliculaController::class, 'create'])->name('peliculas.create');
        Route::post('peliculas', [PeliculaController::class, 'store'])->name('peliculas.store');
        Route::get('peliculas/{pelicula}/edit', [PeliculaController::class, 'edit'])->name('peliculas.edit');
        Route::put('peliculas/{pelicula}', [PeliculaController::class, 'update'])->name('peliculas.update');
        Route::delete('peliculas/{pelicula}', [PeliculaController::class, 'destroy'])->name('peliculas.destroy');

        Route::get('salas/create', [SalaController::class, 'create'])->name('salas.create');
        Route::post('salas', [SalaController::class, 'store'])->name('salas.store');
        Route::get('salas/{sala}/edit', [SalaController::class, 'edit'])->name('salas.edit');
        Route::put('salas/{sala}', [SalaController::class, 'update'])->name('salas.update');
        Route::patch('salas/{sala}/estado', [SalaController::class, 'cambiarEstado'])->name('salas.estado');

        Route::get('funciones/create', [FuncionController::class, 'create'])->name('funciones.create');
        Route::post('funciones', [FuncionController::class, 'store'])->name('funciones.store');
        Route::get('funciones/{funcion}/edit', [FuncionController::class, 'edit'])->name('funciones.edit');
        Route::put('funciones/{funcion}', [FuncionController::class, 'update'])->name('funciones.update');
        Route::delete('funciones/{funcion}', [FuncionController::class, 'destroy'])->name('funciones.destroy');

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
    });

    // 2. Rutas de LECTURA para todos (Administrador, Taquillero y Cliente)
    Route::get('cartelera', [FuncionController::class, 'index'])->name('funciones.index');
    Route::get('funciones/{funcion}', [FuncionController::class, 'show'])->name('funciones.show');
    Route::get('programacion-sala', [ProgramacionSalaController::class, 'index'])->name('programacion.sala');

    Route::get('peliculas', [PeliculaController::class, 'index'])->name('peliculas.index');
    Route::get('peliculas/{pelicula}', [PeliculaController::class, 'show'])->name('peliculas.show');
    Route::get('salas', [SalaController::class, 'index'])->name('salas.index');
    Route::get('salas/{sala}', [SalaController::class, 'show'])->name('salas.show');

    // 3. Rutas de COMPRA / VENTA DE ENTRADAS (Cliente y Taquillero)
    Route::middleware('rol:cliente,taquillero')->group(function () {
        Route::post('funciones/{funcion}/comprar', [VentaController::class, 'store'])->name('ventas.store');
    });

    Route::get('mis-entradas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('ventas/{venta}', [VentaController::class, 'show'])->name('ventas.show');
});