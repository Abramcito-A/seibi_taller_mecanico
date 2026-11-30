<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Notifications\CodigoDeAcceso;
use App\Services\Mail\MailDeliveryGuard;
use App\Services\Sms\SmsDeliveryException;
use App\Services\Sms\SmsSender;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Mime\Email;

/**
 * Segundo factor del inicio de sesión: después de la contraseña se envía un código de 6 dígitos al correo de la cuenta
 * o, si el usuario lo pide y tiene celular, por SMS. La sesión solo se abre al capturar el código.
 */
class TwoFactorService
{
    public const CHANNEL_EMAIL = 'correo';

    public const CHANNEL_SMS = 'sms';

    private const CODE_PURPOSE = 'login';

    public function __construct(
        private OneTimeCodeService $codes,
        private SmsSender $sms,
        private MailDeliveryGuard $mailGuard,
    ) {}

    public function isEnabled(): bool
    {
        return (bool) config('seibi.mfa.enabled');
    }

    /**
     * @return list<self::CHANNEL_EMAIL|self::CHANNEL_SMS>
     */
    public function channelsFor(User $user): array
    {
        return $user->smsRecipient() === null
            ? [self::CHANNEL_EMAIL]
            : [self::CHANNEL_EMAIL, self::CHANNEL_SMS];
    }

    /**
     * @param  self::CHANNEL_EMAIL|self::CHANNEL_SMS  $channel
     *
     * @throws SmsDeliveryException
     */
    public function send(User $user, string $channel): void
    {
        $code = $this->codes->issue(self::CODE_PURPOSE, $user);
        $minutes = $this->codes->ttlMinutes();

        if ($channel === self::CHANNEL_SMS && $user->smsRecipient() !== null) {
            try {
                $this->sms->send($user->smsRecipient(), "SEIBI: tu codigo de acceso es {$code}. Vence en {$minutes} min. Si no intentaste entrar, cambia tu contrasena.");
            } catch (SmsDeliveryException $exception) {
                $this->codes->forget(self::CODE_PURPOSE, $user);

                throw $exception;
            }

            return;
        }

        // Solo en desarrollo local con SMTP real: si el guardia de correo cancelará el mensaje (destinatario distinto de
        // SEIBI_TEST_RECIPIENT), el código también se deja en el log para no bloquear el acceso. En producción
        // messageViolations() siempre devuelve [] y el código nunca se registra.
        $probe = (new Email)->from((string) config('mail.from.address'))->to((string) $user->email);
        if ($this->mailGuard->messageViolations($probe) !== []) {
            Log::warning('Código de acceso no entregable por correo en desarrollo local; se registra aquí.', [
                'usuario' => $user->getKey(),
                'codigo' => $code,
            ]);
        }

        $user->notify(new CodigoDeAcceso($code, $minutes));
    }

    /**
     * @return OneTimeCodeService::VERIFIED|OneTimeCodeService::INVALID|OneTimeCodeService::EXPIRED
     */
    public function verify(User $user, string $code): string
    {
        return $this->codes->verify(self::CODE_PURPOSE, $user, $code);
    }

    public function codeTtlMinutes(): int
    {
        return $this->codes->ttlMinutes();
    }
}
