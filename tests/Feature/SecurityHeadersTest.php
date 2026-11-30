<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

/**
 * Carpeta public aislada: la CSP depende de que exista public/hot (servidor de Vite), no del equipo que corre las pruebas.
 */
function isolatedPublicPath(bool $withViteHotFile): void
{
    $path = storage_path('framework/testing/public-'.($withViteHotFile ? 'vite' : 'build'));
    File::ensureDirectoryExists($path);
    File::delete($path.'/hot');
    if ($withViteHotFile) {
        File::put($path.'/hot', 'http://[::1]:5173');
    }

    app()->usePublicPath($path);
}

test('every page is served with the security headers', function (string $page) {
    isolatedPublicPath(withViteHotFile: false);
    if ($page === 'panel') {
        $this->actingAs(User::factory()->create());
    }

    $response = $this->get($page === 'panel' ? route('dashboard') : route('login'));

    $response->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(self), microphone=(), geolocation=(), payment=(), usb=()');

    expect((string) $response->headers->get('Content-Security-Policy'))
        ->toContain("default-src 'self'")
        ->toContain("frame-ancestors 'none'")
        ->toContain("form-action 'self'")
        ->toContain("object-src 'none'");
})->with(['inicio de sesión' => 'login', 'panel interno' => 'panel']);

test('the CSP is left out while the Vite dev server is running', function () {
    isolatedPublicPath(withViteHotFile: true);

    $this->get(route('login'))
        ->assertHeaderMissing('Content-Security-Policy')
        ->assertHeader('X-Frame-Options', 'DENY');
});

test('the customer portal keeps its stricter referrer policy', function () {
    $this->get(route('portal.cotizaciones.show', ['token' => str_repeat('a', 43)]))
        ->assertHeader('Referrer-Policy', 'no-referrer')
        ->assertHeader('X-Frame-Options', 'DENY');
});

test('HSTS is only sent in production over HTTPS', function () {
    $this->get(route('login'))->assertHeaderMissing('Strict-Transport-Security');

    $this->app['env'] = 'production';

    $this->get('https://seibi.test/login')
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
});
