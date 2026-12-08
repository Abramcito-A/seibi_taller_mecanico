# 📋 Casos de Prueba — SEIBI

Casos de prueba de los flujos principales y de la seguridad. Cada caso se ejecutó **manualmente en navegador** (Edge, escritorio y celular) o **de forma automatizada** (columna «Prueba automatizada»), según se indica. Plan y criterios en [PRUEBAS.md](PRUEBAS.md); defectos en [REGISTRO_DE_DEFECTOS.md](REGISTRO_DE_DEFECTOS.md).

**Última ejecución:** 07/12/2026 · rama `feature/rubrica3-calidad` · 498 pruebas automatizadas aprobadas (CP-35 a CP-37 agregados en el Sprint 8).
**Estado:** ✅ Aprobado · ❌ Fallido · ⏸️ Bloqueado.

## Resumen

| Módulo | Casos | Aprobados |
| :--- | :---: | :---: |
| Autenticación y MFA | 6 | 6 |
| Recuperación de contraseña | 5 | 5 |
| Usuarios y sesiones | 4 | 4 |
| Clientes y vehículos | 3 | 3 |
| Recepción y diagnóstico | 4 | 4 |
| Cotización y portal del cliente | 4 | 4 |
| Reparación | 2 | 2 |
| Seguridad | 9 | 9 |
| **Total** | **37** | **37** |

---

## 1. Autenticación y MFA

| ID | Descripción | Precondiciones | Pasos | Resultado esperado | Resultado obtenido | Estado | Prueba automatizada |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| CP-01 | Inicio de sesión con segundo factor | Cuenta activa con pregunta secreta | 1. Abrir `/login`. 2. Escribir correo y contraseña correctos. 3. Capturar el código del correo. | Tras la contraseña se pide el código; con el código correcto entra al panel. | Igual al esperado. | ✅ | `AuthenticationTest`, `TwoFactorAuthenticationTest` |
| CP-02 | Contraseña incorrecta | Cuenta activa | 1. Escribir el correo y una contraseña errónea. | Mensaje genérico «El correo o la contraseña no son válidos»; sin sesión. | Igual al esperado; queda en la bitácora de seguridad. | ✅ | `AuthenticationTest`, `SecurityAuditLogTest` |
| CP-03 | Bloqueo por intentos | Cuenta activa | 1. Fallar 5 veces la contraseña. 2. Intentar una sexta vez. | «Demasiados intentos. Espera N segundos». | Igual al esperado. | ✅ | `AuthenticationTest` |
| CP-04 | Código incorrecto o vencido | Contraseña ya validada | 1. Capturar un código erróneo 5 veces. 2. Capturar el correcto. | Error en cada intento; tras 5 el código se invalida. Pasados 10 minutos la verificación vence. | Igual al esperado. | ✅ | `TwoFactorAuthenticationTest` |
| CP-05 | Reenvío del código por SMS | Cuenta con celular | 1. En «Verifica que eres tú», presionar **Enviar por SMS**. 2. Capturar el código del SMS. | Llega un SMS con un código nuevo y permite entrar. | Igual al esperado (SMS simulado en el log). | ✅ | `TwoFactorAuthenticationTest` |
| CP-06 | Primer acceso con pregunta secreta | Cuenta nueva creada por el administrador | 1. Iniciar sesión. 2. Intentar abrir el panel. 3. Elegir pregunta y respuesta. | Redirige a «Pregunta secreta»; tras guardarla entra al panel. Después ya no puede verla ni cambiarla. | Igual al esperado. | ✅ | `UserManagementTest` |

## 2. Recuperación de contraseña

| ID | Descripción | Precondiciones | Pasos | Resultado esperado | Resultado obtenido | Estado | Prueba automatizada |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| CP-07 | Recuperación por correo | Cuenta activa | 1. «¿Olvidaste tu contraseña?» → Correo. 2. Abrir el enlace. 3. Crear la contraseña nueva. 4. Entrar con ella. | Enlace de 60 minutos y un solo uso; se cierran las demás sesiones. | Igual al esperado. | ✅ | `PasswordRecoveryTest`, `UserSessionTest` |
| CP-08 | Recuperación por SMS | Cuenta con celular | 1. Elegir **Mensaje SMS**. 2. Capturar el código. 3. Crear la contraseña. | Código de 6 dígitos, 10 minutos y 5 intentos. | Igual al esperado. | ✅ | `PasswordRecoveryTest` |
| CP-09 | Recuperación por llamada | Cuenta con celular | 1. Elegir **Llamada telefónica**. 2. Escuchar el código. 3. Capturarlo. | La llamada dicta el código dos veces; con él se crea la contraseña. | Igual al esperado (llamada simulada en el log; Twilio probado con HTTP simulado). | ✅ | `PasswordRecoveryTest` |
| CP-10 | Recuperación por pregunta secreta | Cuenta con pregunta | 1. Elegir **Pregunta secreta**. 2. Responder con mayúsculas y acentos distintos. | Acepta la respuesta sin importar mayúsculas, acentos ni espacios; 5 errores la bloquean 15 minutos. | Igual al esperado. | ✅ | `PasswordRecoveryTest` |
| CP-11 | Correo no registrado o cuenta desactivada | — | 1. Pedir recuperación con un correo que no existe. | El mismo mensaje que para una cuenta real; no se envía nada. | Igual al esperado. | ✅ | `PasswordRecoveryTest` |

