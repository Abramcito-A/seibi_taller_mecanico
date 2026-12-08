<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Datos de un cliente al registrarlo (POST) o corregirlo (PUT/PATCH).
 *
 * El correo es obligatorio al registrar porque es el destinatario del enlace privado de la cotización;
 * al editar se acepta vacío para no bloquear la corrección de clientes registrados antes de esa regla.
 */
class ClienteRequest extends FormRequest
{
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
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'telefono' => ['required', 'string', 'max:20', 'regex:'.User::PHONE_PATTERN],
            'correo' => [$this->isRegistration() ? 'required' : 'nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede exceder 100 caracteres.',
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.max' => 'El apellido no puede exceder 100 caracteres.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.max' => 'El teléfono no puede exceder 20 caracteres.',
            'telefono.regex' => 'Escribe un teléfono válido de al menos 10 dígitos; puede llevar espacios, guiones o paréntesis.',
            'correo.required' => 'El correo electrónico es obligatorio; se usa para enviar las cotizaciones al cliente.',
            'correo.email' => 'El correo no tiene un formato válido.',
            'correo.max' => 'El correo no puede exceder 150 caracteres.',
            'direccion.max' => 'La dirección no puede exceder 255 caracteres.',
        ];
    }

    private function isRegistration(): bool
    {
        return $this->isMethod('POST');
    }
}
