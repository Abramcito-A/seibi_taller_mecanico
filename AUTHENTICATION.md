# Acceso interno de SEIBI

SEIBI utiliza el guard web de sesiones de Laravel con verificación en dos pasos. El acceso es exclusivo para cuentas internas; no hay registro web. Las sesiones se guardan en la base de datos y caducan tras 120 minutos de inactividad (`SESSION_LIFETIME`). El detalle de cada flujo está en la sección 26 del [README](README.md#26-autenticación-sesiones-y-recuperación-de-contraseñas).

## Preparar roles y crear cuentas

En una instalación nueva, ejecuta las migraciones y crea los roles:

```powershell
php artisan migrate
php artisan db:seed --class=RoleSeeder
```

Para crear el primer administrador, ejecuta el comando desde la raíz del proyecto y responde a sus preguntas:

```powershell
php artisan seibi:user:create
```

El comando solicita nombre, correo, rol existente y contraseña oculta dos veces. La contraseña debe tener al menos 12 caracteres, mayúsculas, minúsculas, números y símbolos. Nunca imprime la contraseña. Para crear una cuenta inicialmente inactiva:

```powershell
php artisan seibi:user:create --inactive
```

Las demás cuentas las crea el administrador en *Gestión de usuarios*: nombre, correo, **celular**, rol y contraseña inicial. El rol no viene preseleccionado. `php artisan db:seed` también ejecuta `RoleSeeder`, pero no crea usuarios.

## Primer acceso

1. El usuario escribe su correo y su contraseña.
2. Recibe un código de 6 dígitos en su correo (o lo pide por SMS si tiene celular) y lo captura.
3. Antes de usar el sistema elige su **pregunta secreta**. El administrador nunca conoce la respuesta; solo puede reactivarla desde *Editar usuario* para que el usuario elija otra en su siguiente acceso.

## Verificación en dos pasos (MFA)

- Tras una contraseña correcta, la sesión queda pendiente y se envía un código al correo; el usuario puede reenviarlo al correo o por SMS.
- El código vence en 10 minutos, se invalida al usarse o tras 5 intentos fallidos, y la verificación pendiente caduca a los 10 minutos.
- `SEIBI_MFA_ENABLED=true` es el valor por defecto. Desactívalo solo en desarrollo local cuando no puedas recibir correos ni SMS.

## Recuperación de contraseña

Desde «¿Olvidaste tu contraseña?» en el inicio de sesión:

| Método | Requisito |
| :--- | :--- |
| Correo electrónico | Cuenta activa. El enlace vence en 60 minutos. |
| SMS | Celular registrado. Código de 6 dígitos, 10 minutos. |
| Llamada telefónica | Celular registrado. La llamada dicta el código dos veces. |
| Pregunta secreta | Pregunta configurada en el primer acceso. |

Al crear la contraseña nueva se cierran todas las sesiones de la cuenta. Las cuentas desactivadas no se pueden recuperar, y las respuestas no revelan si un correo está registrado.

## Sesiones en varios dispositivos

- Cada usuario ve sus sesiones abiertas en **Mis sesiones** (ícono de la cabecera) y puede cerrar una o todas las demás.
- El administrador ve cuántas sesiones tiene una cuenta en *Editar usuario* y puede cerrarlas.
- Cambiar la contraseña, recuperarla o desactivar la cuenta cierra sus sesiones automáticamente.

## Proveedores de SMS y llamadas

| Variable | Desarrollo | Producción |
| :--- | :--- | :--- |
| `SEIBI_SMS_DRIVER` | `log`: el SMS se escribe en `storage/logs/laravel.log` | `brevo` con `BREVO_API_KEY` y `BREVO_SMS_SENDER` |
| `SEIBI_VOICE_DRIVER` | `log`: la llamada se escribe en el log | `twilio` con `TWILIO_ACCOUNT_SID`, `TWILIO_AUTH_TOKEN` y `TWILIO_FROM` |

En desarrollo local con SMTP real, el guardia de correo solo entrega a `SEIBI_TEST_RECIPIENT`. Si el código de acceso va a otra cuenta, el correo se cancela y el código se escribe en `storage/logs/laravel.log` («Código de acceso no entregable por correo en desarrollo local») para que puedas entrar. Esto solo ocurre con `APP_ENV=local`; en producción los códigos nunca se registran.

## Producción

Despliega únicamente detrás de HTTPS y configura `SESSION_SECURE_COOKIE=true` y `SESSION_ENCRYPT=true`. En desarrollo HTTP local, deja `SESSION_SECURE_COOKIE` sin establecer o en `false`; `config/session.php` activa la opción por defecto cuando `APP_ENV=production` y conserva `http_only=true` y `same_site=lax`. Con HTTPS en producción, todas las páginas envían además HSTS. No guardes estas variables en el repositorio ni copies secretos a `.env.example`.
