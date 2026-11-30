<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordRecoveryController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\CotizacionEnvioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiagnosticoController;
use App\Http\Controllers\EvidenciaController;
use App\Http\Controllers\FallaComunController;
use App\Http\Controllers\OrdenServicioController;
use App\Http\Controllers\PartSearchController;
use App\Http\Controllers\PortalCotizacionController;
use App\Http\Controllers\SecurityQuestionController;
use App\Http\Controllers\SeguimientoReparacionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserSessionController;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    // Segundo factor: código de un solo uso por correo o SMS después de una contraseña correcta.
    Route::get('/login/verificar', [TwoFactorChallengeController::class, 'create'])->name('login.two-factor');
    Route::middleware('throttle:two-factor')->group(function () {
        Route::post('/login/verificar', [TwoFactorChallengeController::class, 'store'])->name('login.two-factor.verify');
        Route::post('/login/verificar/reenviar', [TwoFactorChallengeController::class, 'resend'])->name('login.two-factor.resend');
    });

    // Recuperación de contraseña por correo, SMS, llamada o pregunta secreta; todas terminan en el mismo formulario.
    Route::get('/recuperar-contrasena', [PasswordRecoveryController::class, 'create'])->name('password.request');
    Route::get('/recuperar-contrasena/codigo', [PasswordRecoveryController::class, 'showCodeForm'])->name('password.code.form');
    Route::get('/recuperar-contrasena/pregunta', [PasswordRecoveryController::class, 'showSecurityQuestion'])->name('password.question.form');
    Route::get('/restablecer-contrasena/{token}', [NewPasswordController::class, 'create'])->name('password.reset');

    Route::middleware('throttle:password-recovery')->group(function () {
        Route::post('/recuperar-contrasena/correo', [PasswordRecoveryController::class, 'sendEmailLink'])->name('password.email');
        Route::post('/recuperar-contrasena/sms', [PasswordRecoveryController::class, 'sendSmsCode'])->name('password.sms.send');
        Route::post('/recuperar-contrasena/llamada', [PasswordRecoveryController::class, 'sendCallCode'])->name('password.call.send');
        Route::post('/recuperar-contrasena/codigo/verificar', [PasswordRecoveryController::class, 'verifyCode'])->name('password.code.verify');
        Route::post('/recuperar-contrasena/pregunta', [PasswordRecoveryController::class, 'startSecurityQuestion'])->name('password.question.start');
        Route::post('/recuperar-contrasena/pregunta/responder', [PasswordRecoveryController::class, 'answerSecurityQuestion'])->name('password.question.answer');
        Route::post('/restablecer-contrasena', [NewPasswordController::class, 'store'])->name('password.update');
    });
});

// Portal público de cotizaciones: acceso solo mediante el token privado del correo; sin IDs en la ruta.
Route::middleware(['portal.headers', 'throttle:portal-cotizaciones'])->group(function () {
    Route::get('/c/{token}', [PortalCotizacionController::class, 'show'])->name('portal.cotizaciones.show');
    Route::post('/c/{token}/decision', [PortalCotizacionController::class, 'decide'])->name('portal.cotizaciones.decide');
});

// Fotografías publicadas del seguimiento: mismo token privado, identificadas por una referencia aleatoria (no por id).
Route::middleware(['portal.headers', 'throttle:portal-fotos'])->group(function () {
    Route::get('/c/{token}/fotos/{reference}', [PortalCotizacionController::class, 'photo'])->name('portal.cotizaciones.foto');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Pregunta secreta del propio usuario: obligatoria en el primer acceso, editable después.
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/mi-cuenta/pregunta-secreta', [SecurityQuestionController::class, 'edit'])->name('security-question.edit');
    Route::put('/mi-cuenta/pregunta-secreta', [SecurityQuestionController::class, 'update'])->name('security-question.update');
});

