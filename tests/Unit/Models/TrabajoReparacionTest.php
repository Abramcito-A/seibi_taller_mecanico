<?php

use App\Models\TrabajoReparacion;

/*
| Máquina de estados de cada trabajo de reparación autorizado por el cliente.
*/

test('permite solo las transiciones de estado definidas', function (string $from, string $to, bool $isAllowed) {
    $work = new TrabajoReparacion(['estado' => $from]);

    expect($work->canTransitionTo($to))->toBe($isAllowed);
})->with([
    'pendiente a en proceso' => ['pendiente', 'en_proceso', true],
    'pendiente a en espera' => ['pendiente', 'en_espera', true],
    'en proceso a completado' => ['en_proceso', 'completado', true],
    'en espera a no realizado' => ['en_espera', 'no_realizado', true],
    'reabrir un completado' => ['completado', 'en_proceso', true],
    'reabrir un no realizado' => ['no_realizado', 'en_proceso', true],
    'pendiente directo a completado' => ['pendiente', 'completado', false],
    'en proceso a no realizado' => ['en_proceso', 'no_realizado', false],
    'en espera directo a completado' => ['en_espera', 'completado', false],
    'pendiente directo a no realizado' => ['pendiente', 'no_realizado', false],
    'completado a no realizado' => ['completado', 'no_realizado', false],
    'quedarse en el mismo estado' => ['en_proceso', 'en_proceso', false],
]);

test('un estado desconocido no permite ninguna transición', function () {
    $work = new TrabajoReparacion(['estado' => 'archivado']);

    expect($work->allowedTransitions())->toBe([]);
});

test('identifica los estados finales que requieren motivo para reabrirse', function (string $status, bool $isFinal) {
    $work = new TrabajoReparacion(['estado' => $status]);

    expect($work->isFinal())->toBe($isFinal);
})->with([
    'completado' => ['completado', true],
    'no realizado' => ['no_realizado', true],
    'en proceso' => ['en_proceso', false],
    'pendiente' => ['pendiente', false],
]);

test('un trabajo nuevo empieza pendiente', function () {
    expect((new TrabajoReparacion)->estado)->toBe('pendiente');
});

test('muestra la cantidad en horas para mano de obra y sin ceros sobrantes para piezas', function (string $conceptType, string $quantity, string $label) {
    $work = new TrabajoReparacion(['tipo_concepto' => $conceptType, 'cantidad' => $quantity]);

    expect($work->quantityLabel())->toBe($label);
})->with([
    'mano de obra' => ['mano_obra', '1.5', '1.50 h'],
    'pieza entera' => ['pieza', '2', '2'],
    'pieza con decimal' => ['pieza', '1.5', '1.5'],
    'pieza con miles' => ['pieza', '1250', '1,250'],
]);

test('muestra la etiqueta del estado y de la prioridad', function () {
    $work = new TrabajoReparacion(['estado' => 'en_espera', 'prioridad' => 'recomendado']);

    expect($work->statusLabel())->toBe('En espera')
        ->and($work->priorityLabel())->toBe('Recomendado');
});
