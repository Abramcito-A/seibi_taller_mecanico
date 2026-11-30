<?php

use App\Models\Role;
use App\Models\User;
use App\Notifications\CodigoDeAcceso;
use App\Services\Auth\TwoFactorService;
use App\Services\Sms\SmsSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Psr\Log\LoggerInterface;

uses(RefreshDatabase::class);

function twoFactorUser(array $attributes = []): User
{
    $role = Role::query()->firstOrCreate(['nombre' => 'recepcionista'], ['descripcion' => 'Rol para pruebas de MFA.']);

    return User::factory()->create(array_merge(['id_rol' => $role->id_rol, 'telefono' => '871 123 4567'], $attributes));
}

/**
 * Contraseña correcta: devuelve el código que se envió al correo para el segundo paso.
 */
function passwordStep(User $user): string
{
    Notification::fake();

    test()->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('login.two-factor'));

    $code = null;
    Notification::assertSentTo($user, CodigoDeAcceso::class, function (CodigoDeAcceso $notification) use (&$code): bool {
        $code = $notification->code;

        return true;
    });

    return $code;
}

function capturingSmsSender(): object
{
    $fake = new class implements SmsSender
    {
        /** @var list<string> */
        public array $messages = [];

        public function send(string $recipient, string $message): void
        {
            $this->messages[] = $message;
        }
    };
    app()->instance(SmsSender::class, $fake);

    return $fake;
}

test('a correct password alone does not open the session and sends a code to the email', function () {
    $user = twoFactorUser();

    passwordStep($user);

    $this->assertGuest();
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('login.two-factor'))
        ->assertOk()
        ->assertSee('Verifica que eres tú')
        ->assertSee($user->maskedEmail());
});

test('the right code opens the session with a new session id', function () {
    $user = twoFactorUser();
    $code = passwordStep($user);
    $pendingSessionId = session()->getId();

    $this->post(route('login.two-factor.verify'), ['codigo' => $code])
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    expect(session()->getId())->not->toBe($pendingSessionId)
        ->and(session()->has('two_factor.user_id'))->toBeFalse();
});

test('a wrong code is rejected and five failures invalidate the code', function () {
    $user = twoFactorUser();
    $code = passwordStep($user);
    $wrongCode = $code === '000000' ? '111111' : '000000';

    $this->from(route('login.two-factor'))
        ->post(route('login.two-factor.verify'), ['codigo' => $wrongCode])
        ->assertSessionHasErrors(['codigo' => 'El código no es correcto. Revísalo e inténtalo de nuevo.']);

    foreach (range(2, 5) as $attempt) {
        $this->post(route('login.two-factor.verify'), ['codigo' => $wrongCode]);
    }

    $this->from(route('login.two-factor'))
        ->post(route('login.two-factor.verify'), ['codigo' => $code])
        ->assertSessionHasErrors(['codigo' => 'El código venció o se agotaron los intentos. Pide uno nuevo.']);

    $this->assertGuest();
});

test('the pending verification expires after ten minutes and the login must start again', function () {
    $user = twoFactorUser();
    $code = passwordStep($user);

    $this->travel(11)->minutes();

    $this->post(route('login.two-factor.verify'), ['codigo' => $code])
        ->assertRedirect(route('login'))
        ->assertSessionHas('error', 'Tu verificación venció. Inicia sesión de nuevo.');

    $this->assertGuest();
});

test('the challenge cannot be completed without a correct password first', function () {
    $this->get(route('login.two-factor'))->assertRedirect(route('login'));
    $this->post(route('login.two-factor.verify'), ['codigo' => '123456'])->assertRedirect(route('login'));

    $this->assertGuest();
});

test('an account deactivated between both steps cannot finish signing in', function () {
    $user = twoFactorUser();
    $code = passwordStep($user);
    $user->forceFill(['activo' => false])->save();

    $this->post(route('login.two-factor.verify'), ['codigo' => $code])->assertRedirect(route('login'));

    $this->assertGuest();
});

test('the code can be requested again by SMS for accounts with a phone', function () {
    $sms = capturingSmsSender();
    $user = twoFactorUser();
    passwordStep($user);

    $this->post(route('login.two-factor.resend'), ['canal' => 'sms'])
        ->assertRedirect(route('login.two-factor'))
        ->assertSessionHas('status', 'Te enviamos un código nuevo por SMS.');

    $this->get(route('login.two-factor'))->assertSee($user->maskedPhone());

    preg_match('/\b(\d{6})\b/', $sms->messages[0], $matches);
    $this->post(route('login.two-factor.verify'), ['codigo' => $matches[1]])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('accounts without a phone cannot ask for the code by SMS', function () {
    $sms = capturingSmsSender();
    $user = twoFactorUser(['telefono' => null]);
    passwordStep($user);

    $this->from(route('login.two-factor'))
        ->post(route('login.two-factor.resend'), ['canal' => 'sms'])
        ->assertSessionHasErrors('canal');

    expect($sms->messages)->toBeEmpty();
});

test('with MFA disabled a correct password signs in directly', function () {
    config(['seibi.mfa.enabled' => false]);
    Notification::fake();
    $user = twoFactorUser();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    Notification::assertNothingSent();
});

test('in local development the code is logged only when the mail guard would block that recipient', function (string $recipient, bool $logged) {
    $this->app['env'] = 'local';
    config([
        'mail.default' => 'smtp',
        'mail.from.address' => 'taller@seibi.test',
        'seibi.mail.local_test.recipient' => 'pruebas@seibi.test',
    ]);
    Log::spy();
    Notification::fake();
    $user = twoFactorUser(['email' => $recipient]);

    app(TwoFactorService::class)->send($user, TwoFactorService::CHANNEL_EMAIL);

    $code = null;
    Notification::assertSentTo($user, CodigoDeAcceso::class, function (CodigoDeAcceso $notification) use (&$code): bool {
        $code = $notification->code;

        return true;
    });

    $logged
        ? Log::shouldHaveReceived('warning')->withArgs(fn (string $message, array $context) => $context['codigo'] === $code)->once()
        : Log::shouldNotHaveReceived('warning');
})->with([
    'destinatario bloqueado por el guardia' => ['otra.persona@seibi.test', true],
    'destinatario de pruebas permitido' => ['pruebas@seibi.test', false],
]);

test('outside local development the code is never written to the log', function () {
    config(['mail.default' => 'smtp', 'seibi.mail.local_test.recipient' => 'pruebas@seibi.test']);
    Log::spy();
    Log::shouldReceive('channel')->with('security')->andReturn(Mockery::spy(LoggerInterface::class));

    passwordStep(twoFactorUser(['email' => 'otra.persona@seibi.test']));

    Log::shouldNotHaveReceived('warning');
});
