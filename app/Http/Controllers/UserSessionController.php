<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Auth\SecurityAuditLog;
use App\Services\Auth\UserSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * «Mis sesiones»: el usuario ve en qué dispositivos tiene la cuenta abierta y puede cerrar los que no reconozca.
 */
class UserSessionController extends Controller
{
    public function __construct(private UserSessionService $sessions, private SecurityAuditLog $audit) {}

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('sesiones.index', [
            'sessions' => $this->sessions->active($user, $request->session()->getId()),
        ]);
    }

    public function destroy(Request $request, string $reference): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (hash_equals($this->sessions->reference($request->session()->getId()), $reference)) {
            return back()->with('error', 'Para cerrar la sesión de este dispositivo usa «Salir».');
        }

        return $this->sessions->close($user, $reference)
            ? back()->with('success', 'La sesión se cerró en ese dispositivo.')
            : back()->with('error', 'Esa sesión ya no está activa.');
    }

    public function destroyOthers(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $closed = $this->sessions->closeAll($user, $request->session()->getId());
        $this->audit->record('El usuario cerró sus sesiones en otros dispositivos', ['usuario' => $user->getKey(), 'cerradas' => $closed]);

        return back()->with('success', match ($closed) {
            0 => 'No había otras sesiones abiertas.',
            1 => 'Se cerró la sesión del otro dispositivo.',
            default => "Se cerraron las sesiones de {$closed} dispositivos.",
        });
    }
}
