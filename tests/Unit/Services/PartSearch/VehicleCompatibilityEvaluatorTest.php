<?php

use App\Models\Vehiculo;
use App\Services\PartSearch\VehicleCompatibilityEvaluator;
use Illuminate\Support\Carbon;

/*
| Compara el título de una oferta con el vehículo de la orden. Nunca confirma la compatibilidad:
| solo indica si el vendedor menciona el vehículo o si hay evidencia de que la pieza es para otro.
*/

test('indica que el vendedor menciona el vehículo cuando coinciden modelo y años', function (string $title) {
    $this->travelTo(Carbon::parse('2026-11-23'));
    $vehicle = new Vehiculo(['marca' => 'Nissan', 'modelo' => 'Versa', 'anio' => 2018, 'version' => '1.6 Advance']);

    $result = (new VehicleCompatibilityEvaluator)->evaluate($vehicle, $title);

    expect($result)->toBe([
        'status' => 'mentioned',
        'confirmed' => false,
        'label' => 'El vendedor menciona Nissan Versa 2018. No confirmada: verifica número de parte o aplicación.',
        'evidence' => ['el título menciona Nissan Versa', 'el rango de años del título incluye 2018'],
    ]);
})->with([
    'rango de cuatro dígitos' => ['Balatas delanteras Nissan Versa 2015-2019'],
    'rango de dos dígitos' => ['Balatas delanteras Nissan Versa 15-19'],
    'año en adelante' => ['Balatas delanteras Nissan Versa 2017+'],
]);

test('advierte una posible incompatibilidad con evidencia del título', function (string $title, string $evidence) {
    $this->travelTo(Carbon::parse('2026-11-23'));
    $vehicle = new Vehiculo(['marca' => 'Nissan', 'modelo' => 'Versa', 'anio' => 2018, 'version' => '1.6 Advance']);

    $result = (new VehicleCompatibilityEvaluator)->evaluate($vehicle, $title);

    expect($result['status'])->toBe('conflict')
        ->and($result['confirmed'])->toBeFalse()
        ->and($result['evidence'])->toBe([$evidence]);
})->with([
    'años distintos' => ['Balatas Nissan Versa 2020-2022', 'los años del título no incluyen 2018'],
    'otra armadora' => ['Balatas Toyota Corolla', 'el título menciona otra marca (toyota)'],
    'otro tipo de vehículo' => ['Balatas para moto', 'el título indica uso en "moto"'],
    'otro motor' => ['Filtro de aceite Versa 1.8L', 'el motor indicado (1.8 L) no coincide con 1.6 L'],
]);

test('informa que no hay datos de compatibilidad cuando el título no menciona el vehículo', function () {
    $vehicle = new Vehiculo(['marca' => 'Nissan', 'modelo' => 'Versa', 'anio' => 2018]);

    $result = (new VehicleCompatibilityEvaluator)->evaluate($vehicle, 'Balatas cerámicas delanteras');

    expect($result['status'])->toBe('unknown')
        ->and($result['evidence'])->toBe([]);
});

test('trata los alias de una armadora como la misma marca', function () {
    $vehicle = new Vehiculo(['marca' => 'Chevrolet', 'modelo' => 'Spark', 'anio' => 2016]);

    $result = (new VehicleCompatibilityEvaluator)->evaluate($vehicle, 'Balatas Chevy');

    expect($result['status'])->toBe('unknown');
});

test('reconoce el modelo escrito con o sin guion', function (string $title) {
    $vehicle = new Vehiculo(['marca' => 'Honda', 'modelo' => 'CR-V', 'anio' => 2019]);

    $result = (new VehicleCompatibilityEvaluator)->evaluate($vehicle, $title);

    expect($result['status'])->toBe('mentioned');
})->with([
    'con guion' => ['Filtro de aire Honda CR-V'],
    'junto' => ['Filtro de aire Honda CRV'],
    'con espacio' => ['Filtro de aire Honda CR V'],
]);
