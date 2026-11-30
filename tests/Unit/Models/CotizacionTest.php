<?php

use App\Models\Cotizacion;
use Illuminate\Support\Carbon;

/*
| Reglas de estado de la cotización que deciden qué puede hacer el mecánico y el cliente.
*/

test('solo una cotización enviada y sin respuesta espera la decisión del cliente', function (string $status, string $decision, bool $isAwaiting) {
    $quotation = new Cotizacion(['estado' => $status, 'decision_cliente' => $decision]);

    expect($quotation->isAwaitingDecision())->toBe($isAwaiting);
})->with([
    'enviada y pendiente' => ['enviada', 'pendiente', true],
    'enviada con decisión' => ['enviada', 'aprobada', false],
    'borrador' => ['borrador', 'pendiente', false],
]);

test('reconoce la decisión del cliente por el estado o por la respuesta registrada', function (string $status, string $decision, bool $hasDecision) {
    $quotation = new Cotizacion(['estado' => $status, 'decision_cliente' => $decision]);

    expect($quotation->hasClientDecision())->toBe($hasDecision);
})->with([
    'aprobada' => ['aprobada', 'pendiente', true],
    'parcialmente aprobada' => ['parcialmente_aprobada', 'pendiente', true],
    'rechazada' => ['rechazada', 'pendiente', true],
    'sustituida con respuesta parcial' => ['sustituida', 'parcial', true],
    'enviada sin respuesta' => ['enviada', 'pendiente', false],
    'vencida sin respuesta' => ['vencida', 'pendiente', false],
]);

test('solo las cotizaciones aprobadas total o parcialmente autorizan trabajos', function (string $status, bool $isAuthorized) {
    $quotation = new Cotizacion(['estado' => $status]);

    expect($quotation->isAuthorized())->toBe($isAuthorized);
})->with([
    'aprobada' => ['aprobada', true],
    'parcialmente aprobada' => ['parcialmente_aprobada', true],
    'rechazada' => ['rechazada', false],
    'sustituida' => ['sustituida', false],
]);

test('solo el borrador se puede editar', function (string $status, bool $isEditable) {
    $quotation = new Cotizacion(['estado' => $status]);

    expect($quotation->isEditableDraft())->toBe($isEditable);
})->with([
    'borrador' => ['borrador', true],
    'enviada' => ['enviada', false],
    'aprobada' => ['aprobada', false],
]);

test('muestra la etiqueta del estado y genera una legible para estados no catalogados', function (string $status, string $label, string $tone) {
    $quotation = new Cotizacion(['estado' => $status]);

    expect($quotation->statusLabel())->toBe($label)
        ->and($quotation->statusTone())->toBe($tone);
})->with([
    'catalogado' => ['parcialmente_aprobada', 'Autorizada parcialmente', 'pending'],
    'no catalogado' => ['en_revision', 'En revision', 'neutral'],
]);

test('detecta si la fecha de vencimiento ya pasó', function (?string $dueDate, bool $isPastDue) {
    $this->travelTo(Carbon::parse('2026-11-23 12:00:00'));
    $quotation = new Cotizacion;
    $quotation->fecha_vencimiento = $dueDate !== null ? Carbon::parse($dueDate) : null;

    expect($quotation->isPastDueDate())->toBe($isPastDue);
})->with([
    'vencida ayer' => ['2026-11-22 12:00:00', true],
    'vence mañana' => ['2026-11-24 12:00:00', false],
    'sin fecha de vencimiento' => [null, false],
]);

test('presenta las fechas en la zona horaria del taller', function () {
    $date = Carbon::parse('2026-11-23 18:00:00', 'UTC');

    expect(Cotizacion::formatForDisplay($date))->toBe('23/11/2026 12:00');
});

test('muestra un guion cuando no hay fecha', function () {
    expect(Cotizacion::formatForDisplay(null))->toBe('—');
});
