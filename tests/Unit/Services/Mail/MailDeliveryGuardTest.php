<?php

use App\Services\Mail\MailDeliveryGuard;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mime\Email;

/*
| Decide si un correo se envía de verdad, se simula o se bloquea según la configuración del .env.
| Cada prueba parte de una configuración lista para producción y cambia un solo dato.
*/

beforeEach(function () {
    config([
        'app.url' => 'https://seibi.mx',
        'mail.default' => 'smtp',
        'mail.mailers.smtp' => ['transport' => 'smtp', 'host' => 'smtp-relay.brevo.com', 'username' => 'usuario', 'password' => 'clave-smtp'],
        'mail.mailers.log' => ['transport' => 'log'],
        'mail.from.address' => 'taller@seibi.mx',
        'seibi.mail.reply_to.address' => null,
        'seibi.mail.domain_verified' => true,
        'seibi.mail.local_test.allow_unverified_sender' => false,
        'seibi.mail.local_test.recipient' => null,
    ]);
});

test('permite el envío real cuando la configuración está completa', function () {
    $status = (new MailDeliveryGuard)->status();

    expect($status)->toBe(['mode' => 'real', 'transport' => 'smtp', 'problems' => [], 'test_recipient' => null]);
});

test('simula el envío con el driver log fuera de producción', function () {
    config(['mail.default' => 'log']);

    expect((new MailDeliveryGuard)->mode())->toBe('simulado');
});

test('bloquea el driver log en producción', function () {
    app()->detectEnvironment(fn (): string => 'production');
    config(['mail.default' => 'log']);

    $status = (new MailDeliveryGuard)->status();

    expect($status['mode'])->toBe('bloqueado')
        ->and($status['problems'])->toHaveCount(1);
});

test('bloquea el envío e indica qué dato del .env corregir', function (array $config, string $variable) {
    config($config);

    $status = (new MailDeliveryGuard)->status();

    expect($status['mode'])->toBe('bloqueado')
        ->and(implode(' ', $status['problems']))->toContain($variable);
})->with([
    'remitente de ejemplo' => [['mail.from.address' => 'taller@example.com'], 'MAIL_FROM_ADDRESS'],
    'respuesta a dominio de pruebas' => [['seibi.mail.reply_to.address' => 'taller@seibi.test'], 'SEIBI_MAIL_REPLY_TO'],
    'APP_URL sin HTTPS' => [['app.url' => 'http://seibi.mx'], 'APP_URL'],
    'APP_URL local' => [['app.url' => 'https://localhost'], 'APP_URL'],
    'APP_URL con IP' => [['app.url' => 'https://192.168.1.5'], 'APP_URL'],
    'sin clave SMTP' => [['mail.mailers.smtp.password' => null], 'MAIL_PASSWORD'],
    'dominio sin SPF ni DKIM' => [['seibi.mail.domain_verified' => false], 'SEIBI_MAIL_DOMAIN_VERIFIED'],
]);

test('activa el modo de prueba local solo con APP_ENV=local y un destinatario de pruebas', function () {
    app()->detectEnvironment(fn (): string => 'local');
    config([
        'seibi.mail.domain_verified' => false,
        'seibi.mail.local_test.allow_unverified_sender' => true,
        'seibi.mail.local_test.recipient' => ' Pruebas@Seibi.mx ',
    ]);

    $status = (new MailDeliveryGuard)->status();

    expect($status['mode'])->toBe('prueba_local')
        ->and($status['test_recipient'])->toBe('pruebas@seibi.mx');
});

test('ignora el modo de prueba local fuera del entorno local', function () {
    config([
        'seibi.mail.domain_verified' => false,
        'seibi.mail.local_test.allow_unverified_sender' => true,
        'seibi.mail.local_test.recipient' => 'pruebas@seibi.mx',
    ]);

    $status = (new MailDeliveryGuard)->status();

    expect($status['mode'])->toBe('bloqueado')
        ->and(implode(' ', $status['problems']))->toContain('APP_ENV=local');
});

test('en modo de prueba local rechaza destinatarios distintos al de pruebas', function () {
    app()->detectEnvironment(fn (): string => 'local');
    config([
        'seibi.mail.domain_verified' => false,
        'seibi.mail.local_test.allow_unverified_sender' => true,
        'seibi.mail.local_test.recipient' => 'pruebas@seibi.mx',
    ]);
    $guard = new MailDeliveryGuard;

    expect(fn () => $guard->assertRecipientAllowed('cliente@correo.mx'))->toThrow(ValidationException::class)
        ->and(fn () => $guard->assertRecipientAllowed('PRUEBAS@seibi.mx'))->not->toThrow(ValidationException::class);
});

test('fuera del modo de prueba local no restringe el destinatario', function () {
    expect(fn () => (new MailDeliveryGuard)->assertRecipientAllowed('cliente@correo.mx'))->not->toThrow(ValidationException::class);
});

test('en desarrollo local cancela correos a otros destinatarios o con otro remitente', function (string $from, string $to, array $violations) {
    app()->detectEnvironment(fn (): string => 'local');
    config(['seibi.mail.local_test.recipient' => 'pruebas@seibi.mx']);
    $message = (new Email)->from($from)->to($to);

    expect((new MailDeliveryGuard)->messageViolations($message))->toBe($violations);
})->with([
    'remitente y destinatario permitidos' => ['taller@seibi.mx', 'pruebas@seibi.mx', []],
    'destinatario no autorizado' => ['taller@seibi.mx', 'cliente@correo.mx', ['destinatario_no_autorizado']],
    'remitente distinto' => ['otro@seibi.mx', 'pruebas@seibi.mx', ['remitente_distinto']],
]);

test('fuera de desarrollo local no revisa cada mensaje', function () {
    $message = (new Email)->from('otro@seibi.mx')->to('cliente@correo.mx');

    expect((new MailDeliveryGuard)->messageViolations($message))->toBe([]);
});
