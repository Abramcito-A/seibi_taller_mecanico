<?php

use App\Services\PartSearch\AutomotiveRelevanceClassifier;

/*
| Clasificación léxica de términos de búsqueda y de ofertas de Google Shopping.
| Una oferta se considera automotriz cuando suma al menos 3 puntos de evidencia.
*/

test('descarta antes de consultar al proveedor los términos ajenos a la mecánica', function (string $term, string $signal) {
    $assessment = (new AutomotiveRelevanceClassifier)->assessQuery($term);

    expect($assessment)->toBe(['status' => 'excluded', 'signal' => $signal]);
})->with([
    'electrónica' => ['audífonos bluetooth', 'audifonos'],
    'aceite de cocina' => ['aceite de oliva', 'oliva'],
    'jardinería' => ['bujía para podadora', 'podadora'],
]);

test('acepta como automotrices los términos específicos', function (string $term, string $signal) {
    $assessment = (new AutomotiveRelevanceClassifier)->assessQuery($term);

    expect($assessment)->toBe(['status' => 'automotive', 'signal' => $signal]);
})->with([
    'pieza' => ['Balatas delanteras', 'balatas'],
    'viscosidad de aceite' => ['aceite 5W-30', '5w-30'],
    'número de parte' => ['GP3675M', 'gp3675m'],
]);

test('marca como ambiguo un término que puede pertenecer a otro giro', function () {
    $assessment = (new AutomotiveRelevanceClassifier)->assessQuery('aceite');

    expect($assessment)->toBe(['status' => 'ambiguous', 'signal' => null]);
});

test('trata como número de parte un solo token con letras y dígitos', function (?string $term, ?string $expected) {
    expect((new AutomotiveRelevanceClassifier)->partNumberCandidate($term))->toBe($expected);
})->with([
    'con guion' => ['BKR5E-11', 'bkr5e11'],
    'alfanumérico' => ['GP3675M', 'gp3675m'],
    'solo letras' => ['balata', null],
    'solo dígitos' => ['12345', null],
    'con espacio' => ['GP 3675', null],
    'menos de cuatro caracteres' => ['A1', null],
    'nulo' => [null, null],
]);

test('excluye una oferta ajena aunque comparta palabras con una pieza', function () {
    $classification = (new AutomotiveRelevanceClassifier)->classifyOffer(['title' => 'Bujías para cortadora de césped']);

    expect($classification['status'])->toBe('excluded')
        ->and($classification['score'])->toBe(0);
});

test('clasifica como automotriz una oferta con pieza y marca de autopartes', function () {
    $classification = (new AutomotiveRelevanceClassifier)->classifyOffer(['title' => 'Balatas delanteras Wagner']);

    expect($classification['status'])->toBe('automotive')
        ->and($classification['score'])->toBe(7);
});

test('una marca con líneas no automotrices no basta por sí sola', function () {
    $classification = (new AutomotiveRelevanceClassifier)->classifyOffer(['title' => 'Taladro Bosch inalámbrico']);

    expect($classification['status'])->toBe('uncertain')
        ->and($classification['score'])->toBe(2);
});

test('suma evidencia cuando la oferta coincide con el número de parte buscado', function (?string $searchedTerm, string $status) {
    $offer = ['title' => 'Repuesto GP-3675M original'];

    $classification = (new AutomotiveRelevanceClassifier)->classifyOffer($offer, $searchedTerm);

    expect($classification['status'])->toBe($status);
})->with([
    'con el número buscado' => ['GP3675M', 'automotive'],
    'sin término buscado' => [null, 'uncertain'],
]);

test('suma evidencia cuando el título menciona el modelo del vehículo de la orden', function (?string $vehicleModel, string $status) {
    $classification = (new AutomotiveRelevanceClassifier)->classifyOffer(['title' => 'Filtro Versa'], null, $vehicleModel);

    expect($classification['status'])->toBe($status);
})->with([
    'modelo de la orden' => ['Versa', 'automotive'],
    'otro modelo' => ['Aveo', 'uncertain'],
]);

test('suma evidencia cuando la vende un comercio especializado', function () {
    $classification = (new AutomotiveRelevanceClassifier)->classifyOffer(['title' => 'Kit universal', 'store_name' => 'AutoZone']);

    expect($classification['score'])->toBe(2)
        ->and($classification['signals'])->toBe(['Comercio especializado: "AutoZone"']);
});

test('normaliza el texto sin acentos, mayúsculas ni espacios repetidos', function () {
    expect((new AutomotiveRelevanceClassifier)->normalize('  Bujía   IRIDIUM  '))->toBe('bujia iridium');
});
