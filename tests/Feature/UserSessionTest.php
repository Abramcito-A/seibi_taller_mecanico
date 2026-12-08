<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

const CHROME_WINDOWS = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36';
const SAFARI_IPHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.1 Mobile/15E148 Safari/604.1';
const FIREFOX_LINUX = 'Mozilla/5.0 (X11; Linux x86_64; rv:133.0) Gecko/20100101 Firefox/133.0';

function sessionUser(string $role = 'mecanico', array $attributes = []): User
{
    $roleModel = Role::query()->firstOrCreate(['nombre' => $role], ['descripcion' => 'Rol para pruebas de sesiones.']);

    return User::factory()->create(array_merge(['id_rol' => $roleModel->id_rol], $attributes));
}

/**
 * Sesión abierta en la tabla «sessions», como la que deja un inicio de sesión en otro dispositivo.
 */
function openSession(User $user, string $userAgent, int $minutesAgo = 1, ?string $id = null): string
{
    $id ??= Str::random(40);

    DB::table('sessions')->insert([
        'id' => $id,
        'user_id' => $user->getKey(),
        'ip_address' => '189.203.10.'.random_int(1, 254),
        'user_agent' => $userAgent,
        'payload' => base64_encode(serialize([])),
        'last_activity' => now()->subMinutes($minutesAgo)->getTimestamp(),
    ]);

    return $id;
}

function sessionExists(string $id): bool
{
    return DB::table('sessions')->where('id', $id)->exists();
}

test('a user sees only their own active sessions without exposing session ids', function () {
    $user = sessionUser();
    $chrome = openSession($user, CHROME_WINDOWS);
    openSession($user, SAFARI_IPHONE, minutesAgo: 30);
    openSession($user, FIREFOX_LINUX, minutesAgo: (int) config('session.lifetime') + 5);
    openSession(sessionUser('recepcionista'), FIREFOX_LINUX);

    $this->actingAs($user)
        ->get(route('sesiones.index'))
        ->assertOk()
        ->assertSeeInOrder(['Chrome en Windows', 'Safari en iPhone'])
        ->assertDontSee('Firefox en Linux')
        ->assertDontSee($chrome)
        ->assertSee('Cerrar las demás sesiones');
});

test('a user can close one of their other sessions but not someone else’s', function () {
    $user = sessionUser();
    $phone = openSession($user, SAFARI_IPHONE);
    $foreign = openSession(sessionUser('recepcionista'), CHROME_WINDOWS);
    $this->actingAs($user);

    $this->from(route('sesiones.index'))
        ->delete(route('sesiones.destroy', hash('sha256', $phone)))
        ->assertRedirect(route('sesiones.index'))
        ->assertSessionHas('success', 'La sesión se cerró en ese dispositivo.');

    $this->from(route('sesiones.index'))
        ->delete(route('sesiones.destroy', hash('sha256', $foreign)))
        ->assertSessionHas('error', 'Esa sesión ya no está activa.');

    expect(sessionExists($phone))->toBeFalse()
        ->and(sessionExists($foreign))->toBeTrue();
});

test('closing the other sessions keeps the one of the current device', function () {
    $user = sessionUser();
    $current = openSession($user, CHROME_WINDOWS);
    $phone = openSession($user, SAFARI_IPHONE);
    $laptop = openSession($user, FIREFOX_LINUX);

    $this->actingAs($user)
        ->withCookie(config('session.cookie'), $current)
        ->from(route('sesiones.index'))
        ->delete(route('sesiones.destroy-others'))
        ->assertSessionHas('success', 'Se cerraron las sesiones de 2 dispositivos.');

    expect(sessionExists($current))->toBeTrue()
        ->and(sessionExists($phone))->toBeFalse()
        ->and(sessionExists($laptop))->toBeFalse();
});

test('the current device cannot be closed from the session list', function () {
    $user = sessionUser();
    $current = openSession($user, CHROME_WINDOWS);

    $this->actingAs($user)
        ->withCookie(config('session.cookie'), $current)
        ->from(route('sesiones.index'))
        ->delete(route('sesiones.destroy', hash('sha256', $current)))
        ->assertSessionHas('error', 'Para cerrar la sesión de este dispositivo usa «Salir».');

    expect(sessionExists($current))->toBeTrue();
});

