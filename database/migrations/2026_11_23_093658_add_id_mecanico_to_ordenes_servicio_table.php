<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mecánico al que la recepción asigna el vehículo. Solo ese mecánico puede consultar y trabajar la orden.
     * Es nullable para conservar las órdenes registradas antes de la asignación (la recepción puede asignarlas).
     */
    public function up(): void
    {
        Schema::table('ordenes_servicio', function (Blueprint $table) {
            $table->foreignId('id_mecanico')->nullable()->after('id_usuario')->constrained('users')->restrictOnDelete();
            $table->index(['id_mecanico', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::table('ordenes_servicio', function (Blueprint $table) {
            $table->dropForeign(['id_mecanico']);
            $table->dropIndex(['id_mecanico', 'estado']);
            $table->dropColumn('id_mecanico');
        });
    }
};
