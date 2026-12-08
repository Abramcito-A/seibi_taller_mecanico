<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Datos de un vehículo al registrarlo o corregirlo; siempre pertenece a un cliente existente.
 */
class VehiculoRequest extends FormRequest
{
    public const MIN_YEAR = 1900;

    public const MAX_MILEAGE = 2000000;

    /**
     * El acceso por rol lo controla el middleware de la ruta.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id_cliente' => ['required', Rule::exists('clientes', 'id_cliente')],
            'marca' => ['required', 'string', 'max:60'],
            'modelo' => ['required', 'string', 'max:80'],
            'anio' => ['required', 'integer', 'min:'.self::MIN_YEAR, 'max:'.$this->maxYear()],
            'version' => ['nullable', 'string', 'max:100'],
            'placas' => ['nullable', 'string', 'max:15'],
            'numero_serie' => ['nullable', 'string', 'max:50'],
            'kilometraje_actual' => ['nullable', 'integer', 'min:0', 'max:'.self::MAX_MILEAGE],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_cliente.required' => 'Debe seleccionar un cliente.',
            'id_cliente.exists' => 'El cliente seleccionado no existe.',
            'marca.required' => 'La marca es obligatoria.',
            'marca.max' => 'La marca no puede exceder 60 caracteres.',
            'modelo.required' => 'El modelo es obligatorio.',
            'modelo.max' => 'El modelo no puede exceder 80 caracteres.',
            'anio.required' => 'El año es obligatorio.',
            'anio.integer' => 'El año debe ser un número entero.',
            'anio.min' => 'El año no puede ser menor a '.self::MIN_YEAR.'.',
            'anio.max' => 'El año no puede ser mayor a '.$this->maxYear().'.',
            'version.max' => 'La versión no puede exceder 100 caracteres.',
            'placas.max' => 'Las placas no pueden exceder 15 caracteres.',
            'numero_serie.max' => 'El número de serie no puede exceder 50 caracteres.',
            'kilometraje_actual.integer' => 'El kilometraje debe ser un número entero.',
            'kilometraje_actual.min' => 'El kilometraje no puede ser negativo.',
            'kilometraje_actual.max' => 'El kilometraje no puede superar 2,000,000 km.',
        ];
    }

    /**
     * Se acepta el año próximo porque las armadoras adelantan los modelos.
     */
    private function maxYear(): int
    {
        return (int) date('Y') + 1;
    }
}
