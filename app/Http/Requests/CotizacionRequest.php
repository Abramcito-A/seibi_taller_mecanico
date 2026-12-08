<?php

namespace App\Http\Requests;

use App\Models\Cotizacion;
use App\Models\DetalleCotizacion;
use App\Models\OrdenServicio;
use Closure;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Borrador de cotización con sus conceptos, al crearlo (POST) o al editarlo (PUT/PATCH).
 */
class CotizacionRequest extends FormRequest
{
    /** Importe con hasta dos decimales, sin signo ni notación científica. */
    private const DECIMAL_PATTERN = '/^\d+(?:\.\d{1,2})?$/';

    /**
     * Solo el mecánico cotiza; al editar, la cotización debe pertenecer a la orden de la URL y seguir en borrador.
     */
    public function authorize(): Response
    {
        if (! $this->user()?->hasRole('mecanico')) {
            return Response::deny();
        }

        $orden = $this->route('orden');
        $cotizacion = $this->route('cotizacion');
        if (! $cotizacion instanceof Cotizacion || ! $orden instanceof OrdenServicio) {
            return Response::allow();
        }

        if ((int) $cotizacion->id_orden !== (int) $orden->id_orden) {
            return Response::denyAsNotFound();
        }

        return $cotizacion->isEditableDraft()
            ? Response::allow()
            : Response::deny('Solo los borradores pueden modificarse.');
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $safeUrl = function (string $attribute, mixed $value, Closure $fail): void {
            if (! DetalleCotizacion::isSafeExternalUrl($value)) {
                $fail('Debe ser una dirección web válida que inicie con http:// o https://.');
            }
        };

        return [
            'titulo' => ['required', 'string', 'max:150'],
            'tipo' => ['required', Rule::in(Cotizacion::WORK_TYPES)],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'observaciones' => ['nullable', 'string', 'max:5000'],
            'revision' => ['sometimes', 'integer', 'min:1'],
            'submission_token' => ['nullable', 'uuid'],
            'detalles' => ['required', 'array', 'min:1', 'max:100'],
            'detalles.*.id_detalle' => ['nullable', 'integer', 'min:1'],
            'detalles.*.descripcion' => ['required', 'string', 'max:255'],
            'detalles.*.tipo_concepto' => ['required', Rule::in(DetalleCotizacion::CONCEPT_TYPES)],
            'detalles.*.prioridad' => ['nullable', Rule::in(array_keys(DetalleCotizacion::PRIORITIES))],
            'detalles.*.cantidad' => ['required', 'numeric', 'min:0.01', 'max:9999.99', 'regex:'.self::DECIMAL_PATTERN],
            'detalles.*.precio_unitario' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'regex:'.self::DECIMAL_PATTERN],
            'detalles.*.moneda' => ['nullable', Rule::in(['MXN'])],
            'detalles.*.tienda_origen' => ['nullable', 'string', 'max:150'],
            'detalles.*.marca' => ['nullable', 'string', 'max:100'],
            'detalles.*.fabricante' => ['nullable', 'string', 'max:150'],
            'detalles.*.numero_parte' => ['nullable', 'string', 'max:100'],
            'detalles.*.url_origen' => ['nullable', 'string', 'max:2000', $safeUrl],
            'detalles.*.imagen_url' => ['nullable', 'string', 'max:2000', $safeUrl],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'detalles.required' => 'Agrega al menos un concepto a la cotización.',
            'detalles.min' => 'Agrega al menos un concepto a la cotización.',
            'detalles.*.descripcion.required' => 'La descripción del concepto es obligatoria.',
            'detalles.*.cantidad.min' => 'La cantidad debe ser mayor que cero.',
            'detalles.*.precio_unitario.min' => 'El precio unitario no puede ser negativo.',
        ];
    }

    /**
     * La mano de obra se cobra por horas (decimales); piezas, servicios y otros, por unidades enteras.
     * Solo se revisa cuando las reglas base ya pasaron.
     *
     * @return array<int, Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                foreach ($this->input('detalles', []) as $index => $detail) {
                    $quantity = trim((string) $detail['cantidad']);
                    if ($detail['tipo_concepto'] === 'mano_obra') {
                        if (! preg_match(self::DECIMAL_PATTERN, $quantity) || (float) $quantity < 0.01) {
                            $validator->errors()->add("detalles.$index.cantidad", 'Las horas deben ser decimales positivos con máximo dos decimales.');
                        }
                    } elseif (! preg_match('/^\d+(?:\.0{1,2})?$/', $quantity) || (float) $quantity < 1) {
                        $validator->errors()->add("detalles.$index.cantidad", 'Esta cantidad debe ser un número entero positivo.');
                    }
                }
            },
        ];
    }
}
