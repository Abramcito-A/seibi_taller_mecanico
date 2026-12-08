<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function errorResponsesUser(string $role): User
{
    return User::factory()->create([
        'id_rol' => Role::query()->firstOrCreate(['nombre' => $role], ['descripcion' => 'Rol para pruebas de errores.'])->id_rol,
    ]);
}

test('validation rules without a custom message answer in spanish with the field label', function () {
    $this->actingAs(errorResponsesUser('recepcionista'));

    $response = $this->post(route('clientes.store'), [
        'nombre' => ['no es texto'],
        'apellido' => 'Pérez',
        'telefono' => '871 576 6792',
        'correo' => 'cliente@example.com',
    ]);

    $response->assertSessionHasErrors(['nombre' => 'El campo nombre debe ser texto.']);
    $this->assertDatabaseCount('clientes', 0);
});

test('a json request without a session receives a spanish 401 message', function () {
    $this->getJson(route('clientes.search', ['q' => 'Ana']))
        ->assertUnauthorized()
        ->assertExactJson(['message' => 'Tu sesión terminó. Inicia sesión de nuevo para continuar.']);
});

test('a json 404 answers in spanish without revealing the model that was searched', function () {
    $this->actingAs(errorResponsesUser('mecanico'));

    $response = $this->getJson(route('autopartes.search', ['orden' => Str::lower((string) Str::ulid()), 'q' => 'balatas']));

    $response->assertNotFound()
        ->assertExactJson(['message' => 'El recurso solicitado no existe o ya no está disponible.']);
});

test('an unknown page renders the spanish 404 page', function () {
    $this->actingAs(errorResponsesUser('recepcionista'));

    $this->get('/pagina-que-no-existe')
        ->assertNotFound()
        ->assertSee('Página no encontrada')
        ->assertSee('Regresar al panel');
});
