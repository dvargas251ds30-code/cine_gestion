<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->char('dni', 8)->unique()->after('email');
        $table->date('fecha_nacimiento')->nullable()->after('dni');
        $table->enum('rol', ['administrador', 'taquillero', 'cliente'])
              ->default('cliente')
              ->after('password');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['dni', 'fecha_nacimiento', 'rol']);
    });
}
};
