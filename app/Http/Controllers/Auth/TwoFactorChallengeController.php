<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Auth\Concerns\RedirectsToIntendedPath;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Auth\OneTimeCodeService;
use App\Services\Auth\SecurityAuditLog;
use App\Services\Auth\TwoFactorService;
use App\Services\Sms\SmsDeliveryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Segundo paso del inicio de sesión: el usuario ya dio una contraseña correcta y debe capturar el código enviado a su
 * correo (o por SMS). Hasta entonces no está autenticado.
 */
class TwoFactorChallengeController extends Controller
{
    use RedirectsToIntendedPath;

    public const PENDING_USER_KEY = 'two_factor.user_id';

    public const PENDING_SINCE_KEY = 'two_factor.since';

    public const CHANNEL_KEY = 'two_factor.channel';

    public function __construct(private TwoFactorService $twoFactor, private SecurityAuditLog $audit) {}

    public function create(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);
        if ($user === null) {
            return $this->restartLogin($request);
        }

        $channel = $request->session()->get(self::CHANNEL_KEY, TwoFactorService::CHANNEL_EMAIL);

        return view('auth.verificar-acceso', [
            'channel' => $channel,
            'destination' => $channel === TwoFactorService::CHANNEL_SMS ? $user->maskedPhone() : $user->maskedEmail(),
            'channels' => $this->twoFactor->channelsFor($user),
            'minutes' => $this->twoFactor->codeTtlMinutes(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);
        if ($user === null) {
            return $this->restartLogin($request);
        }

        $validated = $request->validate(
            ['codigo' => ['required', 'digits:6']],
            ['codigo.required' => 'Escribe el código que recibiste.', 'codigo.digits' => 'El código tiene 6 dígitos.'],
        );

        $result = $this->twoFactor->verify($user, $validated['codigo']);

        if ($result !== OneTimeCodeService::VERIFIED) {
            $this->audit->record('Código de verificación rechazado', ['usuario' => $user->getKey(), 'motivo' => $result], 'warning');

            return back()->withErrors(['codigo' => $result === OneTimeCodeService::INVALID
                ? 'El código no es correcto. Revísalo e inténtalo de nuevo.'
                : 'El código venció o se agotaron los intentos. Pide uno nuevo.']);
        }

        $request->session()->forget([self::PENDING_USER_KEY, self::PENDING_SINCE_KEY, self::CHANNEL_KEY]);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->to($this->intendedPath($request));
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);
        if ($user === null) {
            return $this->restartLogin($request);
        }

        $validated = $request->validate([
            'canal' => ['required', Rule::in($this->twoFactor->channelsFor($user))],
        ]);

        try {
            $this->twoFactor->send($user, $validated['canal']);
        } catch (SmsDeliveryException $exception) {
            Log::error('No se pudo enviar el código de acceso por SMS.', ['usuario' => $user->getKey(), 'error' => $exception->getMessage()]);

            return back()->withErrors(['codigo' => 'No pudimos enviar el SMS en este momento. Pide el código por correo.']);
        }

        $request->session()->put(self::CHANNEL_KEY, $validated['canal']);

        return redirect()->route('login.two-factor')->with('status', $validated['canal'] === TwoFactorService::CHANNEL_SMS
            ? 'Te enviamos un código nuevo por SMS.'
            : 'Te enviamos un código nuevo a tu correo.');
    }

    /**
     * Usuario con contraseña ya verificada, mientras siga activo y no haya pasado el tiempo para capturar el código.
     */
    private function pendingUser(Request $request): ?User
    {
        $userId = $request->session()->get(self::PENDING_USER_KEY);
        $since = (int) $request->session()->get(self::PENDING_SINCE_KEY, 0);

        if ($userId === null || $since < now()->subMinutes((int) config('seibi.mfa.pending_minutes'))->getTimestamp()) {
            return null;
        }

        return User::query()->whereKey($userId)->where('activo', true)->first();
    }

    private function restartLogin(Request $request): RedirectResponse
    {
        $request->session()->forget([self::PENDING_USER_KEY, self::PENDING_SINCE_KEY, self::CHANNEL_KEY]);

        return redirect()->route('login')
            ->with('error', 'Tu verificación venció. Inicia sesión de nuevo.');
    }
}
