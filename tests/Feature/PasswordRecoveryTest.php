<?php

use App\Models\Role;
use App\Models\User;
use App\Notifications\RestablecerContrasena;
use App\Services\Sms\BrevoSmsSender;
use App\Services\Sms\SmsDeliveryException;
use App\Services\Sms\SmsSender;
use App\Services\Voice\TwilioVoiceCaller;
use App\Services\Voice\VoiceCaller;
use App\Services\Voice\VoiceDeliveryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

/**
 * SMS de prueba: guarda cada mensaje para leer el código enviado; con $fails simula que el proveedor no responde.
 */
function fakeSmsSender(bool $fails = false): object
{
    $fake = new class($fails) implements SmsSender
    {
        /** @var list<array{recipient: string, message: string}> */
        public array $sent = [];

        public function __construct(private bool $fails) {}

        public function send(string $recipient, string $message): void
        {
            if ($this->fails) {
                throw new SmsDeliveryException('Proveedor no disponible.');
            }

            $this->sent[] = ['recipient' => $recipient, 'message' => $message];
        }

        public function lastCode(): string
        {
            preg_match('/\b(\d{6})\b/', end($this->sent)['message'], $matches);

            return $matches[1];
        }
    };

    app()->instance(SmsSender::class, $fake);

    return $fake;
}

function recoveryUser(array $attributes = []): User
{
    $role = Role::query()->firstOrCreate(['nombre' => 'mecanico'], ['descripcion' => 'Rol para pruebas de recuperación.']);

    return User::factory()->create(array_merge([
        'id_rol' => $role->id_rol,
        'email' => 'mecanico@seibi.test',
        'telefono' => '871 123 4567',
        'password' => 'contrasena-anterior',
    ], $attributes));
}

function resetTokenFromRedirect(string $location): array
{
    $path = parse_url($location, PHP_URL_PATH);
    parse_str((string) parse_url($location, PHP_URL_QUERY), $query);

    return ['token' => basename($path), 'email' => $query['email'] ?? null];
}

test('the login page links to password recovery and the recovery page offers the three methods', function () {
    $this->get(route('login'))->assertOk()->assertSee(route('password.request'));

    $this->get(route('password.request'))
        ->assertOk()
        ->assertSeeInOrder(['Correo electrónico', 'Mensaje SMS', 'Llamada telefónica', 'Pregunta secreta']);
});

test('an active user receives the reset link by email with a generic confirmation', function () {
    Notification::fake();
    $user = recoveryUser();

    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => '  MECANICO@seibi.test '])
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('status', 'Si el correo pertenece a una cuenta activa, te enviamos un enlace para crear una contraseña nueva. Revisa también la carpeta de spam.');

    Notification::assertSentTo($user, RestablecerContrasena::class, function (RestablecerContrasena $notification) use ($user) {
        $mail = $notification->toMail($user);

        return str_contains($mail->actionUrl, '/restablecer-contrasena/'.$notification->token)
            && str_contains($mail->actionUrl, 'email='.urlencode($user->email));
    });
});

test('unknown and inactive accounts get the same email confirmation without receiving anything', function (array $account) {
    Notification::fake();
    $email = $account['create'] ? recoveryUser(['activo' => false])->email : 'nadie@seibi.test';

    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => $email])
        ->assertSessionHas('status', 'Si el correo pertenece a una cuenta activa, te enviamos un enlace para crear una contraseña nueva. Revisa también la carpeta de spam.');

    Notification::assertNothingSent();
})->with([
    'cuenta inexistente' => [['create' => false]],
    'cuenta desactivada' => [['create' => true]],
]);

test('the emailed link lets the user set a new password once and sign in with it', function () {
    Notification::fake();
    $user = recoveryUser();
    $this->post(route('password.email'), ['email' => $user->email]);

    $token = null;
    Notification::assertSentTo($user, RestablecerContrasena::class, function (RestablecerContrasena $notification) use (&$token) {
        $token = $notification->token;

        return true;
    });

    $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->assertOk()
        ->assertSee($user->email);

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'Contrasena-Nueva-2026!',
        'password_confirmation' => 'Contrasena-Nueva-2026!',
    ])->assertRedirect(route('login'))
        ->assertSessionHas('success', 'Tu contraseña se actualizó y se cerraron tus sesiones en otros dispositivos. Ya puedes iniciar sesión con la nueva.');

    expect(Hash::check('Contrasena-Nueva-2026!', $user->fresh()->password))->toBeTrue();

    $this->from(route('password.reset', ['token' => $token]))
        ->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'Otra-Contrasena-2026!',
            'password_confirmation' => 'Otra-Contrasena-2026!',
        ])->assertSessionHasErrors('token');

    expect(Hash::check('Contrasena-Nueva-2026!', $user->fresh()->password))->toBeTrue();

    signInWithTwoFactor($this, $user, 'Contrasena-Nueva-2026!')->assertRedirect(route('dashboard'));
});

