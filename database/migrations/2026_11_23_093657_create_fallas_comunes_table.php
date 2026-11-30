<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Catálogo administrable de fallas frecuentes. En la recepción se seleccionan con un clic y su texto se agrega
     * a «Falla o servicio reportado»; desactivar una falla la oculta sin afectar las órdenes ya registradas.
     */
    public function up(): void
    {
        Schema::create('fallas_comunes', function (Blueprint $table) {
            $table->bigIncrements('id_falla');
            $table->string('nombre', 120)->unique();
            $table->boolean('activa')->default(true);
            $table->dateTime('fecha_creacion')->useCurrent();
            $table->dateTime('fecha_actualizacion')->nullable();
            $table->index(['activa', 'nombre']);
        });

        $now = now();
        DB::table('fallas_comunes')->insert(array_map(fn (string $nombre): array => [
            'nombre' => $nombre,
            'activa' => true,
            'fecha_creacion' => $now,
            'fecha_actualizacion' => $now,
        ], [
            'No enciende',
            'Batería descargada',
            'Ruido al frenar',
            'Frenos esponjosos o con poca respuesta',
            'Ruido en la suspensión',
            'Vibración al conducir',
            'Se calienta el motor',
            'Fuga de aceite',
            'Fuga de anticongelante',
            'Testigo de check engine encendido',
            'Falla en el aire acondicionado',
            'Jalonea o pierde potencia',
            'Dirección dura o desalineada',
            'Cambio de aceite y filtros',
            'Afinación',
            'Revisión general',
        ]));
    }

    public function down(): void
    {
        Schema::dropIfExists('fallas_comunes');
    }
};
