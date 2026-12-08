<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\Auth\SecurityAuditLog;
use App\Services\Auth\UserSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    private const VALIDATION_MESSAGES = [
        'telefono.required' => 'Captura el celular: se usa para enviar el código de recuperación por SMS.',
        'telefono.regex' => 'Escribe un celular válido de al menos 10 dígitos; puede llevar espacios, guiones o paréntesis.',
    ];

    public function __construct(private UserSessionService $sessions) {}

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $users = User::query()
            ->with('role')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('usuarios.index', ['users' => $users, 'search' => $search]);
    }

    public function create(): View
    {
        return view('usuarios.create', ['roles' => $this->availableRoles()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'telefono' => ['required', 'string', 'max:20', 'regex:'.User::PHONE_PATTERN],
            'password' => ['required', 'string', Password::defaults()],
            'id_rol' => ['required', 'integer', Rule::exists('roles', 'id_rol')->whereIn('nombre', ['administrador', 'mecanico', 'recepcionista'])],
            'activo' => ['nullable', 'boolean'],
        ], self::VALIDATION_MESSAGES);

        $user = new User;
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->telefono = trim($validated['telefono']);
        $user->password = $validated['password'];
        $user->id_rol = $validated['id_rol'];
        $user->activo = $request->boolean('activo', true);
        $user->save();

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $usuario): View
    {
        $usuario->load('role');

        return view('usuarios.edit', [
            'usuario' => $usuario,
            'roles' => $this->availableRoles(),
            'activeSessions' => $this->sessions->activeCount($usuario),
        ]);
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario->getKey())],
            'telefono' => ['required', 'string', 'max:20', 'regex:'.User::PHONE_PATTERN],
            'password' => ['nullable', 'string', Password::defaults()],
            'id_rol' => ['required', 'integer', Rule::exists('roles', 'id_rol')->whereIn('nombre', ['administrador', 'mecanico', 'recepcionista'])],
            'activo' => ['required', 'boolean'],
            'reiniciar_pregunta' => ['nullable', 'boolean'],
        ], self::VALIDATION_MESSAGES);

        if ($usuario->is($request->user()) && ! $request->boolean('activo')) {
            return back()->withErrors(['activo' => 'No puedes desactivar tu propia cuenta administrativa.']);
        }

        $newRole = Role::query()->findOrFail($validated['id_rol']);
        if ($this->wouldRemoveLastActiveAdministrator($usuario, $newRole, $request->boolean('activo'))) {
            return back()->withErrors(['activo' => 'Debe existir al menos un administrador activo.']);
        }

        $usuario->name = $validated['name'];
        $usuario->email = $validated['email'];
        $usuario->telefono = trim($validated['telefono']);
        $usuario->id_rol = $validated['id_rol'];
        $usuario->activo = $request->boolean('activo');
        $passwordChanged = ! empty($validated['password']);
        if ($passwordChanged) {
            $usuario->password = $validated['password'];
        }
        if ($request->boolean('reiniciar_pregunta')) {
            $usuario->clearSecurityQuestion();
        }
        $usuario->save();

        // Una contraseña nueva o una cuenta desactivada no deben dejar sesiones abiertas en otros dispositivos.
        if ($passwordChanged || ! $usuario->activo) {
            $this->closeSessionsOf($request, $usuario);
        }

        return redirect()->route('usuarios.index')->with('success', $passwordChanged
            ? 'Usuario actualizado. Se cerraron sus sesiones abiertas: deberá entrar con la contraseña nueva.'
            : 'Usuario actualizado correctamente.');
    }

    public function toggleActive(Request $request, User $usuario): RedirectResponse
    {
        if ($usuario->is($request->user()) && $usuario->activo) {
            return back()->withErrors(['activo' => 'No puedes desactivar tu propia cuenta administrativa.']);
        }

        if (! $usuario->activo) {
            $usuario->activo = true;
            $usuario->save();

            return back()->with('success', 'Usuario activado.');
        }

        if ($this->isLastActiveAdministrator($usuario)) {
            return back()->withErrors(['activo' => 'Debe existir al menos un administrador activo.']);
        }

        $usuario->activo = false;
        $usuario->save();
        $this->closeSessionsOf($request, $usuario);

        return back()->with('success', 'Usuario desactivado y sus sesiones cerradas.');
    }

    /**
     * Cierra las sesiones de un usuario en todos sus dispositivos (si es el propio administrador, conserva la actual).
     */
    public function closeSessions(Request $request, User $usuario): RedirectResponse
    {
        $closed = $this->closeSessionsOf($request, $usuario);

        return back()->with('success', match ($closed) {
            0 => 'El usuario no tenía otras sesiones abiertas.',
            1 => "Se cerró 1 sesión de {$usuario->name}.",
            default => "Se cerraron {$closed} sesiones de {$usuario->name}.",
        });
    }

    private function closeSessionsOf(Request $request, User $usuario): int
    {
        $closed = $this->sessions->closeAll(
            $usuario,
            $usuario->is($request->user()) ? $request->session()->getId() : null,
        );

        app(SecurityAuditLog::class)->record('El administrador cerró las sesiones de un usuario', [
            'administrador' => $request->user()?->getKey(),
            'usuario' => $usuario->getKey(),
            'cerradas' => $closed,
        ]);

        return $closed;
    }

    private function availableRoles()
    {
        return Role::query()
            ->whereIn('nombre', ['administrador', 'mecanico', 'recepcionista'])
            ->orderBy('nombre')
            ->get();
    }

    private function wouldRemoveLastActiveAdministrator(User $usuario, Role $newRole, bool $newActive): bool
    {
        $usuario->loadMissing('role');
        if ($usuario->role?->nombre !== 'administrador' || $usuario->activo === false) {
            return false;
        }
        if ($newRole->nombre === 'administrador' && $newActive) {
            return false;
        }

        return $this->isLastActiveAdministrator($usuario);
    }

    private function isLastActiveAdministrator(User $usuario): bool
    {
        $usuario->loadMissing('role');
        if ($usuario->role?->nombre !== 'administrador' || ! $usuario->activo) {
            return false;
        }

        return ! User::query()
            ->where('activo', true)
            ->where('id', '!=', $usuario->getKey())
            ->whereHas('role', fn ($query) => $query->where('nombre', 'administrador'))
            ->exists();
    }
}
