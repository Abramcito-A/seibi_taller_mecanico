<?php

namespace App\Http\Requests;

use App\Models\OrdenServicio;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Recepción de un vehículo: al abrir la orden (POST) y al corregirla mientras sigue «recibida» (PUT/PATCH).
 */
class RecepcionOrdenRequest extends FormRequest
{
    /** Fotografías de recepción permitidas por orden. */
    public const MAX_PHOTOS = 10;

    /**
     * El rol lo controla el middleware; una recepción solo se corrige antes de que inicie el diagnóstico.
     */
    public function authorize(): bool
    {
        $orden = $this->orden();

        return $orden === null || $orden->estado === 'recibida';
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $currentMechanicId = $this->orden()?->id_mecanico;

        return [
            'id_cliente' => ['required', 'integer', Rule::exists('clientes', 'id_cliente')],
            'id_vehiculo' => [
                'required',
                'integer',
                Rule::exists('vehiculos', 'id_vehiculo')->where('id_cliente', $this->input('id_cliente')),
            ],
            'id_mecanico' => [
                'required',
                'integer',
                // Mecánico activo; al corregir se acepta el ya asignado aunque después se haya desactivado.
                function (string $attribute, mixed $value, Closure $fail) use ($currentMechanicId): void {
                    $isActiveMechanic = User::query()->activeMechanics()->whereKey((int) $value)->exists();
                    if (! $isActiveMechanic && (int) $value !== (int) $currentMechanicId) {
                        $fail('Selecciona un mecánico activo.');
                    }
                },
            ],
            'fecha_ingreso' => ['required', 'date'],
            'quitar_fotografias' => ['nullable', 'array'],
            'quitar_fotografias.*' => ['integer'],
            'descripcion_problema' => ['required', 'string', 'max:5000'],
            'fotografias' => ['nullable', 'array', 'max:'.self::MAX_PHOTOS],
            'fotografias.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'descripciones_fotografias' => ['nullable', 'array'],
            'descripciones_fotografias.*' => ['nullable', 'string', 'max:255'],
            'descripciones_guardadas' => ['nullable', 'array'],
            'descripciones_guardadas.*' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_mecanico.required' => 'Asigna el vehículo a un mecánico.',
            'descripciones_fotografias.*.max' => 'La descripción de cada fotografía puede tener hasta 255 caracteres.',
            'descripciones_guardadas.*.max' => 'La descripción de cada fotografía puede tener hasta 255 caracteres.',
            'id_cliente.required' => 'Selecciona un cliente.',
            'id_cliente.exists' => 'El cliente seleccionado no existe.',
            'id_vehiculo.required' => 'Selecciona un vehículo.',
            'id_vehiculo.exists' => 'El vehículo no pertenece al cliente seleccionado.',
            'fecha_ingreso.required' => 'Indica la fecha y hora de ingreso.',
            'descripcion_problema.required' => 'Describe la falla o servicio reportado.',
            'fotografias.array' => 'Las fotografías no tienen un formato válido.',
            'fotografias.max' => 'Puedes adjuntar hasta '.self::MAX_PHOTOS.' fotografías.',
            'fotografias.*.image' => 'Cada archivo debe ser una imagen válida.',
            'fotografias.*.mimes' => 'Solo se admiten imágenes JPEG, PNG o WebP.',
            'fotografias.*.max' => 'Cada fotografía debe pesar como máximo 5 MB.',
        ];
    }

    /**
     * Cada fotografía nueva necesita su descripción (qué muestra: rasguño, golpe, testigo encendido, etc.).
     * Solo se revisa cuando las reglas base ya pasaron, para no mezclar este aviso con errores de formato.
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

                foreach (array_keys($this->file('fotografias', [])) as $index) {
                    if (trim((string) $this->input("descripciones_fotografias.$index", '')) === '') {
                        $validator->errors()->add(
                            "descripciones_fotografias.$index",
                            'Describe qué muestra la fotografía '.((int) $index + 1).'.'
                        );
                    }
                }
            },
        ];
    }

    private function orden(): ?OrdenServicio
    {
        $orden = $this->route('orden');

        return $orden instanceof OrdenServicio ? $orden : null;
    }
}
