<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Auth\Concerns\RedirectsToIntendedPath;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Auth\SecurityAuditLog;
use App\Services\Auth\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    use RedirectsToIntendedPath;

    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    public function __construct(private TwoFactorService $twoFactor, private SecurityAuditLog $audit) {}

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Escribe tu correo electrónico.',
            'email.email' => 'Escribe un correo electrónico válido.',
            'password.required' => 'Escribe tu contraseña.',
        ]);

        $email = Str::lower(trim($validated['email']));
        $key = $this->throttleKey($email, $request->ip() ?? '');

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);
            $this->audit->record('Inicio de sesión bloqueado por exceso de intentos', ['correo' => $email], 'warning');

            return back()
                ->withErrors(['login' => "Demasiados intentos. Espera {$seconds} segundos antes de intentarlo de nuevo."])
                ->onlyInput('email');
        }

        $credentials = ['email' => $email, 'password' => $validated['password'], 'activo' => true];

        if (! Auth::validate($credentials)) {
            RateLimiter::hit($key, self::DECAY_SECONDS);
            $this->audit->record('Inicio de sesión rechazado: correo o contraseña no válidos', ['correo' => $email], 'warning');

            return back()
                ->withErrors(['login' => 'El correo o la contraseña no son válidos.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::getProvider()->retrieveByCredentials(['email' => $email, 'activo' => true]);

        if (! $this->twoFactor->isEnabled()) {
            Auth::login($user);

            return redirect()->to($this->intendedPath($request));
        }

        // Contraseña correcta: la sesión queda pendiente hasta capturar el código del segundo factor.
        $request->session()->put(TwoFactorChallengeController::PENDING_USER_KEY, $user->getKey());
        $request->session()->put(TwoFactorChallengeController::PENDING_SINCE_KEY, now()->getTimestamp());
        $this->twoFactor->send($user, TwoFactorService::CHANNEL_EMAIL);
        $request->session()->put(TwoFactorChallengeController::CHANNEL_KEY, TwoFactorService::CHANNEL_EMAIL);
        $this->audit->record('Contraseña correcta; se envió el código de verificación', ['usuario' => $user->getKey()]);

        return redirect()->route('login.two-factor');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function throttleKey(string $email, string $ipAddress): string
    {
        return 'login:'.hash('sha256', $email.'|'.$ipAddress);
    }
}
