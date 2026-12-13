<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('peliculas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 150);
            $table->unsignedSmallInteger('anio_estreno');
            $table->text('sinopsis');
            $table->string('genero', 50);
            $table->unsignedSmallInteger('duracion_minutos');
            $table->enum('clasificacion', ['APT', '+14', '+18'])->default('APT');
            $table->enum('estado', ['cartelera', 'proximo_estreno', 'inactiva'])->default('cartelera');
            $table->timestamps();

            $table->unique(['titulo', 'anio_estreno']); // RN01 en BD
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peliculas');
    }
    
};
