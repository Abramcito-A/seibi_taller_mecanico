<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Psr\Log\LoggerInterface;

uses(RefreshDatabase::class);

/**
 * Sustituye el canal «security» por un espía para revisar qué se registra.
 */
function spySecurityChannel(): LoggerInterface
{
    $security = Mockery::spy(LoggerInterface::class);
    Log::spy();
    Log::shouldReceive('channel')->with('security')->andReturn($security);

    return $security;
}

test('a rejected password is recorded with the attempted email but never the password', function () {
    $security = spySecurityChannel();
    $user = User::factory()->create(['email' => 'personal@seibi.test']);

    $this->from(route('login'))->post(route('login.store'), ['email' => 'PERSONAL@seibi.test', 'password' => 'contrasena-equivocada']);

    $security->shouldHaveReceived('log')->with(
        'warning',
        'Inicio de sesión rechazado: correo o contraseña no válidos',
        Mockery::on(fn (array $context) => $context['correo'] === 'personal@seibi.test'
            && array_key_exists('ip', $context)
            && ! in_array('contrasena-equivocada', $context, true)),
    )->once();
});

test('a completed sign in with the second factor is recorded for the user', function () {
    $security = spySecurityChannel();
    $user = User::factory()->create();

    signInWithTwoFactor($this, $user)->assertRedirect(route('dashboard'));

    $security->shouldHaveReceived('log')->with('info', 'Contraseña correcta; se envió el código de verificación', Mockery::on(fn (array $context) => $context['usuario'] === $user->id))->once();
    $security->shouldHaveReceived('log')->with('info', 'Inicio de sesión completado', Mockery::on(fn (array $context) => $context['usuario'] === $user->id))->once();
});

test('a rejected verification code is recorded as a warning', function () {
    $security = spySecurityChannel();
    $user = User::factory()->create();
    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);

    $this->post(route('login.two-factor.verify'), ['codigo' => '000000']);
    $this->post(route('login.two-factor.verify'), ['codigo' => '111111']);

    $security->shouldHaveReceived('log')->with('warning', 'Código de verificación rechazado', Mockery::on(fn (array $context) => $context['usuario'] === $user->id))->atLeast()->once();
});