// «mechanic.assigned»: un mecánico solo entra a las órdenes ({orden}) que la recepción le asignó.
// «security.question»: mientras el usuario no defina su pregunta secreta, se le pide antes de continuar.
Route::middleware(['auth', 'active', 'security.question', 'mechanic.assigned'])->group(function () {
    Route::middleware('role:administrador,mecanico,recepcionista')->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/ordenes', [OrdenServicioController::class, 'index'])->name('ordenes.index');
    });

    // El mecánico no consulta clientes ni vehículos sueltos: los ve dentro de sus órdenes asignadas.
    Route::middleware('role:administrador,recepcionista')->group(function () {
        Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
        Route::get('/clientes/buscar', [ClienteController::class, 'search'])->name('clientes.search');
        Route::get('/vehiculos', [VehiculoController::class, 'index'])->name('vehiculos.index');
    });

    Route::middleware('role:recepcionista')->group(function () {
        Route::get('/clientes/create', [ClienteController::class, 'create'])->name('clientes.create');
        Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
        Route::get('/clientes/{cliente}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');
        Route::match(['PUT', 'PATCH'], '/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');

        Route::get('/vehiculos/create', [VehiculoController::class, 'create'])->name('vehiculos.create');
        Route::post('/vehiculos', [VehiculoController::class, 'store'])->name('vehiculos.store');
        Route::get('/vehiculos/{vehiculo}/edit', [VehiculoController::class, 'edit'])->name('vehiculos.edit');
        Route::match(['PUT', 'PATCH'], '/vehiculos/{vehiculo}', [VehiculoController::class, 'update'])->name('vehiculos.update');

        Route::get('/ordenes/create', [OrdenServicioController::class, 'create'])->name('ordenes.create');
        Route::post('/ordenes', [OrdenServicioController::class, 'store'])->name('ordenes.store');
        Route::get('/ordenes/{orden}/edit', [OrdenServicioController::class, 'edit'])->name('ordenes.edit');
        Route::match(['PUT', 'PATCH'], '/ordenes/{orden}', [OrdenServicioController::class, 'update'])->name('ordenes.update');
    });

    Route::middleware('role:administrador,recepcionista')->group(function () {
        Route::get('/clientes/{cliente}', [ClienteController::class, 'show'])->name('clientes.show');
        Route::get('/vehiculos/{vehiculo}', [VehiculoController::class, 'show'])->name('vehiculos.show');
    });

    Route::middleware('role:administrador,mecanico,recepcionista')->group(function () {
        Route::get('/ordenes/{orden}', [OrdenServicioController::class, 'show'])->name('ordenes.show');
        Route::get('/ordenes/{orden}/evidencias/{evidencia}', [EvidenciaController::class, 'show'])->name('ordenes.evidencias.show');
        Route::get('/ordenes/{orden}/diagnosticos/estado/{envio_uuid}', [DiagnosticoController::class, 'submissionStatus'])
            ->name('diagnosticos.submission-status');
    });

    Route::middleware('role:mecanico')->group(function () {
        Route::post('/ordenes/{orden}/iniciar-diagnostico', [OrdenServicioController::class, 'iniciarDiagnostico'])
            ->name('ordenes.iniciar-diagnostico');
        Route::get('/ordenes/{orden}/cotizaciones/create', [CotizacionController::class, 'create'])
            ->name('cotizaciones.create');
        Route::post('/ordenes/{orden}/cotizaciones', [CotizacionController::class, 'store'])
            ->name('cotizaciones.store');
        Route::get('/ordenes/{orden}/cotizaciones/{cotizacion}/edit', [CotizacionController::class, 'edit'])
            ->name('cotizaciones.edit');
        Route::match(['PUT', 'PATCH'], '/ordenes/{orden}/cotizaciones/{cotizacion}', [CotizacionController::class, 'update'])
            ->name('cotizaciones.update');
        Route::delete('/ordenes/{orden}/cotizaciones/{cotizacion}', [CotizacionController::class, 'destroy'])
            ->name('cotizaciones.destroy');
        Route::post('/ordenes/{orden}/cotizaciones/{cotizacion}/enviar', [CotizacionEnvioController::class, 'send'])
            ->name('cotizaciones.enviar');
        Route::post('/ordenes/{orden}/cotizaciones/{cotizacion}/reenviar', [CotizacionEnvioController::class, 'resend'])
            ->name('cotizaciones.reenviar');
        Route::post('/ordenes/{orden}/cotizaciones/{cotizacion}/nueva-version', [CotizacionEnvioController::class, 'createVersion'])
            ->name('cotizaciones.nueva-version');
        Route::post('/ordenes/{orden}/cotizaciones/{cotizacion}/seguimiento', [CotizacionEnvioController::class, 'followUp'])
            ->name('cotizaciones.seguimiento');
        Route::get('/ordenes/{orden}/autopartes/buscar', [PartSearchController::class, 'search'])
            ->name('autopartes.search');
        Route::get('/ordenes/{orden}/autopartes/oferta/detalles', [PartSearchController::class, 'offerDetails'])
            ->name('autopartes.details');
        Route::post('/ordenes/{orden}/cotizaciones/{cotizacion}/autopartes/agregar', [PartSearchController::class, 'addOffer'])
            ->name('autopartes.add');
        Route::post('/ordenes/{orden}/seguimiento/avances', [SeguimientoReparacionController::class, 'storeUpdate'])
            ->name('seguimiento.avances.store');
        Route::post('/ordenes/{orden}/seguimiento/revision-final', [SeguimientoReparacionController::class, 'storeFinalReview'])
            ->name('seguimiento.revision-final.store');
        Route::post('/ordenes/{orden}/seguimiento/avances/{actualizacion}/publicar', [SeguimientoReparacionController::class, 'publish'])
            ->name('seguimiento.avances.publicar');
        Route::post('/ordenes/{orden}/seguimiento/etapa', [SeguimientoReparacionController::class, 'transition'])
            ->name('seguimiento.etapa');
        Route::post('/ordenes/{orden}/seguimiento/accesos/{acceso}/revocar', [SeguimientoReparacionController::class, 'revokeAccess'])
            ->name('seguimiento.accesos.revocar');
        Route::get('/ordenes/{orden}/diagnosticos/create', [DiagnosticoController::class, 'create'])
            ->name('diagnosticos.create');
        Route::post('/ordenes/{orden}/diagnosticos', [DiagnosticoController::class, 'store'])
            ->name('diagnosticos.store');
        Route::post('/ordenes/{orden}/diagnosticos/confirmar-nuevo/{token}', [DiagnosticoController::class, 'confirmNew'])
            ->name('diagnosticos.confirm-new');
        Route::post('/ordenes/{orden}/diagnosticos/descartar-cambios/{token}/{diagnostico}', [DiagnosticoController::class, 'discardChanges'])
            ->name('diagnosticos.discard-changes');
        Route::get('/ordenes/{orden}/diagnosticos/{diagnostico}/edit', [DiagnosticoController::class, 'edit'])
            ->name('diagnosticos.edit');
        Route::match(['PUT', 'PATCH'], '/ordenes/{orden}/diagnosticos/{diagnostico}', [DiagnosticoController::class, 'update'])
            ->name('diagnosticos.update');
    });

    Route::middleware('role:administrador,mecanico,recepcionista')->group(function () {
        Route::get('/ordenes/{orden}/cotizaciones', [CotizacionController::class, 'index'])->name('cotizaciones.index');
        Route::get('/ordenes/{orden}/cotizaciones/{cotizacion}', [CotizacionController::class, 'show'])->name('cotizaciones.show');

        // Sesiones abiertas del propio usuario en otros dispositivos.
        Route::get('/mi-cuenta/sesiones', [UserSessionController::class, 'index'])->name('sesiones.index');
        Route::delete('/mi-cuenta/sesiones/otras', [UserSessionController::class, 'destroyOthers'])->name('sesiones.destroy-others');
        Route::delete('/mi-cuenta/sesiones/{reference}', [UserSessionController::class, 'destroy'])
            ->where('reference', '[a-f0-9]{64}')
            ->name('sesiones.destroy');
    });

    Route::middleware('role:administrador')->group(function () {
        Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/create', [UserController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{usuario}/edit', [UserController::class, 'edit'])->name('usuarios.edit');
        Route::match(['PUT', 'PATCH'], '/usuarios/{usuario}', [UserController::class, 'update'])->name('usuarios.update');
        Route::patch('/usuarios/{usuario}/activo', [UserController::class, 'toggleActive'])->name('usuarios.toggle-active');
        Route::delete('/usuarios/{usuario}/sesiones', [UserController::class, 'closeSessions'])->name('usuarios.close-sessions');

        Route::get('/fallas-comunes', [FallaComunController::class, 'index'])->name('fallas-comunes.index');
        Route::get('/fallas-comunes/create', [FallaComunController::class, 'create'])->name('fallas-comunes.create');
        Route::post('/fallas-comunes', [FallaComunController::class, 'store'])->name('fallas-comunes.store');
        Route::get('/fallas-comunes/{falla}/edit', [FallaComunController::class, 'edit'])->name('fallas-comunes.edit');
        Route::match(['PUT', 'PATCH'], '/fallas-comunes/{falla}', [FallaComunController::class, 'update'])->name('fallas-comunes.update');
        Route::patch('/fallas-comunes/{falla}/activa', [FallaComunController::class, 'toggleActive'])->name('fallas-comunes.toggle-active');
    });
});
