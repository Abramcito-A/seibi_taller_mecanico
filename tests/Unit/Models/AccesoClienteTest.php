<?php

use App\Models\AccesoCliente;
use Illuminate\Support\Carbon;

/*
| Token del enlace privado que recibe el cliente por correo. Solo se guarda su hash SHA-256.
*/

test('genera tokens de 43 caracteres en base64url', function () {
    $token = AccesoCliente::generateToken();

    expect($token)->toMatch('/^[A-Za-z0-9_-]{43}$/')
        ->and(AccesoCliente::hasValidTokenFormat($token))->toBeTrue();
});

test('genera un token distinto en cada llamada', function () {
    expect(AccesoCliente::generateToken())->not->toBe(AccesoCliente::generateToken());
});

test('guarda el token como hash SHA-256', function () {
    expect(AccesoCliente::hashToken('abc'))
        ->toBe('ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad');
});

test('rechaza tokens con formato inválido antes de consultar la base de datos', function (string $token) {
    expect(AccesoCliente::hasValidTokenFormat($token))->toBeFalse();
})->with([
    'demasiado corto' => [str_repeat('a', 42)],
    'demasiado largo' => [str_repeat('a', 44)],
    'caracteres de base64 estándar' => [str_repeat('a', 42).'+'],
    'con relleno' => [str_repeat('a', 42).'='],
    'vacío' => [''],
]);

test('considera vencido un acceso sin fecha o con fecha pasada', function (?string $expiresAt, bool $isExpired) {
    $this->travelTo(Carbon::parse('2026-11-23 12:00:00'));
    $access = new AccesoCliente;
    $access->fecha_expiracion = $expiresAt !== null ? Carbon::parse($expiresAt) : null;

    expect($access->isExpired())->toBe($isExpired);
})->with([
    'venció hace un minuto' => ['2026-11-23 11:59:00', true],
    'vence en un día' => ['2026-11-24 12:00:00', false],
    'sin fecha de expiración' => [null, true],
]);
