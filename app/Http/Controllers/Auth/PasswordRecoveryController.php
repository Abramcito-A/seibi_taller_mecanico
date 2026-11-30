<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Auth\PasswordRecoveryService;
use App\Services\Auth\SecurityAuditLog;
use App\Services\Sms\SmsDeliveryException;
use App\Services\Voice\VoiceDeliveryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * «¿Olvidaste tu contraseña?»: el usuario elige correo, SMS, llamada telefónica o pregunta secreta. Las respuestas sobre el correo son
 * genéricas para no revelar qué cuentas existen, y las cuentas desactivadas no se pueden recuperar.
 */
class PasswordRecoveryController extends Controller
{
    private const CODE_EMAIL_KEY = 'password_recovery.code_email';

    private const CODE_CHANNEL_KEY = 'password_recovery.code_channel';

    private const QUESTION_SESSION_KEY = 'password_recovery.question_email';

    private const EMAIL_MESSAGES = [
        'email.required' => 'Escribe el correo de tu cuenta.',
        'email.email' => 'Escribe un correo electrónico válido.',
    ];

    public function __construct(private PasswordRecoveryService $recovery, private SecurityAuditLog $audit) {}

    public function create(): View
    {
        return view('auth.recuperar', ['method' => old('metodo', 'correo')]);
    }

    public function sendEmailLink(Request $request): RedirectResponse
    {
        $email = $this->validatedEmail($request);

        // El broker solo encuentra cuentas activas; respeta su propio límite de un enlace por minuto.
        Password::sendResetLink(['email' => $email, 'activo' => true]);
        $this->audit->record('Recuperación de contraseña solicitada', ['metodo' => 'correo', 'correo' => $email]);

        return back()
            ->withInput(['email' => $email, 'metodo' => 'correo'])
            ->with('status', 'Si el correo pertenece a una cuenta activa, te enviamos un enlace para crear una contraseña nueva. Revisa también la carpeta de spam.');
    }

    public function sendSmsCode(Request $request): RedirectResponse
    {
        return $this->sendCode($request, PasswordRecoveryService::CHANNEL_SMS);
    }

    public function sendCallCode(Request $request): RedirectResponse
    {
        return $this->sendCode($request, PasswordRecoveryService::CHANNEL_CALL);
    }

    public function showCodeForm(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get(self::CODE_EMAIL_KEY);
        if (! is_string($email)) {
            return redirect()->route('password.request');
        }

        return view('auth.recuperar-codigo', [
            'email' => $email,
            'channel' => $request->session()->get(self::CODE_CHANNEL_KEY, PasswordRecoveryService::CHANNEL_SMS),
            'minutes' => $this->recovery->codeTtlMinutes(),
        ]);
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $email = $request->session()->get(self::CODE_EMAIL_KEY);
        if (! is_string($email)) {
            return redirect()->route('password.request');
        }

        $validated = $request->validate(
            ['codigo' => ['required', 'digits:6']],
            ['codigo.required' => 'Escribe el código que recibiste.', 'codigo.digits' => 'El código tiene 6 dígitos.'],
        );

        $user = $this->recovery->findRecoverableUser($email);
        $result = $user === null
            ? PasswordRecoveryService::EXPIRED
            : $this->recovery->verifyCode($user, $validated['codigo']);

        if ($result !== PasswordRecoveryService::VERIFIED) {
            $this->audit->record('Código de recuperación rechazado', ['correo' => $email, 'motivo' => $result], 'warning');
        }

        if ($result === PasswordRecoveryService::VERIFIED) {
            $request->session()->forget([self::CODE_EMAIL_KEY, self::CODE_CHANNEL_KEY]);

            return $this->redirectToNewPassword($user);
        }

        return back()->withErrors(['codigo' => $result === PasswordRecoveryService::INVALID
            ? 'El código no es correcto. Revísalo e inténtalo de nuevo.'
            : 'El código venció o se agotaron los intentos. Solicita uno nuevo.']);
    }

