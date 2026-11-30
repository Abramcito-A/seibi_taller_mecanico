<?php

use App\Models\Cliente;
use App\Models\FallaComun;
use App\Models\OrdenServicio;
use App\Models\Role;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function routeKeysUser(string $role): User
{
    return User::factory()->create([
        'id_rol' => Role::query()->firstOrCreate(['nombre' => $role], ['descripcion' => 'Rol para pruebas de rutas.'])->id_rol,
    ]);
}

test('new records get a lowercase ULID that is used as the route key', function () {
    $cliente = Cliente::factory()->create();

    expect(Str::isUlid($cliente->ulid))->toBeTrue()
        ->and($cliente->ulid)->toBe(Str::lower($cliente->ulid))
        ->and($cliente->getKey())->toBeInt()
        ->and(route('clientes.show', $cliente))->toEndWith('/clientes/'.$cliente->ulid)
        ->and(route('clientes.show', $cliente))->not->toContain('/clientes/'.$cliente->id_cliente);
});

test('pages open by ULID and the old numeric URL no longer exists', function (string $role, Closure $record, string $routeName) {
    $this->actingAs(routeKeysUser($role));
    $model = $record();

    $this->get(route($routeName, $model))->assertOk();
    $this->get(route($routeName, $model->getKey()))->assertNotFound();
})->with([
    'cliente' => ['recepcionista', fn () => Cliente::factory()->create(), 'clientes.show'],
    'vehículo' => ['recepcionista', fn () => Vehiculo::factory()->create(), 'vehiculos.show'],
    'orden' => ['recepcionista', fn () => OrdenServicio::factory()->create(), 'ordenes.show'],
    'usuario' => ['administrador', fn () => User::factory()->create(), 'usuarios.edit'],
    'falla común' => ['administrador', fn () => FallaComun::query()->firstOrFail(), 'fallas-comunes.edit'],
]);

test('a well formed ULID that does not exist responds 404', function () {
    $this->actingAs(routeKeysUser('recepcionista'));

    $this->get(route('ordenes.show', Str::lower((string) Str::ulid())))->assertNotFound();
});

test('a mechanic still cannot open an order assigned to someone else through its ULID', function () {
    $mechanic = routeKeysUser('mecanico');
    $other = routeKeysUser('mecanico');
    $order = OrdenServicio::factory()->assignedTo($other)->create();

    $this->actingAs($mechanic)->get(route('ordenes.show', $order))->assertNotFound();
});

test('the customer search and the client filter use the ULID instead of the number', function () {
    $this->actingAs(routeKeysUser('recepcionista'));
    $cliente = Cliente::factory()->create(['nombre' => 'Laura', 'apellido' => 'Gómez']);
    $vehiculo = Vehiculo::factory()->create(['id_cliente' => $cliente->id_cliente, 'marca' => 'Nissan']);
    Vehiculo::factory()->create(['marca' => 'Ford']);

    $this->getJson(route('clientes.search', ['q' => 'Laura']))
        ->assertOk()
        ->assertJsonPath('data.0.id', $cliente->ulid);

    $this->get(route('vehiculos.index', ['cliente' => $cliente->ulid]))
        ->assertOk()
        ->assertSee(route('vehiculos.show', $vehiculo))
        ->assertDontSee('Ford');

    $this->get(route('ordenes.create', ['cliente' => $cliente->ulid]))
        ->assertOk()
        ->assertSee('Laura Gómez');
});