## 3. Usuarios y sesiones

| ID | Descripción | Precondiciones | Pasos | Resultado esperado | Resultado obtenido | Estado | Prueba automatizada |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| CP-12 | Alta de usuario por el administrador | Sesión de administrador | 1. Nuevo usuario. 2. Capturar celular inválido. 3. Corregirlo y elegir rol. | El celular inválido muestra un error; el rol no viene preseleccionado; la cuenta queda sin pregunta secreta. | Igual al esperado. | ✅ | `UserManagementTest` |
| CP-13 | Solo el administrador gestiona usuarios | Sesión de recepcionista | 1. Intentar crear un usuario. | 403. | Igual al esperado. | ✅ | `UserManagementTest` |
| CP-14 | Mis sesiones en dos dispositivos | Misma cuenta en computadora y celular | 1. En la computadora abrir **Mis sesiones**. 2. **Cerrar las demás sesiones**. 3. Usar el celular. | Lista ambos dispositivos; el celular vuelve al inicio de sesión y la computadora sigue dentro. | Igual al esperado. | ✅ | `UserSessionTest` |
| CP-15 | El administrador cierra las sesiones de un usuario | Usuario con sesiones abiertas | 1. Editar usuario → **Cerrar sus sesiones**. | Se cierran todas sus sesiones; desactivar la cuenta también las cierra. | Igual al esperado. | ✅ | `UserSessionTest` |

## 4. Clientes y vehículos

| ID | Descripción | Precondiciones | Pasos | Resultado esperado | Resultado obtenido | Estado | Prueba automatizada |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| CP-16 | Alta de cliente con teléfono inválido | Sesión de recepcionista | 1. Nuevo cliente con teléfono `87-1abc`. 2. Corregir a `871 123 4567`. | Error de validación; después se guarda. | Igual al esperado (DEF-03 corregido). | ✅ | `ClienteTest` |
| CP-17 | Alta de vehículo | Cliente registrado | 1. Nuevo vehículo con placas `abc-12-34` y kilometraje negativo. 2. Corregir el kilometraje. | Error por kilometraje negativo; placas y VIN se guardan en mayúsculas. | Igual al esperado. | ✅ | `VehiculoTest` |
| CP-18 | Filtro de vehículos por cliente | Varios clientes con vehículos | 1. Vehículos → filtrar por un cliente. | Solo sus vehículos; la URL usa el ULID del cliente. | Igual al esperado. | ✅ | `VehiculoTest`, `PublicRouteKeysTest` |

## 5. Recepción y diagnóstico

| ID | Descripción | Precondiciones | Pasos | Resultado esperado | Resultado obtenido | Estado | Prueba automatizada |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| CP-19 | Nueva recepción con fotos | Cliente con vehículo; mecánico activo | 1. Buscar al cliente. 2. Elegir mecánico y fallas comunes. 3. **Tomar foto** y describirla. 4. Guardar. | Orden «Recibida» asignada; la foto se reduce y se guarda con su descripción; sin descripción no deja guardar. | Igual al esperado. | ✅ | `OrdenServicioTest`, `FlujoCompletoTest` |
| CP-20 | Foto grande desde el celular | Foto de 5.4 MB | 1. **Tomar foto** en el diagnóstico. | Se reduce en el navegador (627 KB) y se guarda. | Igual al esperado (DEF-12 corregido). | ✅ | Manual |
| CP-21 | Diagnóstico por el mecánico asignado | Orden recibida asignada | 1. **Iniciar diagnóstico**. 2. **Registrar diagnóstico** con foto. | La orden pasa a «En diagnóstico»; aparece **Crear cotización**. | Igual al esperado (DEF-04 corregido). | ✅ | `OrdenServicioTest` |
| CP-22 | Mecánico ajeno | Orden asignada a otro mecánico | 1. Abrir la orden por su URL. | 404 (no revela que existe). | Igual al esperado. | ✅ | `OrdenServicioTest`, `PublicRouteKeysTest` |

## 6. Cotización y portal del cliente

| ID | Descripción | Precondiciones | Pasos | Resultado esperado | Resultado obtenido | Estado | Prueba automatizada |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| CP-23 | Cotización con totales exactos | Orden con diagnóstico | 1. Crear cotización con pieza ($780.50) y mano de obra (1.5 h × $400). | Total $1,380.50; abrir de nuevo «Nueva cotización» no duplica el borrador. | Igual al esperado (DEF-02 corregido). | ✅ | `CotizacionTest`, `FlujoCompletoTest` |
| CP-24 | Envío al cliente | Cotización con prioridades | 1. **Enviar cotización**. | Correo con enlace privado; la cotización pasa a «Enviada». | Igual al esperado. | ✅ | `FlujoCompletoTest` |
| CP-25 | Autorización total desde el portal | Enlace vigente | 1. Abrir el enlace. 2. Autorizar todo. 3. Confirmar. | Cotización «Autorizada»; se crean los trabajos de reparación. | Igual al esperado. | ✅ | `FlujoCompletoTest` |
| CP-26 | Rechazo de un concepto necesario | Enlace vigente | 1. Rechazar un concepto «Necesario». 2. Intentar revisar sin confirmar el riesgo. 3. Confirmarlo. | Advertencia de riesgo; no deja continuar sin confirmarla; queda «Autorizada parcialmente». | Igual al esperado. | ✅ | Manual |

