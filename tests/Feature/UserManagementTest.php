<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function managedRole(string $name): Role
{
    return Role::query()->firstOrCreate(['nombre' => $name], ['descripcion' => 'Rol para pruebas de usuarios.']);
}

function managedUserPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Nuevo Mecánico',
        'email' => 'nuevo@seibi.test',
        'telefono' => '(871) 555-12-34',
        'password' => 'Contrasena-Inicial-2026!',
        'id_rol' => managedRole('mecanico')->id_rol,
        'activo' => '1',
    ], $overrides);
}

test('the administrator creates a user with a phone and the user still has to choose a security question', function () {
    $this->actingAs(User::factory()->create(['id_rol' => managedRole('administrador')->id_rol]));

    $this->post(route('usuarios.store'), managedUserPayload())
        ->assertRedirect(route('usuarios.index'));

    $user = User::query()->where('email', 'nuevo@seibi.test')->sole();

    expect($user->telefono)->toBe('(871) 555-12-34')
        ->and($user->smsRecipient())->toBe('528715551234')
        ->and($user->hasSecurityQuestion())->toBeFalse();
});

test('creating or editing a user requires a valid phone', function (string $telefono, string $message) {
    $this->actingAs(User::factory()->create(['id_rol' => managedRole('administrador')->id_rol]));
    $existing = User::factory()->create(['id_rol' => managedRole('mecanico')->id_rol]);

    $this->post(route('usuarios.store'), managedUserPayload(['telefono' => $telefono]))
        ->assertSessionHasErrors(['telefono' => $message]);
    $this->patch(route('usuarios.update', $existing), managedUserPayload(['email' => $existing->email, 'telefono' => $telefono]))
        ->assertSessionHasErrors(['telefono' => $message]);

    expect(User::query()->where('email', 'nuevo@seibi.test')->exists())->toBeFalse();
})->with([
    'vacío' => ['', 'Captura el celular: se usa para enviar el código de recuperación por SMS.'],
    'con letras' => ['871-abc-1234', 'Escribe un celular válido de al menos 10 dígitos; puede llevar espacios, guiones o paréntesis.'],
]);

test('creating or editing a user rejects a password outside the password policy', function () {
    $this->actingAs(User::factory()->create(['id_rol' => managedRole('administrador')->id_rol]));
    $existing = User::factory()->create(['id_rol' => managedRole('mecanico')->id_rol]);
    $previousHash = $existing->password;

    $this->post(route('usuarios.store'), managedUserPayload(['password' => 'contrasena']))
        ->assertSessionHasErrors(['password' => 'El campo contraseña debe tener al menos 12 caracteres.']);
    $this->patch(route('usuarios.update', $existing), managedUserPayload(['email' => $existing->email, 'password' => 'contrasenalarga2026']))
        ->assertSessionHasErrors(['password' => 'El campo contraseña debe contener al menos un símbolo.']);

    expect(User::query()->where('email', 'nuevo@seibi.test')->exists())->toBeFalse()
        ->and($existing->fresh()->password)->toBe($previousHash);
});

test('only the administrator can create users', function () {
    $this->actingAs(User::factory()->create(['id_rol' => managedRole('recepcionista')->id_rol]));

    $this->post(route('usuarios.store'), managedUserPayload())->assertForbidden();

    expect(User::query()->where('email', 'nuevo@seibi.test')->exists())->toBeFalse();
});

test('the administrator can reactivate the security question and the user must choose it again', function () {
    $this->actingAs(User::factory()->create(['id_rol' => managedRole('administrador')->id_rol]));
    $user = User::factory()->create(['id_rol' => managedRole('mecanico')->id_rol]);

    $this->patch(route('usuarios.update', $user), managedUserPayload(['email' => $user->email, 'reiniciar_pregunta' => '1']))
        ->assertRedirect(route('usuarios.index'));

    expect($user->fresh()->hasSecurityQuestion())->toBeFalse();

    $this->actingAs($user->fresh());
    $this->get(route('dashboard'))->assertRedirect(route('security-question.edit'));
    $this->get(route('security-question.edit'))->assertOk();
    $this->put(route('security-question.update'), [
        'pregunta_secreta' => User::SECURITY_QUESTIONS[4],
        'respuesta_secreta' => 'Ramón',
        'respuesta_secreta_confirmation' => 'Ramón',
    ])->assertRedirect(route('dashboard'));

    expect($user->fresh()->securityAnswerMatches('ramon'))->toBeTrue();
});

test('editing a user without asking for a new question keeps the current one', function () {
    $this->actingAs(User::factory()->create(['id_rol' => managedRole('administrador')->id_rol]));
    $user = User::factory()->create(['id_rol' => managedRole('mecanico')->id_rol]);

    $this->patch(route('usuarios.update', $user), managedUserPayload(['email' => $user->email]))
        ->assertRedirect(route('usuarios.index'));

    expect($user->fresh()->securityAnswerMatches('firulais'))->toBeTrue();
});

test('on first access the user is sent to choose a security question before using the system', function () {
    $user = User::factory()->withoutSecurityQuestion()->create(['id_rol' => managedRole('mecanico')->id_rol]);
    $this->actingAs($user);

    $this->get(route('dashboard'))
        ->assertRedirect(route('security-question.edit'))
        ->assertSessionHas('info');

    $this->get(route('security-question.edit'))->assertOk()->assertSee(User::SECURITY_QUESTIONS[2]);

    $this->put(route('security-question.update'), [
        'pregunta_secreta' => User::SECURITY_QUESTIONS[2],
        'respuesta_secreta' => 'Tsuru',
        'respuesta_secreta_confirmation' => 'Tsuru',
    ])->assertRedirect(route('dashboard'));

    $user->refresh();
    expect($user->pregunta_secreta)->toBe(User::SECURITY_QUESTIONS[2])
        ->and($user->respuesta_secreta)->not->toBe('Tsuru')
        ->and($user->securityAnswerMatches(' tsuru '))->toBeTrue();

    $this->get(route('dashboard'))->assertOk();
});

test('the security question must come from the list and the answer must be confirmed', function () {
    $this->actingAs(User::factory()->withoutSecurityQuestion()->create(['id_rol' => managedRole('mecanico')->id_rol]));

    $this->put(route('security-question.update'), [
        'pregunta_secreta' => '¿Pregunta inventada?',
        'respuesta_secreta' => 'Tsuru',
        'respuesta_secreta_confirmation' => 'Otra',
    ])->assertSessionHasErrors([
        'pregunta_secreta' => 'Elige una de las preguntas de la lista.',
        'respuesta_secreta' => 'Las respuestas no coinciden.',
    ]);
});

test('a user with a configured security question can neither open nor change it', function () {
    $user = User::factory()->create(['id_rol' => managedRole('mecanico')->id_rol]);
    $this->actingAs($user);

    $this->get(route('security-question.edit'))->assertRedirect(route('dashboard'));
    $this->put(route('security-question.update'), [
        'pregunta_secreta' => User::SECURITY_QUESTIONS[3],
        'respuesta_secreta' => 'Benito Juárez',
        'respuesta_secreta_confirmation' => 'Benito Juárez',
    ])->assertRedirect(route('dashboard'));

    $user->refresh();
    expect($user->pregunta_secreta)->toBe(User::SECURITY_QUESTIONS[0])
        ->and($user->securityAnswerMatches('firulais'))->toBeTrue();
});
