<?php

use App\Models\OrdenServicio;
use App\Models\User;

/*
| Estados de la orden de servicio y asignación del mecánico.
*/

test('una orden nueva empieza como recibida', function () {
    expect((new OrdenServicio)->estado)->toBe('recibida');
});

test('identifica las órdenes terminadas', function (string $status, bool $isClosed) {
    $order = new OrdenServicio;
    $order->estado = $status;

    expect($order->isClosed())->toBe($isClosed);
})->with([
    'entregada' => ['entregada', true],
    'cerrada' => ['cerrada', true],
    'cancelada' => ['cancelada', true],
    'lista para entrega' => ['lista_entrega', false],
    'en reparación' => ['en_reparacion', false],
]);

test('identifica los estados en que se registran avances de reparación', function (string $status, bool $isInRepair) {
    $order = new OrdenServicio;
    $order->estado = $status;

    expect($order->isInRepair())->toBe($isInRepair);
})->with([
    'en reparación' => ['en_reparacion', true],
    'esperando refacción' => ['esperando_refaccion', true],
    'esperando refacciones' => ['esperando_refacciones', true],
    'en diagnóstico' => ['en_diagnostico', false],
    'entregada' => ['entregada', false],
]);

test('reconoce al mecánico asignado a la orden', function (?int $assignedMechanicId, bool $isAssigned) {
    $mechanic = (new User)->forceFill(['id' => 7]);
    $order = new OrdenServicio;
    $order->id_mecanico = $assignedMechanicId;

    expect($order->isAssignedTo($mechanic))->toBe($isAssigned);
})->with([
    'asignada a él' => [7, true],
    'asignada a otro mecánico' => [8, false],
    'sin mecánico asignado' => [null, false],
]);
