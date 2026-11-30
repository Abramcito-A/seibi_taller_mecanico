<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

/**
 * Identificador público aleatorio (ULID en minúsculas, columna «ulid») para las URLs. La llave primaria numérica y
 * las relaciones no cambian; solo las rutas dejan de exponer el número consecutivo del registro. Un valor que no es
 * un ULID válido responde 404 sin consultar la base de datos.
 */
trait HasPublicUlid
{
    use HasUlids;

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['ulid'];
    }

    public function getRouteKeyName(): string
    {
        return 'ulid';
    }
}
