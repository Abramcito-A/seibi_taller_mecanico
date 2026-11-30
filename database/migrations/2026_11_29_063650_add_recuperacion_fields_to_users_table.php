<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Datos para recuperar la contraseña: celular para el código SMS (lo captura el administrador) y la pregunta
     * secreta que el propio usuario define en su primer acceso. La respuesta se guarda solo como hash.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('telefono', 20)->nullable()->after('email');
            $table->string('pregunta_secreta', 150)->nullable()->after('password');
            $table->string('respuesta_secreta')->nullable()->after('pregunta_secreta');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['telefono', 'pregunta_secreta', 'respuesta_secreta']);
        });
    }
};