test('the new password must be confirmed', function () {
    $user = recoveryUser();

    $this->from(route('password.request'))
        ->post(route('password.update'), [
            'token' => 'cualquiera',
            'email' => $user->email,
            'password' => 'Contrasena-Nueva-2026!',
            'password_confirmation' => 'distinta',
        ])->assertSessionHasErrors(['password' => 'Las contraseñas no coinciden.']);
});

test('the new password must follow the password policy', function (string $password, string $message) {
    $user = recoveryUser();

    $this->from(route('password.request'))
        ->post(route('password.update'), [
            'token' => Password::broker()->createToken($user),
            'email' => $user->email,
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertSessionHasErrors(['password' => $message]);

    expect(Hash::check($password, $user->fresh()->password))->toBeFalse();
})->with([
    'menos de 12 caracteres' => ['Corta-2026!', 'El campo contraseña debe tener al menos 12 caracteres.'],
    'sin mayúsculas' => ['contrasena-larga-2026!', 'El campo contraseña debe contener al menos una mayúscula y una minúscula.'],
    'sin números' => ['Contrasena-Larga-Sin!', 'El campo contraseña debe contener al menos un número.'],
    'sin símbolos' => ['ContrasenaLarga2026', 'El campo contraseña debe contener al menos un símbolo.'],
]);

test('a correct SMS code sent to the registered phone leads to the new password form', function () {
    $sms = fakeSmsSender();
    $user = recoveryUser();

    $this->post(route('password.sms.send'), ['email' => $user->email])
        ->assertRedirect(route('password.code.form'))
        ->assertSessionHas('status', 'Si la cuenta tiene un celular registrado, te enviamos un código de 6 dígitos por SMS.');

    expect($sms->sent)->toHaveCount(1)
        ->and($sms->sent[0]['recipient'])->toBe('528711234567');

    $this->get(route('password.code.form'))->assertOk()->assertSee('Escribe el código');

    $response = $this->post(route('password.code.verify'), ['codigo' => $sms->lastCode()]);
    $reset = resetTokenFromRedirect($response->headers->get('Location'));

    expect($reset['email'])->toBe($user->email);

    $this->post(route('password.update'), [
        'token' => $reset['token'],
        'email' => $user->email,
        'password' => 'Contrasena-Sms-2026!',
        'password_confirmation' => 'Contrasena-Sms-2026!',
    ])->assertRedirect(route('login'));

    expect(Hash::check('Contrasena-Sms-2026!', $user->fresh()->password))->toBeTrue();
});

test('a wrong SMS code is rejected and the code is invalidated after five failed attempts', function () {
    $sms = fakeSmsSender();
    $user = recoveryUser();
    $this->post(route('password.sms.send'), ['email' => $user->email]);
    $code = $sms->lastCode();
    $wrongCode = $code === '000000' ? '111111' : '000000';

    $this->from(route('password.code.form'))
        ->post(route('password.code.verify'), ['codigo' => $wrongCode])
        ->assertSessionHasErrors(['codigo' => 'El código no es correcto. Revísalo e inténtalo de nuevo.']);

    foreach (range(2, 5) as $attempt) {
        $this->post(route('password.code.verify'), ['codigo' => $wrongCode]);
    }

    $this->from(route('password.code.form'))
        ->post(route('password.code.verify'), ['codigo' => $code])
        ->assertSessionHasErrors(['codigo' => 'El código venció o se agotaron los intentos. Solicita uno nuevo.']);
});

test('an SMS code stops working after ten minutes', function () {
    $sms = fakeSmsSender();
    $user = recoveryUser();
    $this->post(route('password.sms.send'), ['email' => $user->email]);

    $this->travel(11)->minutes();

    $this->from(route('password.code.form'))
        ->post(route('password.code.verify'), ['codigo' => $sms->lastCode()])
        ->assertSessionHasErrors(['codigo' => 'El código venció o se agotaron los intentos. Solicita uno nuevo.']);
});

test('no SMS is sent for unknown, inactive or phoneless accounts, yet the response is the same', function (array $account) {
    $sms = fakeSmsSender();
    $email = match ($account['kind']) {
        'inexistente' => 'nadie@seibi.test',
        'inactiva' => recoveryUser(['activo' => false])->email,
        'sin celular' => recoveryUser(['telefono' => null])->email,
    };

    $this->post(route('password.sms.send'), ['email' => $email])
        ->assertRedirect(route('password.code.form'));

    expect($sms->sent)->toBeEmpty();
})->with([
    'cuenta inexistente' => [['kind' => 'inexistente']],
    'cuenta desactivada' => [['kind' => 'inactiva']],
    'cuenta sin celular' => [['kind' => 'sin celular']],
]);

test('when the SMS provider fails the user is told to use another method', function () {
    fakeSmsSender(fails: true);
    $user = recoveryUser();

    $this->from(route('password.request'))
        ->post(route('password.sms.send'), ['email' => $user->email])
        ->assertRedirect(route('password.request'))
        ->assertSessionHasErrors(['email' => 'No pudimos enviar el SMS en este momento. Intenta con otro método.']);

    $this->post(route('password.code.verify'), ['codigo' => '123456'])
        ->assertRedirect(route('password.request'));
});

test('the security question accepts the answer regardless of case, accents and spaces', function () {
    $user = recoveryUser();

    $this->post(route('password.question.start'), ['email' => $user->email])
        ->assertRedirect(route('password.question.form'));

    $this->get(route('password.question.form'))->assertOk()->assertSee(User::SECURITY_QUESTIONS[0]);

    $response = $this->post(route('password.question.answer'), ['respuesta' => '  FIRULÁIS ']);
    $reset = resetTokenFromRedirect($response->headers->get('Location'));

    $this->post(route('password.update'), [
        'token' => $reset['token'],
        'email' => $user->email,
        'password' => 'Contrasena-Pregunta-2026!',
        'password_confirmation' => 'Contrasena-Pregunta-2026!',
    ])->assertRedirect(route('login'));

    expect(Hash::check('Contrasena-Pregunta-2026!', $user->fresh()->password))->toBeTrue();
});

test('the security question locks after five wrong answers even if the next one is right', function () {
    $user = recoveryUser();
    $this->post(route('password.question.start'), ['email' => $user->email]);

    $this->from(route('password.question.form'))
        ->post(route('password.question.answer'), ['respuesta' => 'otra cosa'])
        ->assertSessionHasErrors(['respuesta' => 'La respuesta no coincide. Revisa la ortografía; no importan mayúsculas ni acentos.']);

    foreach (range(2, 5) as $attempt) {
        $this->post(route('password.question.answer'), ['respuesta' => 'otra cosa']);
    }

    $this->from(route('password.question.form'))
        ->post(route('password.question.answer'), ['respuesta' => 'firulais'])
        ->assertSessionHasErrors('respuesta');

    expect(session('errors')->first('respuesta'))->toStartWith('Demasiadas respuestas incorrectas.')
        ->and(Hash::check('contrasena-anterior', $user->fresh()->password))->toBeTrue();
});

test('the security question cannot be used by accounts without one or by inactive accounts', function (array $attributes) {
    $user = recoveryUser($attributes);

    $this->from(route('password.request'))
        ->post(route('password.question.start'), ['email' => $user->email])
        ->assertRedirect(route('password.request'))
        ->assertSessionHasErrors(['email' => 'No es posible usar la pregunta secreta con ese correo. Prueba con el correo electrónico o el SMS.']);

    $this->get(route('password.question.form'))->assertRedirect(route('password.request'));
})->with([
    'sin pregunta configurada' => [['pregunta_secreta' => null, 'respuesta_secreta' => null]],
    'cuenta desactivada' => [['activo' => false]],
]);

test('the secret answer is never flashed back to the form after a validation error', function () {
    $user = recoveryUser();
    $this->post(route('password.question.start'), ['email' => $user->email]);

    $this->from(route('password.question.form'))
        ->post(route('password.question.answer'), ['respuesta' => str_repeat('x', 151)])
        ->assertSessionHasErrors('respuesta');

    expect(session()->getOldInput())->not->toHaveKey('respuesta');
});

test('the Brevo sender posts a transactional SMS with the API key', function () {
    Http::preventStrayRequests();
    Http::fake(['https://api.brevo.com/v3/transactionalSMS/sms' => Http::response(['messageId' => 1, 'reference' => 'ref'], 201)]);

    (new BrevoSmsSender('clave-de-prueba', 'SEIBI'))->send('528711234567', 'Código 123456');

    Http::assertSent(fn (HttpRequest $request) => $request->url() === 'https://api.brevo.com/v3/transactionalSMS/sms'
        && $request->method() === 'POST'
        && $request->hasHeader('api-key', 'clave-de-prueba')
        && $request->data() === ['sender' => 'SEIBI', 'recipient' => '528711234567', 'content' => 'Código 123456', 'type' => 'transactional']);
});

test('the Brevo sender reports a rejected SMS or a missing API key as a delivery failure', function (?string $apiKey) {
    Http::preventStrayRequests();
    Http::fake(['https://api.brevo.com/v3/transactionalSMS/sms' => Http::response(['code' => 'not_enough_credits', 'message' => 'Sin créditos'], 402)]);

    expect(fn () => (new BrevoSmsSender($apiKey, 'SEIBI'))->send('528711234567', 'Código 123456'))
        ->toThrow(SmsDeliveryException::class);
})->with([
    'proveedor rechaza el envío' => ['clave-de-prueba'],
    'falta la API key' => [null],
]);

test('a phone call dictates the recovery code digit by digit and the code leads to the new password form', function () {
    $calls = new class implements VoiceCaller
    {
        /** @var list<array{recipient: string, message: string}> */
        public array $made = [];

        public function call(string $recipient, string $message): void
        {
            $this->made[] = ['recipient' => $recipient, 'message' => $message];
        }
    };
    app()->instance(VoiceCaller::class, $calls);
    $user = recoveryUser();

    $this->post(route('password.call.send'), ['email' => $user->email])
        ->assertRedirect(route('password.code.form'))
        ->assertSessionHas('status', 'Si la cuenta tiene un celular registrado, en unos segundos recibirás una llamada que te dictará un código de 6 dígitos.');

    $this->get(route('password.code.form'))->assertOk()->assertSee('Contesta la llamada');

    expect($calls->made)->toHaveCount(1)
        ->and($calls->made[0]['recipient'])->toBe('528711234567')
        ->and($calls->made[0]['message'])->toMatch('/es: \d, \d, \d, \d, \d, \d\./');

    preg_match('/es: ((?:\d, ){5}\d)\./', $calls->made[0]['message'], $matches);
    $response = $this->post(route('password.code.verify'), ['codigo' => str_replace(', ', '', $matches[1])]);

    expect(resetTokenFromRedirect($response->headers->get('Location'))['email'])->toBe($user->email);
});

test('when the call cannot be made the user is told to use another method', function () {
    app()->instance(VoiceCaller::class, new class implements VoiceCaller
    {
        public function call(string $recipient, string $message): void
        {
            throw new VoiceDeliveryException('Proveedor no disponible.');
        }
    });
    $user = recoveryUser();

    $this->from(route('password.request'))
        ->post(route('password.call.send'), ['email' => $user->email])
        ->assertSessionHasErrors(['email' => 'No pudimos realizar la llamada en este momento. Intenta con otro método.']);
});

test('the Twilio caller requests a call that reads the message in Mexican Spanish', function () {
    Http::preventStrayRequests();
    $endpoint = 'https://api.twilio.com/2010-04-01/Accounts/AC123/Calls.json';
    Http::fake([$endpoint => Http::response(['sid' => 'CA1', 'status' => 'queued'], 201)]);

    (new TwilioVoiceCaller('AC123', 'secreto', '+15005550006'))->call('528711234567', 'Tu código es: 1, 2, 3.');

    Http::assertSent(fn (HttpRequest $request) => $request->url() === $endpoint
        && $request->method() === 'POST'
        && $request->hasHeader('Authorization', 'Basic '.base64_encode('AC123:secreto'))
        && $request['To'] === '+528711234567'
        && $request['From'] === '+15005550006'
        && str_contains($request['Twiml'], '<Say language="es-MX">Tu código es: 1, 2, 3.</Say>'));
});

test('the Twilio caller reports a rejected call or missing credentials as a delivery failure', function (?string $accountSid) {
    Http::preventStrayRequests();
    Http::fake(['https://api.twilio.com/2010-04-01/Accounts/AC123/Calls.json' => Http::response(['code' => 21211, 'message' => 'Invalid To'], 400)]);

    expect(fn () => (new TwilioVoiceCaller($accountSid, 'secreto', '+15005550006'))->call('528711234567', 'Código'))
        ->toThrow(VoiceDeliveryException::class);
})->with([
    'Twilio rechaza la llamada' => ['AC123'],
    'faltan credenciales' => [null],
]);