## 7. Reparación

| ID | Descripción | Precondiciones | Pasos | Resultado esperado | Resultado obtenido | Estado | Prueba automatizada |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| CP-27 | Avances, revisión final y vehículo listo | Cotización autorizada | 1. **Iniciar reparación**. 2. Avances «En proceso» y «Completado» (publicados). 3. Revisión final. 4. **Marcar listo para entrega**. | No permite marcar listo sin revisión final; al final la orden queda «Lista para entrega». | Igual al esperado. | ✅ | `FlujoCompletoTest` |
| CP-28 | Lo que ve el cliente | Avances internos y publicados | 1. Abrir el enlace del cliente. | Ve «listo para entrega» y los avances publicados; **no** ve los internos. | Igual al esperado. | ✅ | `FlujoCompletoTest` |

## 8. Seguridad

| ID | Descripción | Precondiciones | Pasos | Resultado esperado | Resultado obtenido | Estado | Prueba automatizada |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| CP-29 | XSS guardado | Sesión de recepcionista | 1. Registrar un cliente llamado `<script>alert("xss")</script>`. 2. Abrir su ficha, los listados y el portal de una cotización con el mismo texto. | El texto se muestra escapado; nunca se ejecuta. | Igual al esperado. | ✅ | `SecurityInjectionTest` |
| CP-30 | Inyección SQL en buscadores | Datos registrados | 1. Buscar `' OR '1'='1`, `'; DROP TABLE clientes; --` y un `UNION SELECT` en clientes, vehículos y órdenes. | Sin errores ni resultados filtrados; las tablas quedan intactas. | Igual al esperado. | ✅ | `SecurityInjectionTest` |
| CP-31 | Inyección en el login y en la URL | — | 1. Iniciar sesión con `' OR 1=1 --`. 2. Abrir `/ordenes/1 OR 1=1` y `/ordenes/../../.env`. | Error de validación sin sesión; las URLs responden 404. | Igual al esperado. | ✅ | `SecurityInjectionTest` |
| CP-32 | CSRF | Producción | 1. Enviar el formulario de inicio de sesión sin token. | 419. | Igual al esperado. | ✅ | `SecurityInjectionTest` |
| CP-33 | Enumeración de registros | Orden existente | 1. Abrir `/ordenes/<número>`. | 404; las URLs usan ULID. | Igual al esperado. | ✅ | `PublicRouteKeysTest` |
| CP-34 | Cabeceras y HTTPS en producción | `https://seibi.sbs` | 1. Abrir el sitio por HTTP y revisar las cabeceras. 2. Pedir `/.env`. | Redirección a HTTPS; CSP, HSTS y `X-Frame-Options` presentes; cookies `secure` y `httponly`; `.env` responde 403. | Igual al esperado. | ✅ | `SecurityHeadersTest` y verificación manual |
| CP-35 | Política de contraseñas | Sesión de administrador; enlace de recuperación válido | 1. Crear un usuario con la contraseña `contrasena`. 2. Editar otro con `contrasenalarga2026`. 3. Restablecer una contraseña con `Corta-2026!`, `contrasena-larga-2026!`, `Contrasena-Larga-Sin!` y `ContrasenaLarga2026`. | Cada intento se rechaza con el motivo (menos de 12 caracteres, sin mayúsculas, sin números o sin símbolos) y la contraseña no cambia. `Contrasena-Nueva-2026!` sí se acepta. | Igual al esperado (prueba automatizada). | ✅ | `PasswordRecoveryTest`, `UserManagementTest` |
| CP-36 | Errores sin detalles internos | Sesión iniciada | 1. Pedir por `fetch` una cotización inexistente. 2. Pedir una ruta interna sin sesión. 3. Abrir una URL inexistente en el navegador. 4. Enviar un dato de tipo incorrecto. | JSON 404 «El recurso solicitado no existe…» sin el nombre del modelo; JSON 401 en español; página 404 propia con botón para volver; mensaje de validación en español. | Igual al esperado (prueba automatizada). | ✅ | `ErrorResponsesTest` |
| CP-37 | Salud del sistema (`/up`) | Sistema en marcha | 1. Abrir `/up`. 2. Simular que la base de datos no responde y abrir `/up` de nuevo. | 200 con la base disponible; 500 «Application experiencing problems» sin mostrar el error cuando no responde. | Igual al esperado (prueba automatizada). | ✅ | `HealthCheckTest` |
