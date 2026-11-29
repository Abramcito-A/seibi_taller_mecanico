<?php

use App\Models\DetalleCotizacion;

/*
| Cálculos monetarios y saneamiento de los conceptos de una cotización.
| Los importes se manejan en centavos enteros para evitar errores de redondeo con flotantes.
*/

test('convierte un decimal a centavos enteros sin usar flotantes', function (string $value, int $expectedCents) {
    expect(DetalleCotizacion::decimalToHundredths($value))->toBe($expectedCents);
})->with([
    'entero' => ['12', 1200],
    'un decimal' => ['12.5', 1250],
    'dos decimales' => ['0.05', 5],
    'espacios alrededor' => [' 7.10 ', 710],
    'trunca el tercer decimal' => ['12.349', 1234],
]);

test('da formato de dos decimales a una cantidad en centavos', function (int $cents, string $expected) {
    expect(DetalleCotizacion::formatHundredths($cents))->toBe($expected);
})->with([
    'centavos sueltos' => [5, '0.05'],
    'pesos con centavos' => [1250, '12.50'],
    'sin separador de miles' => [123456, '1234.56'],
]);

test('calcula el importe de una línea redondeando medio centavo hacia arriba', function (string $quantity, string $unitPrice, int $expectedCents) {
    expect(DetalleCotizacion::lineAmountCents($quantity, $unitPrice))->toBe($expectedCents);
})->with([
    'cantidad entera' => ['2', '150.00', 30000],
    'medio centavo sube' => ['1.5', '99.99', 14999],
    'menos de medio centavo baja' => ['0.33', '10.01', 330],
    'precio de centavos' => ['3', '0.33', 99],
]);

test('acepta solo URLs externas http o https', function (mixed $url, bool $isSafe) {
    expect(DetalleCotizacion::isSafeExternalUrl($url))->toBe($isSafe);
})->with([
    'https' => ['https://www.mercadolibre.com.mx/p/123', true],
    'http' => ['http://refaccionaria.mx/balatas', true],
    'javascript' => ['javascript:alert(1)', false],
    'ftp' => ['ftp://archivos.mx/pieza', false],
    'texto sin formato de URL' => ['no es una url', false],
    'valor nulo' => [null, false],
]);

test('no ofrece el botón comprar cuando la URL de origen no es segura', function () {
    $detail = new DetalleCotizacion(['url_origen' => 'javascript:alert(1)']);

    expect($detail->purchaseUrl())->toBeNull();
});

test('conserva solo la descripción y las características completas del proveedor', function () {
    $sanitized = DetalleCotizacion::sanitizeTechnicalDetails([
        'description' => '  Balata cerámica de bajo ruido  ',
        'features' => [
            ['title' => ' Posición ', 'value' => ' Delantera '],
            ['title' => 'Material', 'value' => ''],
            ['title' => 'Sin valor'],
            'texto suelto',
        ],
        'precio_interno' => 120,
    ]);

    expect($sanitized)->toBe([
        'description' => 'Balata cerámica de bajo ruido',
        'features' => [['title' => 'Posición', 'value' => 'Delantera']],
    ]);
});

test('lee los detalles técnicos guardados como JSON', function () {
    $sanitized = DetalleCotizacion::sanitizeTechnicalDetails('{"description":"Filtro de aceite"}');

    expect($sanitized)->toBe(['description' => 'Filtro de aceite']);
});

test('devuelve null cuando los detalles técnicos no contienen datos útiles', function (mixed $technicalDetails) {
    expect(DetalleCotizacion::sanitizeTechnicalDetails($technicalDetails))->toBeNull();
})->with([
    'nulo' => [null],
    'JSON inválido' => ['{no es json'],
    'arreglo vacío' => [[]],
    'características incompletas' => [['description' => '   ', 'features' => [['title' => 'Color']]]],
]);

test('limita las características del proveedor a cincuenta', function () {
    $features = array_fill(0, 60, ['title' => 'Dato', 'value' => 'Valor']);

    $sanitized = DetalleCotizacion::sanitizeTechnicalDetails(['features' => $features]);

    expect($sanitized['features'])->toHaveCount(50);
});

test('muestra la prioridad asignada o indica que no se ha clasificado', function (?string $priority, string $label, bool $isNecessary) {
    $detail = new DetalleCotizacion(['prioridad' => $priority]);

    expect($detail->priorityLabel())->toBe($label)
        ->and($detail->isNecessary())->toBe($isNecessary);
})->with([
    'necesario' => ['necesario', 'Necesario', true],
    'opcional' => ['opcional', 'Opcional', false],
    'sin prioridad' => [null, 'Sin clasificar', false],
]);
