<?php

namespace App\Providers;

use App\Services\Auth\SecurityAuditLog;
use App\Services\Mail\MailDeliveryGuard;
use App\Services\Sms\BrevoSmsSender;
use App\Services\Sms\LogSmsSender;
use App\Services\Sms\SmsSender;
use App\Services\Voice\LogVoiceCaller;
use App\Services\Voice\TwilioVoiceCaller;
use App\Services\Voice\VoiceCaller;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Http\Request;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Mime\Email;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // SMS de recuperación de contraseña: «brevo» envía de verdad; cualquier otro valor solo lo registra en el log.
        $this->app->bind(SmsSender::class, function (): SmsSender {
            if (config('seibi.password_recovery.sms_driver') === 'brevo') {
                return new BrevoSmsSender(config('services.brevo.api_key'), (string) config('services.brevo.sms_sender'));
            }

            return new LogSmsSender;
        });

        // Llamada que dicta el código de recuperación: «twilio» llama de verdad; cualquier otro valor solo la registra.
        $this->app->bind(VoiceCaller::class, function (): VoiceCaller {
            if (config('seibi.password_recovery.voice_driver') === 'twilio') {
                return new TwilioVoiceCaller(
                    config('services.twilio.account_sid'),
                    config('services.twilio.auth_token'),
                    config('services.twilio.from'),
                );
            }

            return new LogVoiceCaller;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Política única de contraseñas (alta de usuarios, edición, restablecimiento y comando de consola): mínimo 12
        // caracteres con mayúsculas, minúsculas, números y símbolos (OWASP ASVS 2.1).
        Password::defaults(fn (): Password => Password::min(12)->max(255)->mixedCase()->numbers()->symbols());

        // Portal público de cotizaciones: limita por IP las consultas y, con más rigor, los envíos de decisión.
        RateLimiter::for('portal-cotizaciones', function (Request $request): array {
            $limits = [Limit::perMinute(30)->by('portal:'.$request->ip())];
            if ($request->isMethod('POST')) {
                $limits[] = Limit::perMinute(6)->by('portal-post:'.$request->ip());
            }

            return array_map(fn (Limit $limit): Limit => $limit->response(fn () => response()->view('portal.acceso-invalido', [
                'title' => 'Demasiados intentos',
                'message' => 'Se recibieron demasiadas solicitudes desde tu conexión. Espera un minuto y vuelve a abrir el enlace.',
            ], 429)), $limits);
        });

        // Fotografías del seguimiento en el portal: una página puede cargar varias, así que el límite es propio y más amplio.
        // Recuperación de contraseña: limita por IP las solicitudes de enlace, código SMS y respuestas. Los intentos por
        // cuenta (códigos y respuestas) tienen además su propio límite en PasswordRecoveryService.
        RateLimiter::for('password-recovery', fn (Request $request): Limit => Limit::perMinute(10)->by('password-recovery:'.$request->ip()));

        // Segundo factor del inicio de sesión: limita por IP la captura y el reenvío del código.
        RateLimiter::for('two-factor', fn (Request $request): Limit => Limit::perMinute(10)->by('two-factor:'.$request->ip()));

        RateLimiter::for('portal-fotos', fn (Request $request): Limit => Limit::perMinute(120)->by('portal-fotos:'.$request->ip()));

        // Salud (/up): además de que la aplicación arranque, la base de datos debe responder. Si no, /up responde 500, el
        // despliegue regresa a la versión anterior y el monitor externo avisa.
        Event::listen(DiagnosingHealth::class, fn (): array => DB::select('select 1'));

        // Bitácora de seguridad: entradas, salidas y restablecimientos de contraseña del personal.
        Event::listen(Login::class, fn (Login $event) => $this->app->make(SecurityAuditLog::class)
            ->record('Inicio de sesión completado', ['usuario' => $event->user->getAuthIdentifier()]));
        Event::listen(Logout::class, fn (Logout $event) => $this->app->make(SecurityAuditLog::class)
            ->record('Cierre de sesión', ['usuario' => $event->user?->getAuthIdentifier()]));
        Event::listen(PasswordReset::class, fn (PasswordReset $event) => $this->app->make(SecurityAuditLog::class)
            ->record('Contraseña restablecida; se cerraron sus sesiones', ['usuario' => $event->user->getAuthIdentifier()], 'notice'));

        // Desarrollo local con SMTP real: ningún correo (de cotizaciones o de cualquier otra parte del sistema) sale hacia
        // una dirección distinta de SEIBI_TEST_RECIPIENT. Devolver false cancela el envío; Mail::send() devuelve null.
        Event::listen(MessageSending::class, function (MessageSending $event): ?bool {
            if (! $event->message instanceof Email) {
                return null;
            }

            $violations = $this->app->make(MailDeliveryGuard::class)->messageViolations($event->message);
            if ($violations === []) {
                return null;
            }

            Log::warning('Correo cancelado en desarrollo local: solo se permite entregar a SEIBI_TEST_RECIPIENT con el remitente de MAIL_FROM_ADDRESS.', [
                'motivos' => $violations,
            ]);

            return false;
        });
    }
}
