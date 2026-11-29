<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Auth\UserSessionService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Formulario final de las tres vías de recuperación: valida el token de un solo uso y guarda la contraseña nueva.
 */
class NewPasswordController extends Controller
{
    public function create(Request $request, string $token): View
    {
        return view('auth.nueva-contrasena', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function store(Request $request, UserSessionService $sessions): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], [
            'password.required' => 'Escribe tu contraseña nueva.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $status = Password::reset(
            [
                'email' => Str::lower(trim($validated['email'])),
                'activo' => true,
                'password' => $validated['password'],
                'token' => $validated['token'],
            ],
            function (User $user, string $password) use ($sessions): void {
                $user->password = $password;
                $user->setRememberToken(Str::random(60));
                $user->save();

                // Si alguien más tenía la cuenta abierta (por ejemplo, con la contraseña anterior), queda fuera.
                $sessions->closeAll($user);

                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PasswordReset) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['token' => 'El enlace o la verificación ya no es válido o venció. Solicita uno nuevo desde «¿Olvidaste tu contraseña?».']);
        }

        return redirect()->route('login')
            ->with('success', 'Tu contraseña se actualizó y se cerraron tus sesiones en otros dispositivos. Ya puedes iniciar sesión con la nueva.');
    }
}