    /**
     * Envía el código por SMS o llamada. La respuesta es la misma exista o no la cuenta, salvo si el proveedor falla.
     */
    private function sendCode(Request $request, string $channel): RedirectResponse
    {
        $email = $this->validatedEmail($request);
        $user = $this->recovery->findRecoverableUser($email);
        $isCall = $channel === PasswordRecoveryService::CHANNEL_CALL;
        $this->audit->record('Recuperación de contraseña solicitada', ['metodo' => $channel, 'correo' => $email]);

        if ($user !== null) {
            try {
                $this->recovery->sendCode($user, $channel);
            } catch (SmsDeliveryException|VoiceDeliveryException $exception) {
                Log::error('No se pudo enviar el código de recuperación.', ['usuario' => $user->getKey(), 'canal' => $channel, 'error' => $exception->getMessage()]);

                return back()
                    ->withInput(['email' => $email, 'metodo' => $channel])
                    ->withErrors(['email' => $isCall
                        ? 'No pudimos realizar la llamada en este momento. Intenta con otro método.'
                        : 'No pudimos enviar el SMS en este momento. Intenta con otro método.']);
            }
        }

        $request->session()->put(self::CODE_EMAIL_KEY, $email);
        $request->session()->put(self::CODE_CHANNEL_KEY, $channel);

        return redirect()->route('password.code.form')->with('status', $isCall
            ? 'Si la cuenta tiene un celular registrado, en unos segundos recibirás una llamada que te dictará un código de 6 dígitos.'
            : 'Si la cuenta tiene un celular registrado, te enviamos un código de 6 dígitos por SMS.');
    }

    public function startSecurityQuestion(Request $request): RedirectResponse
    {
        $email = $this->validatedEmail($request);
        $user = $this->recovery->findRecoverableUser($email);

        if ($user === null || ! $user->hasSecurityQuestion()) {
            return back()
                ->withInput(['email' => $email, 'metodo' => 'pregunta'])
                ->withErrors(['email' => 'No es posible usar la pregunta secreta con ese correo. Prueba con el correo electrónico o el SMS.']);
        }

        $request->session()->put(self::QUESTION_SESSION_KEY, $email);

        return redirect()->route('password.question.form');
    }

    public function showSecurityQuestion(Request $request): View|RedirectResponse
    {
        $user = $this->userFromSession($request, self::QUESTION_SESSION_KEY);
        if ($user === null || ! $user->hasSecurityQuestion()) {
            return redirect()->route('password.request');
        }

        return view('auth.recuperar-pregunta', ['question' => $user->pregunta_secreta]);
    }

    public function answerSecurityQuestion(Request $request): RedirectResponse
    {
        $user = $this->userFromSession($request, self::QUESTION_SESSION_KEY);
        if ($user === null || ! $user->hasSecurityQuestion()) {
            return redirect()->route('password.request');
        }

        $validated = $request->validate(
            ['respuesta' => ['required', 'string', 'max:150']],
            ['respuesta.required' => 'Escribe tu respuesta.'],
        );

        $result = $this->recovery->verifySecurityAnswer($user, $validated['respuesta']);

        if ($result === PasswordRecoveryService::VERIFIED) {
            $request->session()->forget(self::QUESTION_SESSION_KEY);

            return $this->redirectToNewPassword($user);
        }

        if ($result !== PasswordRecoveryService::VERIFIED) {
            $this->audit->record('Respuesta secreta incorrecta', ['usuario' => $user->getKey(), 'motivo' => $result], 'warning');
        }

        if ($result === PasswordRecoveryService::LOCKED) {
            $minutes = max(1, (int) ceil($this->recovery->answerLockoutSeconds($user) / 60));

            return back()->withErrors(['respuesta' => "Demasiadas respuestas incorrectas. Espera {$minutes} minuto(s) o recupera tu cuenta por correo o SMS."]);
        }

        return back()->withErrors(['respuesta' => 'La respuesta no coincide. Revisa la ortografía; no importan mayúsculas ni acentos.']);
    }

    private function validatedEmail(Request $request): string
    {
        $validated = $request->validate(['email' => ['required', 'string', 'email', 'max:255']], self::EMAIL_MESSAGES);

        return Str::lower(trim($validated['email']));
    }

    private function userFromSession(Request $request, string $key): ?User
    {
        $email = $request->session()->get($key);

        return is_string($email) ? $this->recovery->findRecoverableUser($email) : null;
    }

    private function redirectToNewPassword(User $user): RedirectResponse
    {
        return redirect()->route('password.reset', [
            'token' => $this->recovery->issueResetToken($user),
            'email' => $user->email,
        ]);
    }
}
