<?php

use App\Mail\CotizacionEnviada;
use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\OrdenServicio;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function flowUser(string $role): User
{
    return User::factory()->create([
        'id_rol' => Role::query()->firstOrCreate(['nombre' => $role], ['descripcion' => 'Rol para el flujo completo.'])->id_rol,
    ]);
}

/**
 * Caso de uso principal de punta a punta, por HTTP y con base de datos real: la recepción registra al cliente y su
 * vehículo, el mecánico diagnostica y envía la cotización, el cliente la autoriza desde su enlace privado y sigue la
 * reparación hasta que el vehículo queda listo para entrega.
 */
test('complete flow from reception to a vehicle ready for delivery', function () {
    Mail::fake();
    Storage::fake('private');
    $recepcionista = flowUser('recepcionista');
    $mecanico = flowUser('mecanico');

    // 1. Recepción: cliente, vehículo y orden con fotografía descrita.
    $this->actingAs($recepcionista);
    $this->post(route('clientes.store'), [
        'nombre' => 'Laura', 'apellido' => 'Gómez Ruiz', 'telefono' => '871 123 4567',
        'correo' => 'laura.gomez@seibi.mx', 'direccion' => 'Calle Morelos 120',
    ])->assertRedirect();
    $cliente = Cliente::query()->where('correo', 'laura.gomez@seibi.mx')->sole();

    $this->post(route('vehiculos.store'), [
        'id_cliente' => $cliente->id_cliente, 'marca' => 'Nissan', 'modelo' => 'Versa', 'anio' => 2019, 'placas' => 'abc-12-34',
    ])->assertRedirect();
    $vehiculo = $cliente->vehiculos()->sole();
    expect($vehiculo->placas)->toBe('ABC-12-34');

    $this->post(route('ordenes.store'), [
        'id_cliente' => $cliente->id_cliente,
        'id_vehiculo' => $vehiculo->id_vehiculo,
        'id_mecanico' => $mecanico->id,
        'fecha_ingreso' => now()->format('Y-m-d\TH:i'),
        'descripcion_problema' => 'Ruido al frenar',
        'fotografias' => [UploadedFile::fake()->image('defensa.jpg', 800, 600)],
        'descripciones_fotografias' => ['Rasguño en defensa trasera'],
    ])->assertRedirect();
    $orden = OrdenServicio::query()->sole();
    expect($orden->estado)->toBe('recibida')
        ->and($orden->id_mecanico)->toBe($mecanico->id)
        ->and($orden->evidencias()->value('descripcion'))->toBe('Rasguño en defensa trasera');

    // 2. Mecánico: diagnóstico y cotización enviada al cliente.
    $this->actingAs($mecanico);
    $this->post(route('ordenes.iniciar-diagnostico', $orden))->assertRedirect();
    $this->post(route('diagnosticos.store', $orden), [
        'titulo' => 'Balatas desgastadas', 'descripcion' => 'Balatas delanteras al 10 %.',
        'severidad' => 'alta', 'envio_uuid' => (string) Str::uuid(),
    ])->assertRedirect();

    $this->post(route('cotizaciones.store', $orden), [
        'titulo' => 'Frenos delanteros', 'tipo' => 'reparacion', 'descripcion' => 'Cambio de balatas.',
        'detalles' => [
            ['tipo_concepto' => 'pieza', 'prioridad' => 'necesario', 'descripcion' => 'Balatas cerámicas', 'cantidad' => '1', 'precio_unitario' => '780.50', 'moneda' => 'MXN'],
            ['tipo_concepto' => 'mano_obra', 'prioridad' => 'recomendado', 'descripcion' => 'Cambio de balatas', 'cantidad' => '1.5', 'precio_unitario' => '400.00', 'moneda' => 'MXN'],
        ],
    ])->assertRedirect();
    $cotizacion = Cotizacion::query()->sole();
    expect($cotizacion->total)->toBe('1380.50');

    $this->post(route('cotizaciones.enviar', [$orden, $cotizacion]))->assertRedirect();
    expect($cotizacion->fresh()->estado)->toBe('enviada');

    $link = null;
    Mail::assertSent(CotizacionEnviada::class, function (CotizacionEnviada $mail) use (&$link): bool {
        $link = $mail->accessUrl;

        return $mail->hasTo('laura.gomez@seibi.mx');
    });
    $portal = parse_url($link, PHP_URL_PATH);

    // 3. Cliente (sin cuenta): revisa y autoriza desde su enlace privado.
    $this->post(route('logout'));
    $this->get($portal)->assertOk()->assertSee('Balatas cerámicas')->assertSee('1,380.50');

    $cotizacion->refresh();
    $this->post($portal.'/decision', [
        'decisiones' => $cotizacion->detalles->mapWithKeys(fn ($detalle) => [$detalle->id_detalle => 'aceptado'])->all(),
        'version' => $cotizacion->version,
        'revision' => $cotizacion->revision,
        'confirmacion_final' => '1',
    ])->assertRedirect($portal);

    $cotizacion->refresh();
    expect($cotizacion->estado)->toBe('aprobada')
        ->and($cotizacion->importe_autorizado)->toBe('1380.50')
        ->and($orden->trabajosReparacion()->count())->toBe(2);

    // 4. Mecánico: reparación, avances publicados, revisión final y vehículo listo.
    $this->actingAs($mecanico);
    $this->post(route('seguimiento.etapa', $orden), ['estado_orden' => 'en_reparacion'])->assertRedirect();
    expect($orden->fresh()->estado)->toBe('en_reparacion');

    foreach ($orden->trabajosReparacion as $trabajo) {
        $this->post(route('seguimiento.avances.store', $orden), [
            'id_trabajo' => $trabajo->id_trabajo, 'tipo' => 'avance', 'estado' => 'en_proceso',
            'titulo' => 'Inicio del trabajo', 'visibilidad' => 'interna',
        ])->assertSessionHasNoErrors();
        $this->post(route('seguimiento.avances.store', $orden), [
            'id_trabajo' => $trabajo->id_trabajo, 'tipo' => 'avance', 'estado' => 'completado',
            'titulo' => 'Trabajo terminado', 'descripcion' => 'Instalado y probado.',
            'visibilidad' => 'cliente', 'confirmar_publicacion' => '1',
        ])->assertSessionHasNoErrors();
    }

    $this->post(route('seguimiento.revision-final.store', $orden), [
        'descripcion' => 'Prueba de manejo sin ruidos.', 'visibilidad' => 'cliente', 'confirmar_publicacion' => '1',
    ])->assertSessionHasNoErrors();
    $this->post(route('seguimiento.etapa', $orden), ['estado_orden' => 'lista_entrega'])->assertSessionHasNoErrors();
    expect($orden->fresh()->estado)->toBe('lista_entrega');

    // 5. Cliente: su enlace muestra el vehículo listo y los avances publicados, no los internos.
    $this->post(route('logout'));
    $this->get($portal)
        ->assertOk()
        ->assertSee('listo para entrega')
        ->assertSee('Trabajo terminado')
        ->assertSee('Prueba de manejo sin ruidos.')
        ->assertDontSee('Inicio del trabajo');
});
