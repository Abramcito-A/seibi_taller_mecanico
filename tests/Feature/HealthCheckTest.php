<?php

test('the health route responds 200 when the application and the database are up', function () {
    $this->get('/up')->assertOk();
});

test('the health route responds 500 without revealing the error when the database does not respond', function () {
    config([
        'app.debug' => false,
        'database.connections.base_caida' => [
            'driver' => 'sqlite',
            'database' => storage_path('framework/testing/no-existe/seibi.sqlite'),
        ],
        'database.default' => 'base_caida',
    ]);

    $this->get('/up')
        ->assertStatus(500)
        ->assertSee('Application experiencing problems')
        ->assertDontSee('no-existe');
});
