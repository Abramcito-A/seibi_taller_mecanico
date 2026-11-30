<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Falla frecuente que la recepción selecciona para agilizar el registro de «Falla o servicio reportado».
 */
class FallaComun extends Model
{
    use HasPublicUlid;

    protected $table = 'fallas_comunes';

    protected $primaryKey = 'id_falla';

    public const CREATED_AT = 'fecha_creacion';

    public const UPDATED_AT = 'fecha_actualizacion';

    protected $fillable = ['nombre', 'activa'];

    protected $attributes = [
        'activa' => true,
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
            'fecha_creacion' => 'datetime',
            'fecha_actualizacion' => 'datetime',
        ];
    }

    /**
     * Fallas disponibles para seleccionar en la recepción.
     */
    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('activa', true)->orderBy('nombre');
    }
}
