<?php

use App\Mail\CotizacionEnviada;
use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\DetalleCotizacion;
use App\Models\Diagnostico;
use App\Models\OrdenServicio;
use App\Models\Role;
use App\Models\User;
use App\Models\Vehiculo;
use App\Services\Cotizaciones\QuotationDispatchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

const XSS_SCRIPT = '<script>alert("xss")</script>';
const XSS_IMAGE = '<img src=x onerror=alert(1)>';

function securityUser(string $role): User
{
    return User::factory()->create([
        'id_rol' => Role::query()->firstOrCreate(['nombre' => $role], ['descripcion' => 'Rol para pruebas de seguridad.'])->id_rol,
    ]);
}

test('stored script tags in customer and vehicle data are escaped in the panel', function () {
    $this->actingAs(securityUser('recepcionista'));
    $cliente = Cliente::factory()->create(['nombre' => XSS_SCRIPT, 'direccion' => XSS_IMAGE]);
    $vehiculo = Vehiculo::factory()->create(['id_cliente' => $cliente->id_cliente, 'marca' => XSS_IMAGE]);

    foreach ([route('clientes.show', $cliente), route('clientes.index'), route('vehiculos.show', $vehiculo), route('vehiculos.index')] as $page) {
        $this->get($page)
            ->assertOk()
            ->assertDontSee(XSS_SCRIPT, false)
            ->assertDontSee(XSS_IMAGE, false);
    }

    $this->get(route('clientes.show', $cliente))->assertSee(e(XSS_SCRIPT), false);
});

test('stored script tags in a quotation are escaped in the public customer portal', function () {
    Mail::fake();
    $mechanic = securityUser('mecanico');
    $cliente = Cliente::factory()->create(['nombre' => XSS_SCRIPT, 'correo' => 'cliente@seibi.mx']);
    $order = OrdenServicio::factory()->assignedTo($mechanic)->create([
        'id_vehiculo' => Vehiculo::factory()->create(['id_cliente' => $cliente->id_cliente])->id_vehiculo,
        'estado' => 'en_diagnostico',
    ]);
    Diagnostico::query()->create(['id_orden' => $order->id_orden, 'id_usuario' => $mechanic->id, 'titulo' => 'Hallazgo', 'descripcion' => 'Prueba', 'severidad' => 'media']);
    $quotation = Cotizacion::query()->create([
        'id_orden' => $order->id_orden, 'id_usuario' => $mechanic->id, 'folio' => 'COT-XSS-0001',
        'titulo' => XSS_IMAGE, 'tipo' => 'reparacion', 'descripcion' => XSS_SCRIPT,
        'subtotal' => '0.00', 'total' => '0.00', 'estado' => 'borrador', 'decision_cliente' => 'pendiente',
    ]);
    DetalleCotizacion::query()->create([
        'id_cotizacion' => $quotation->id_cotizacion, 'tipo_concepto' => 'servicio', 'prioridad' => 'necesario',
        'descripcion' => XSS_SCRIPT, 'cantidad' => '1', 'precio_unitario' => '100.00', 'importe' => '100.00', 'moneda' => 'MXN',
    ]);
    $quotation->recalculateTotals();
    $quotation->save();

    app(QuotationDispatchService::class)->send($quotation, $mechanic);

    $link = null;
    Mail::assertSent(CotizacionEnviada::class, function (CotizacionEnviada $mail) use (&$link): bool {
        $link = $mail->accessUrl;

        return true;
    });

    $this->get(parse_url($link, PHP_URL_PATH))
        ->assertOk()
        ->assertDontSee(XSS_SCRIPT, false)
        ->assertDontSee(XSS_IMAGE, false)
        ->assertSee(e(XSS_SCRIPT), false);
});

test('SQL injection payloads in search fields are treated as plain text', function (string $routeName, string $payload) {
    $this->actingAs(securityUser('recepcionista'));
    $cliente = Cliente::factory()->create(['nombre' => 'Laura', 'apellido' => 'Gómez']);
    $vehiculo = Vehiculo::factory()->create(['id_cliente' => $cliente->id_cliente, 'marca' => 'MarcaUnica']);
    $orden = OrdenServicio::factory()->create(['id_vehiculo' => $vehiculo->id_vehiculo]);
    $totals = [Cliente::count(), Vehiculo::count(), OrdenServicio::count()];

    $response = $routeName === 'clientes.search'
        ? $this->getJson(route($routeName, ['q' => $payload]))
        : $this->get(route($routeName, ['q' => $payload]));

    // Dato que solo aparece si la búsqueda devolviera registros (el filtro de vehículos siempre lista a los clientes).
    $resultMarker = match ($routeName) {
        'vehiculos.index' => 'MarcaUnica',
        'ordenes.index' => $orden->folio,
        default => 'Laura',
    };

    $response->assertOk()->assertDontSee($resultMarker);
    expect([Cliente::count(), Vehiculo::count(), OrdenServicio::count()])->toBe($totals);
})->with([
    'clientes' => 'clientes.index',
    'búsqueda de clientes (JSON)' => 'clientes.search',
    'vehículos' => 'vehiculos.index',
    'órdenes' => 'ordenes.index',
])->with([
    'comilla con OR' => "' OR '1'='1",
    'comentario' => "zzz%' OR 1=1 -- ",
    'consulta apilada' => "'; DROP TABLE clientes; --",
    'UNION' => "' UNION SELECT id, email, password FROM users -- ",
]);

test('SQL injection in the login form never authenticates', function () {
    securityUser('administrador');

    $this->from(route('login'))
        ->post(route('login.store'), ['email' => "' OR 1=1 -- ", 'password' => "' OR '1'='1"])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('injected values in route parameters respond 404', function (string $value) {
    $this->actingAs(securityUser('recepcionista'));
    OrdenServicio::factory()->create();

    $this->get('/ordenes/'.rawurlencode($value))->assertNotFound();
})->with(['1 OR 1=1', "1' OR '1'='1", '1;DROP TABLE ordenes_servicio', '../../.env']);

test('forms without a CSRF token are rejected outside the test environment', function () {
    $this->app['env'] = 'production';

    $this->post(route('login.store'), ['email' => 'alguien@seibi.sbs', 'password' => 'contrasena'])
        ->assertStatus(419);

    $this->assertGuest();
});
