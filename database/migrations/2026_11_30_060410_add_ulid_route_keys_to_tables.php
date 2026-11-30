<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Identificador público (ULID) para las URLs: las rutas dejan de exponer el número consecutivo de cada registro, que
 * permitía adivinar cuántos hay y probar números vecinos. La llave primaria numérica y las llaves foráneas no cambian.
 */
return new class extends Migration
{
    /**
     * Tabla => llave primaria.
     *
     * @var array<string, string>
     */
    private const TABLES = [
        'users' => 'id',
        'clientes' => 'id_cliente',
        'vehiculos' => 'id_vehiculo',
        'ordenes_servicio' => 'id_orden',
        'diagnosticos' => 'id_diagnostico',
        'cotizaciones' => 'id_cotizacion',
        'evidencias' => 'id_evidencia',
        'actualizaciones_reparacion' => 'id_actualizacion',
        'accesos_cliente' => 'id_acceso',
        'fallas_comunes' => 'id_falla',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table => $primaryKey) {
            Schema::table($table, function (Blueprint $blueprint) use ($primaryKey) {
                $blueprint->char('ulid', 26)->nullable()->after($primaryKey);
            });

            // Los registros existentes reciben su ULID uno por uno (la tabla aún no tiene el índice único).
            DB::table($table)->whereNull('ulid')->orderBy($primaryKey)->select($primaryKey)
                ->eachById(function (object $row) use ($table, $primaryKey) {
                    DB::table($table)->where($primaryKey, $row->{$primaryKey})
                        ->update(['ulid' => Str::lower((string) Str::ulid())]);
                }, 500, $primaryKey);

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->char('ulid', 26)->nullable(false)->change();
                $blueprint->unique('ulid');
            });
        }
    }

    public function down(): void
    {
        foreach (array_keys(self::TABLES) as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropUnique(['ulid']);
                $blueprint->dropColumn('ulid');
            });
        }
    }
};
