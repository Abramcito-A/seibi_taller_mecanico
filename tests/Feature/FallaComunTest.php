<?php

use App\Models\FallaComun;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function commonFailureUser(string $roleName): User
{
    $role = Role::query()->firstOrCreate(
        ['nombre' => $roleName],
        ['descripcion' => 'Rol para pruebas de fallas comunes.'],
    );

    return User::factory()->create(['id_rol' => $role->id_rol]);
}

test('the catalog starts with common failures ready for reception', function () {
    expect(FallaComun::query()->activas()->pluck('nombre'))->toContain('Ruido al frenar', 'No enciende');
});

test('an administrator adds, renames and hides common failures', function () {
    $this->actingAs(commonFailureUser('administrador'));

    $this->post(route('fallas-comunes.store'), ['nombre' => '  Falla   en  luces  '])
        ->assertRedirect(route('fallas-comunes.index'));
    $falla = FallaComun::query()->where('nombre', 'Falla en luces')->firstOrFail();
    expect($falla->activa)->toBeTrue();

    $this->post(route('fallas-comunes.store'), ['nombre' => 'Falla en luces'])
        ->assertSessionHasErrors(['nombre' => 'Esa falla ya existe en el catálogo.']);

    $this->put(route('fallas-comunes.update', $falla), ['nombre' => 'Falla en luces delanteras', 'activa' => '1'])
        ->assertRedirect(route('fallas-comunes.index'));
    expect($falla->fresh()->nombre)->toBe('Falla en luces delanteras');

    $this->patch(route('fallas-comunes.toggle-active', $falla))->assertRedirect();
    expect($falla->fresh()->activa)->toBeFalse()
        ->and(FallaComun::query()->activas()->pluck('nombre'))->not->toContain('Falla en luces delanteras');

    $this->get(route('fallas-comunes.index'))->assertOk()->assertSee('Falla en luces delanteras')->assertSee('Oculta');
});

test('only administrators manage the common failure catalog', function (string $roleName) {
    $falla = FallaComun::query()->firstOrFail();
    $this->actingAs(commonFailureUser($roleName));

    $this->get(route('fallas-comunes.index'))->assertForbidden();
    $this->post(route('fallas-comunes.store'), ['nombre' => 'No autorizada'])->assertForbidden();
    $this->patch(route('fallas-comunes.toggle-active', $falla))->assertForbidden();

    expect(FallaComun::query()->where('nombre', 'No autorizada')->exists())->toBeFalse()
        ->and($falla->fresh()->activa)->toBeTrue();
})->with(['recepcionista', 'mecanico']);
