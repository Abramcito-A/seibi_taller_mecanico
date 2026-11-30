<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Services\Sms\SmsDeliveryException;
use App\Services\Sms\SmsSender;
use App\Services\Voice\VoiceCaller;
use App\Services\Voice\VoiceDeliveryException;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Verificaciones de identidad para recuperar la contraseña por SMS, llamada telefónica o pregunta secreta. Todas las
 * vías (incluido el correo) terminan en el mismo token del broker de contraseñas de Laravel y en el mismo formulario.
 */
class PasswordRecoveryService
{
    public const VERIFIED = OneTimeCodeService::VERIFIED;

    public const INVALID = OneTimeCodeService::INVALID;

    /** El código venció, se agotaron los intentos o nunca se emitió. */
    public const EXPIRED = OneTimeCodeService::EXPIRED;

    /** Demasiadas respuestas incorrectas a la pregunta secreta. */
    public const LOCKED = 'locked';

    public const CHANNEL_SMS = 'sms';

    public const CHANNEL_CALL = 'llamada';

    private const CODE_PURPOSE = 'password-recovery';

    public function __construct(
        private OneTimeCodeService $codes,
        private SmsSender $sms,
        private VoiceCaller $voice,
    ) {}

    /**
     * Solo las cuentas activas pueden recuperarse.
     */
    public function findRecoverableUser(string $email): ?User
    {
        return User::query()
            ->where('email', Str::lower(trim($email)))
            ->where('activo', true)
            ->first();
    }

    /**
     * Genera un código de 6 dígitos y lo envía por SMS o lo dicta en una llamada. Devuelve false si la cuenta no tiene
     * celular registrado.
     *
     * @param  self::CHANNEL_SMS|self::CHANNEL_CALL  $channel
     *
     * @throws SmsDeliveryException
     * @throws VoiceDeliveryException
     */
    public function sendCode(User $user, string $channel): bool
    {
        $recipient = $user->smsRecipient();
        if ($recipient === null) {
            return false;
        }

        $code = $this->codes->issue(self::CODE_PURPOSE, $user);
        $minutes = $this->codes->ttlMinutes();

        try {
            if ($channel === self::CHANNEL_CALL) {
                $this->voice->call($recipient, 'Hola, te llama SEIBI. Tu código para recuperar tu cuenta es: '.implode(', ', str_split($code)).'. Vence en '.$minutes.' minutos.');
            } else {
                $this->sms->send($recipient, "SEIBI: tu codigo para recuperar tu cuenta es {$code}. Vence en {$minutes} min. No lo compartas con nadie.");
            }
        } catch (SmsDeliveryException|VoiceDeliveryException $exception) {
            $this->codes->forget(self::CODE_PURPOSE, $user);

            throw $exception;
        }

        return true;
    }

    /**
     * @return self::VERIFIED|self::INVALID|self::EXPIRED
     */
    public function verifyCode(User $user, string $code): string
    {
        return $this->codes->verify(self::CODE_PURPOSE, $user, $code);
    }

    /**
     * Comprueba la respuesta secreta con un límite de intentos por cuenta.
     *
     * @return self::VERIFIED|self::INVALID|self::LOCKED
     */
    public function verifySecurityAnswer(User $user, string $answer): string
    {
        $key = $this->answerKey($user);
        $maxAttempts = (int) config('seibi.password_recovery.max_answer_attempts');

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            return self::LOCKED;
        }

        if ($user->securityAnswerMatches($answer)) {
            RateLimiter::clear($key);

            return self::VERIFIED;
        }

        RateLimiter::hit($key, (int) config('seibi.password_recovery.answer_lockout_minutes') * 60);

        return RateLimiter::tooManyAttempts($key, $maxAttempts) ? self::LOCKED : self::INVALID;
    }

    public function answerLockoutSeconds(User $user): int
    {
        return RateLimiter::availableIn($this->answerKey($user));
    }

    /**
     * Token de un solo uso del broker de contraseñas (el mismo que viaja en el enlace del correo).
     */
    public function issueResetToken(User $user): string
    {
        return Password::broker()->createToken($user);
    }

    public function codeTtlMinutes(): int
    {
        return $this->codes->ttlMinutes();
    }

    private function answerKey(User $user): string
    {
        return 'password-recovery:answer:'.$user->getKey();
    }
}
