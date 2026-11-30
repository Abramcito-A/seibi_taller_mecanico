<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUlid;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\RestablecerContrasena;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'telefono', 'password', 'id_rol', 'activo'])]
#[Hidden(['password', 'remember_token', 'respuesta_secreta'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    use HasPublicUlid;

    /**
     * Preguntas secretas que el usuario puede elegir en su primer acceso.
     *
     * @var list<string>
     */
    public const SECURITY_QUESTIONS = [
        '¿Cómo se llamaba tu primera mascota?',
        '¿En qué ciudad nació tu madre?',
        '¿Cuál fue el primer vehículo que manejaste?',
        '¿Cómo se llamaba tu escuela primaria?',
        '¿Cuál es el segundo nombre de tu padre?',
        '¿Cuál es tu platillo favorito de la infancia?',
    ];

    /**
     * Teléfono de al menos 10 dígitos; admite lada internacional, espacios, guiones y paréntesis.
     */
    public const PHONE_PATTERN = '/^\+?(?:[\s().-]*\d){10,15}[\s().-]*$/';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_rol', 'id_rol');
    }

    /**
     * Mecánicos activos a los que la recepción puede asignar un vehículo.
     */
    public function scopeActiveMechanics(Builder $query): Builder
    {
        return $query->where('activo', true)
            ->whereHas('role', fn (Builder $roles) => $roles->where('nombre', 'mecanico'))
            ->orderBy('name');
    }

    public function hasRole(string ...$roles): bool
    {
        if ($roles === []) {
            return false;
        }

        if ($this->relationLoaded('role')) {
            return in_array($this->getRelation('role')?->nombre, $roles, true);
        }

        return $this->role()->whereIn('nombre', $roles)->exists();
    }

    public function hasSecurityQuestion(): bool
    {
        return filled($this->pregunta_secreta) && filled($this->respuesta_secreta);
    }

    /**
     * Guarda la pregunta y el hash de la respuesta normalizada (sin mayúsculas, acentos ni espacios extra), para que
     * «Firulais», «firulais » o «FIRULÁIS» se acepten igual al recuperar la cuenta.
     */
    public function setSecurityQuestion(string $question, string $answer): void
    {
        $this->pregunta_secreta = $question;
        $this->respuesta_secreta = Hash::make(self::normalizeSecurityAnswer($answer));
    }

    public function clearSecurityQuestion(): void
    {
        $this->pregunta_secreta = null;
        $this->respuesta_secreta = null;
    }

    public function securityAnswerMatches(string $answer): bool
    {
        return $this->hasSecurityQuestion()
            && Hash::check(self::normalizeSecurityAnswer($answer), (string) $this->respuesta_secreta);
    }

    public static function normalizeSecurityAnswer(string $answer): string
    {
        return (string) Str::of($answer)->ascii()->lower()->squish();
    }

    /**
     * Número para el SMS en formato internacional sin «+». Un número de 10 dígitos se considera de México (52).
     */
    public function smsRecipient(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->telefono);

        if ($digits === null || strlen($digits) < 10) {
            return null;
        }

        return strlen($digits) === 10 ? '52'.$digits : $digits;
    }

    /**
     * Últimos 4 dígitos del celular, para indicar a dónde se envió el código sin exponer el número completo.
     */
    public function maskedPhone(): ?string
    {
        $recipient = $this->smsRecipient();

        return $recipient === null ? null : '•••• '.substr($recipient, -4);
    }

    /**
     * Correo parcialmente oculto (th•••••@gmail.com) para indicar a dónde se envió un código.
     */
    public function maskedEmail(): string
    {
        [$local, $domain] = array_pad(explode('@', (string) $this->email, 2), 2, '');

        return Str::substr($local, 0, 2).str_repeat('•', max(3, Str::length($local) - 2)).'@'.$domain;
    }

    /**
     * @param  string  $token
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new RestablecerContrasena($token));
    }
}
