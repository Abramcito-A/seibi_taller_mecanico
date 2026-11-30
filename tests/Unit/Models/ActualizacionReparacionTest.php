<?php

use App\Models\ActualizacionReparacion;
use Illuminate\Support\Carbon;

/*
| Registros de la bitácora de reparación que el cliente puede ver en su enlace.
*/

test('el cliente solo ve los registros marcados como visibles y con fecha de publicación', function (bool $isVisible, ?string $publishedAt, bool $isPublished) {
    $update = new ActualizacionReparacion;
    $update->visible_cliente = $isVisible;
    $update->fecha_publicacion = $publishedAt !== null ? Carbon::parse($publishedAt) : null;

    expect($update->isPublished())->toBe($isPublished);
})->with([
    'visible y publicado' => [true, '2026-11-23 10:00:00', true],
    'visible sin fecha' => [true, null, false],
    'interno con fecha' => [false, '2026-11-23 10:00:00', false],
]);

test('detecta si el registro cambió el estado del trabajo', function (?string $previous, ?string $new, bool $changesStatus) {
    $update = new ActualizacionReparacion(['estado_anterior' => $previous, 'estado_nuevo' => $new]);

    expect($update->changesStatus())->toBe($changesStatus);
})->with([
    'cambio de estado' => ['pendiente', 'en_proceso', true],
    'mismo estado' => ['en_proceso', 'en_proceso', false],
    'sin estado nuevo' => ['en_proceso', null, false],
]);

test('muestra la etiqueta del tipo de registro', function (string $type, string $label) {
    $update = new ActualizacionReparacion(['tipo' => $type]);

    expect($update->typeLabel())->toBe($label);
})->with([
    'avance' => ['avance', 'Avance'],
    'revisión final' => ['revision_final', 'Revisión final'],
    'no catalogado' => ['nota', 'Nota'],
]);
