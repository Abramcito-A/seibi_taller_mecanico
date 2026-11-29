<?php

use App\Services\PartSearch\SerpApiOfferNormalizer;

/*
| Conversión de los resultados de SerpApi (google_shopping) a la estructura interna de ofertas.
| Los casos de enlaces de Google Shopping y comercio se cubren también en tests/Feature/PartSearchTest.php.
*/

test('omite los resultados que no son arreglos o no tienen título', function () {
    $offers = (new SerpApiOfferNormalizer)->normalize([
        'texto suelto',
        ['price' => '$100.00'],
        ['title' => '   '],
    ]);

    expect($offers)->toBe([]);
});

test('obtiene el precio numérico del campo extraído o del texto del precio', function (array $result, float $expectedPrice) {
    $offers = (new SerpApiOfferNormalizer)->normalize([['title' => 'Balatas'] + $result]);

    expect($offers[0]['price_numeric'])->toBe($expectedPrice);
})->with([
    'número extraído' => [['extracted_price' => 499], 499.0],
    'número extraído como texto' => [['extracted_price' => '450.5'], 450.5],
    'texto con separador de miles' => [['price' => '$1,299.50'], 1299.5],
]);

test('reconoce pesos mexicanos solo con evidencia explícita', function (array $result, ?string $currency) {
    $offers = (new SerpApiOfferNormalizer)->normalize([['title' => 'Balatas'] + $result]);

    expect($offers[0]['currency'])->toBe($currency);
})->with([
    'campo de moneda' => [['currency' => 'mxn'], 'MXN'],
    'código en el precio' => [['price' => 'MXN 200.00'], 'MXN'],
    'símbolo MX$' => [['price' => 'MX$ 200.00'], 'MXN'],
    'otra moneda' => [['price' => 'USD 20.00'], null],
    'sin datos' => [[], null],
]);

test('toma el número de parte de los campos alternativos del proveedor', function () {
    $offers = (new SerpApiOfferNormalizer)->normalize([[
        'title' => 'Bujía de iridio',
        'manufacturer_part_number' => 'BKR5E-11',
    ]]);

    expect($offers[0]['part_number'])->toBe('BKR5E-11')
        ->and($offers[0]['technical_details'])->toBe(['part_number' => 'BKR5E-11']);
});

test('acepta como enlace de compra solo direcciones del comercio', function (mixed $url, ?string $expected) {
    expect((new SerpApiOfferNormalizer)->merchantUrlOrNull($url))->toBe($expected);
})->with([
    'comercio' => ['https://www.mercadolibre.com.mx/p/1', 'https://www.mercadolibre.com.mx/p/1'],
    'dominio que solo contiene google' => ['https://notgoogle.com/p/1', 'https://notgoogle.com/p/1'],
    'google México' => ['https://www.google.com.mx/shopping/product/1', null],
    'subdominio de google' => ['https://shopping.google.com/p/1', null],
    'CDN de imágenes' => ['https://encrypted-tbn1.gstatic.com/img', null],
    'serpapi' => ['https://serpapi.com/search.json', null],
    'protocolo ftp' => ['ftp://refacciones.mx/p/1', null],
    'no es texto' => [123, null],
]);

test('conserva el precio en la moneda original cuando el comercio publica en otra divisa', function (mixed $alternativePrice, array $expected) {
    expect((new SerpApiOfferNormalizer)->originalCurrencyPrice($alternativePrice))->toBe($expected);
})->with([
    'dólares' => [['currency' => 'usd', 'extracted_price' => 19.999], ['USD', 20.0]],
    'pesos mexicanos' => [['currency' => 'MXN', 'extracted_price' => 350], [null, null]],
    'monto en cero' => [['currency' => 'USD', 'extracted_price' => 0], [null, null]],
    'código inválido' => [['currency' => 'US', 'extracted_price' => 10], [null, null]],
    'sin datos' => [null, [null, null]],
]);

test('normaliza etiquetas para compararlas sin acentos ni mayúsculas', function () {
    expect((new SerpApiOfferNormalizer)->normalizeLabel('  Refaccionaria   Ávila '))->toBe('refaccionaria avila');
});