test('recovering the password closes every open session of the account', function () {
    $user = sessionUser();
    $phone = openSession($user, SAFARI_IPHONE);
    $other = openSession(sessionUser('recepcionista'), CHROME_WINDOWS);

    $this->post(route('password.update'), [
        'token' => Password::broker()->createToken($user),
        'email' => $user->email,
        'password' => 'Contrasena-Nueva-2026!',
        'password_confirmation' => 'Contrasena-Nueva-2026!',
    ])->assertRedirect(route('login'));

    expect(sessionExists($phone))->toBeFalse()
        ->and(sessionExists($other))->toBeTrue();
});

test('the administrator changing a password or deactivating an account closes its sessions', function (array $changes) {
    $this->actingAs(sessionUser('administrador'));
    $user = sessionUser();
    $phone = openSession($user, SAFARI_IPHONE);

    $this->patch(route('usuarios.update', $user), array_merge([
        'name' => $user->name,
        'email' => $user->email,
        'telefono' => $user->telefono,
        'id_rol' => $user->id_rol,
        'activo' => '1',
    ], $changes))->assertRedirect(route('usuarios.index'));

    expect(sessionExists($phone))->toBeFalse();
})->with([
    'contraseña nueva' => [['password' => 'Contrasena-Nueva-2026!']],
    'cuenta desactivada' => [['activo' => '0']],
]);

test('editing a user without changing the password keeps their sessions open', function () {
    $this->actingAs(sessionUser('administrador'));
    $user = sessionUser();
    $phone = openSession($user, SAFARI_IPHONE);

    $this->patch(route('usuarios.update', $user), [
        'name' => 'Nombre corregido',
        'email' => $user->email,
        'telefono' => $user->telefono,
        'id_rol' => $user->id_rol,
        'activo' => '1',
    ])->assertRedirect(route('usuarios.index'));

    expect(sessionExists($phone))->toBeTrue();
});

test('deactivating a user from the list closes their sessions', function () {
    $this->actingAs(sessionUser('administrador'));
    $user = sessionUser();
    $phone = openSession($user, SAFARI_IPHONE);

    $this->patch(route('usuarios.toggle-active', $user))->assertSessionHas('success', 'Usuario desactivado y sus sesiones cerradas.');

    expect(sessionExists($phone))->toBeFalse();
});

test('the administrator can close all sessions of a user and keeps their own when closing their own', function () {
    $admin = sessionUser('administrador');
    $adminCurrent = openSession($admin, CHROME_WINDOWS);
    $adminPhone = openSession($admin, SAFARI_IPHONE);
    $user = sessionUser();
    $userLaptop = openSession($user, FIREFOX_LINUX);
    $userPhone = openSession($user, SAFARI_IPHONE);

    $this->actingAs($admin)
        ->get(route('usuarios.edit', $user))
        ->assertOk()
        ->assertSee('Tiene la cuenta abierta en 2 dispositivos.');

    $this->from(route('usuarios.edit', $user))
        ->delete(route('usuarios.close-sessions', $user))
        ->assertSessionHas('success', "Se cerraron 2 sesiones de {$user->name}.");

    $this->withCookie(config('session.cookie'), $adminCurrent)
        ->delete(route('usuarios.close-sessions', $admin));

    expect(sessionExists($userLaptop))->toBeFalse()
        ->and(sessionExists($userPhone))->toBeFalse()
        ->and(sessionExists($adminPhone))->toBeFalse()
        ->and(sessionExists($adminCurrent))->toBeTrue();
});

test('only the administrator can close the sessions of another user', function () {
    $user = sessionUser();
    $phone = openSession($user, SAFARI_IPHONE);

    $this->actingAs(sessionUser('recepcionista'))
        ->delete(route('usuarios.close-sessions', $user))
        ->assertForbidden();

    expect(sessionExists($phone))->toBeTrue();
});

test('the create user form starts without a preselected role', function () {
    $this->actingAs(sessionUser('administrador'))
        ->get(route('usuarios.create'))
        ->assertOk()
        ->assertSee('<option value="" disabled selected>Selecciona un rol</option>', false);
});
