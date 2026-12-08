# 🧪 Plan de Pruebas — SEIBI

Plan de pruebas del sistema SEIBI: qué se prueba, cómo, con qué herramientas, con qué criterios se acepta una versión y dónde quedan las evidencias.

**Estado actual:** 498 pruebas automatizadas y 1,696 verificaciones, todas aprobadas (187 unitarias y 311 de funcionalidad), ejecutadas en PHP 8.4 y 8.5. Documentos relacionados: [casos de prueba](CASOS_DE_PRUEBA.md), [registro de defectos](REGISTRO_DE_DEFECTOS.md) y [manual de usuario](MANUAL_USUARIO.md).

---

## 1. Objetivos

1. Verificar que los flujos del taller (recepción, diagnóstico, cotización, autorización del cliente, reparación y entrega) funcionan de punta a punta con datos reales en MySQL.
2. Proteger las reglas que afectan dinero o decisiones del cliente: importes en centavos, autorización por concepto, versiones e integridad de la cotización.
3. Comprobar la seguridad: autenticación con segundo factor, recuperación de contraseña, permisos por rol, rutas protegidas, sesiones, y resistencia a XSS, inyección SQL y CSRF.
4. Detectar regresiones automáticamente en cada Pull Request y antes de cada despliegue.
5. Registrar los defectos encontrados, su severidad y su corrección.

## 2. Alcance

| Incluido | Excluido (y por qué) |
| :--- | :--- |
| Modelos, servicios y reglas de negocio (`app/`). | Código de terceros (Laravel, paquetes de `vendor/`). |
| Todas las rutas HTTP del panel, del portal del cliente y de la recuperación de contraseña. | Entrega real de SMS (Brevo) y llamadas (Twilio): se prueba con dobles y respuestas HTTP simuladas, sin costo. |
| Base de datos: migraciones, relaciones, transacciones y consultas. | Disponibilidad de SerpApi: se simula con `Http::fake()`; nunca se llama a la API real. |
| Seguridad de la aplicación (OWASP Top 10). | Pruebas de carga y de penetración externa. |
| Interfaz en navegador real (escritorio y celular), de forma manual y documentada. | Compatibilidad con navegadores antiguos (se exige uno actualizado). |

## 3. Estrategia y tipos de prueba

| Tipo | Dónde | Qué verifica | Automatizada |
| :--- | :--- | :--- | :---: |
| **Unitarias** | `tests/Unit` | Reglas aisladas: cálculos, máquinas de estado, tokens, clasificación de autopartes, guardia de correo. Sin base de datos. | ✅ |
| **Integración** (frontend ↔ backend ↔ BD) | `tests/Feature` | Cada petición HTTP atraviesa rutas, middleware, validación, controladores, servicios y MySQL real, y se verifica la respuesta (HTML o JSON) y el estado guardado. | ✅ |
| **Funcionales / E2E** | `tests/Feature/FlujoCompletoTest.php` y la simulación en navegador (sección 10) | El caso de uso principal completo con los tres roles y el portal del cliente. | ✅ y manual |
| **Seguridad** | `tests/Feature/Security*`, `TwoFactor*`, `PasswordRecovery*`, `UserSession*`, `PublicRouteKeys*`, `RoleAccess*` | Autenticación, autorización, rutas, sesiones, tokens, cabeceras, XSS, inyección SQL y CSRF (matriz en la sección 11). | ✅ |
| **Regresión** | GitHub Actions (`ci.yml`) | La suite completa en PHP 8.4 y 8.5 en cada Pull Request y antes de cada despliegue. | ✅ |
| **Humo en producción** | `https://seibi.sbs/up` | Tras cada despliegue; si falla, se regresa a la versión anterior automáticamente. | ✅ |

## 4. Ambientes

| Ambiente | Base de datos | Uso |
| :--- | :--- | :--- |
| Local | `seibi_db` (MySQL 8) | Desarrollo y pruebas manuales. |
| Pruebas automatizadas | `seibi_db_test` (MySQL 8), recreada en cada prueba con `RefreshDatabase` | Suite automatizada local (`phpunit.xml`). |
| CI | MySQL 8.4 en un contenedor de GitHub Actions | Suite en cada Pull Request, con reporte de cobertura. |
| Producción | `seibi` en el VPS de Hetzner | Comprobación de `/up` tras cada despliegue. |

## 5. Herramientas

| Herramienta | Uso |
| :--- | :--- |
| **Pest 5** (sobre PHPUnit) | Framework de pruebas unitarias y de funcionalidad. |
| **Laravel testing** | Peticiones HTTP simuladas, `RefreshDatabase`, factories, `Mail::fake()`, `Notification::fake()`, `Http::fake()`, control del tiempo (`travel`). |
| **PCOV** | Medición de cobertura en la CI (reporte HTML y Clover). |
| **Laravel Pint** | Formato del código (se verifica en la CI). |
| **GitHub Actions** | Ejecución automática (`.github/workflows/ci.yml`) y despliegue (`deploy.yml`). |
| **Microsoft Edge sin interfaz + Chrome DevTools Protocol** | Simulación manual automatizada en navegador real (escritorio 1366×900 y celular 390×844), con capturas y registro de errores de consola y HTTP. |

## 6. Responsables

| Rol | Responsabilidad |
| :--- | :--- |
| **Desarrollo** (Equipo 1) | Escribe las pruebas junto con cada cambio; ninguna funcionalidad se integra sin pruebas. |
| **Revisión de Pull Request** (integrante distinto al autor) | Verifica el checklist de revisión (README §29.4), que la CI esté en verde y que haya pruebas nuevas para el comportamiento nuevo. |
| **QA manual** (Equipo 1) | Ejecuta los casos de prueba manuales y la simulación en navegador antes de cada versión; registra los defectos. |
| **Liberación** (responsable del release) | Comprueba los criterios de salida (sección 7) antes de crear el tag de la versión. |

## 7. Criterios de aceptación

**Criterios de entrada** (para empezar a probar una versión): el código compila (`npm run build`), las migraciones corren en una base vacía y el cambio tiene su Pull Request.

**Criterios de aceptación de un Pull Request:**
1. CI en verde: Pint, compilación del frontend y **todas** las pruebas en PHP 8.4 y 8.5.
2. Pruebas nuevas para cada comportamiento nuevo o corregido (incluido su caso de error).
3. Revisión aprobada por otro integrante.

**Criterios de salida** (para liberar una versión):
1. 100 % de las pruebas automatizadas aprobadas.
2. Casos de prueba manuales ejecutados y en estado «Aprobado» ([CASOS_DE_PRUEBA.md](CASOS_DE_PRUEBA.md)).
3. **Ningún defecto de severidad Alta abierto** ([REGISTRO_DE_DEFECTOS.md](REGISTRO_DE_DEFECTOS.md)).
4. Reporte de cobertura generado por la CI y revisado.
5. `/up` responde 200 en producción después del despliegue.

## 8. Ejecución

```bash
php artisan test --compact                       # suite completa
php artisan test --compact tests/Unit            # unitarias (sin base de datos)
php artisan test --compact tests/Feature         # integración, E2E y seguridad
php artisan test --compact --filter="complete flow"   # una prueba concreta
composer ci                                      # mismos pasos que la CI: Pint, build y suite completa
```

Requisito: la base `seibi_db_test` en MySQL (datos de conexión en `phpunit.xml`).

**Cobertura:** la CI la mide con PCOV en PHP 8.4. El resumen aparece en la página del workflow y el reporte HTML completo se descarga como el artefacto **«reporte-de-cobertura»** (30 días). Para medirla en local se necesita instalar PCOV o Xdebug y ejecutar `php artisan test --coverage`.

---

## 9. Pruebas unitarias

Cada archivo lleva el nombre de la clase que prueba y replica su ruta dentro de `app/`. El detalle de los 187 casos (ID, datos probados, resultado esperado y estado) está en [PRUEBAS_UNITARIAS.md](PRUEBAS_UNITARIAS.md).

| Archivo | Pruebas | Qué cubre | Por qué importa |
| :--- | :---: | :--- | :--- |
| `Models/DetalleCotizacionTest` | 29 | Decimales a centavos enteros, importe por línea con redondeo *half-up*, URLs externas seguras (solo `http`/`https`), saneamiento de datos del proveedor y prioridades. | Un error de redondeo cambia el total que autoriza el cliente; una URL `javascript:` sería un XSS. |
| `Models/CotizacionTest` | 23 | Estados, decisión del cliente, autorización, edición, vencimiento y fechas en la zona horaria del taller. | Deciden si se puede editar, reenviar o iniciar la reparación. |
| `Models/TrabajoReparacionTest` | 23 | Matriz de transiciones permitidas y prohibidas entre estados de un trabajo. | Impide marcar como completado un trabajo que nunca se inició. |
| `Models/AccesoClienteTest` | 11 | Formato, unicidad, hash SHA-256 y vencimiento del token del enlace del cliente. | El enlace es la única credencial del cliente. |
| `Models/OrdenServicioTest` | 14 | Estados de la orden y mecánico asignado. | El mecánico solo opera sus órdenes. |
| `Models/ActualizacionReparacionTest` | 9 | Visibilidad de avances y tipo de registro. | Evita mostrar notas internas al cliente. |
| `Services/PartSearch/AutomotiveRelevanceClassifierTest` | 23 | Términos automotrices, números de parte y puntuación de ofertas. | Ahorra consultas pagadas y oculta productos ajenos. |
| `Services/PartSearch/VehicleCompatibilityEvaluatorTest` | 12 | Rangos de años, armadoras, alias y conflictos de compatibilidad. | Advierte antes de cotizar una pieza que no corresponde. |
| `Services/PartSearch/SerpApiOfferNormalizerTest` | 24 | Precios, monedas, números de parte y enlaces de comercio. | El proveedor entrega datos incompletos o variables. |
| `Services/Mail/MailDeliveryGuardTest` | 18 | Modos de envío (real, simulado, prueba local y bloqueado) y sus motivos. | Impide enviar correos reales desde desarrollo. |

## 10. Pruebas de integración y funcionales (E2E)

### 10.1. Integración frontend ↔ backend ↔ base de datos

| Archivo | Pruebas | Flujo verificado |
| :--- | :---: | :--- |
| `AuthenticationTest` | 18 | Inicio de sesión con segundo factor, cuentas inactivas, límite de intentos, regeneración de sesión, destino seguro tras entrar y comando de cuentas. |
| `TwoFactorAuthenticationTest` | 12 | Código por correo y SMS, intentos, vencimiento, cuenta desactivada a mitad del proceso y respaldo en desarrollo local. |
| `PasswordRecoveryTest` | 30 | Recuperación por correo, SMS, llamada y pregunta secreta; proveedores Brevo y Twilio con HTTP simulado. |
| `UserManagementTest` / `UserSessionTest` | 10 / 12 | Alta de usuarios con celular, primer acceso, reactivación de la pregunta, Mis sesiones y cierre remoto. |
| `ClienteTest` / `VehiculoTest` | 21 / 21 | Registro, búsqueda, validaciones (teléfono, placas y VIN) y filtros. |
| `OrdenServicioTest` | 47 | Recepción con fotos descritas, mecánico asignado, visibilidad, diagnóstico y evidencias privadas. |
| `CotizacionTest` / `PartSearchTest` | 17 / 56 | Cálculo de importes, conceptos por tipo, borradores, buscador de refacciones y agregado a la cotización. |
| `FallaComunTest` / `RoleAccessTest` / `PublicRouteKeysTest` | 4 / 14 / 9 | Catálogo de fallas, permisos por rol y URLs con ULID. |
| `ErrorResponsesTest` / `HealthCheckTest` | 4 / 2 | Mensajes en español, respuestas JSON de error sin detalles internos, página 404 propia y salud de `/up` con la base de datos. |

### 10.2. Prueba automatizada de punta a punta

`FlujoCompletoTest` recorre el caso de uso principal solo con peticiones HTTP y la base de datos real:

1. **Recepcionista:** registra al cliente y su vehículo, y crea la orden con una foto descrita y el mecánico asignado.
2. **Mecánico:** inicia el diagnóstico, registra un hallazgo, crea la cotización ($1,380.50) y la envía.
3. **Cliente (sin cuenta):** abre el enlace del correo, revisa y autoriza todos los conceptos.
4. **Mecánico:** inicia la reparación, registra avances internos y publicados, registra la revisión final y marca el vehículo como listo.
5. **Cliente:** su enlace muestra «listo para entrega» y los avances publicados, y **no** los internos.

### 10.3. Simulación manual en navegador real

Se recorrió el mismo flujo con Microsoft Edge real (sin interfaz), controlado por el protocolo DevTools, con una sesión independiente por rol, en **tamaño celular (390×844)** y **escritorio (1366×900)**, contra una copia del sistema con la base de pruebas y el correo en modo `log`:

| Rol | Recorrido | Resultado |
| :--- | :--- | :--- |
| Recepcionista | Inicio de sesión, alta de cliente (con un teléfono inválido primero), alta de vehículo, recepción con fallas comunes y 2 fotos. | Aprobado tras corregir DEF-03 y DEF-09. |
| Mecánico | Iniciar diagnóstico, hallazgo con foto de 5.4 MB tomada con la cámara, cotización con 3 conceptos y envío. | Aprobado tras corregir DEF-04, DEF-05, DEF-06 y DEF-07. La foto se redujo a 627 KB. |
| Cliente | Enlace del correo, rechazo de un concepto «necesario» con confirmación de riesgo, decisión registrada y seguimiento. | Aprobado tras corregir DEF-01 (horas desfasadas en la línea de tiempo). |
| Mecánico | Reparación, avances con fotos, revisión final y «listo para entrega». | Aprobado. |
| Todos | Cámara web en escritorio (dispositivo simulado), MFA, recuperación por SMS, llamada y pregunta secreta, y Mis sesiones con dos dispositivos. | Aprobado. |

Cada pantalla se capturó y se registraron los errores de JavaScript, las advertencias de consola y las respuestas HTTP con error; los hallazgos están en el [registro de defectos](REGISTRO_DE_DEFECTOS.md).

## 11. Pruebas de seguridad

| Control (OWASP) | Qué se prueba | Archivo |
| :--- | :--- | :--- |
| Autenticación (A07) | Credenciales, cuentas inactivas, límite de intentos, regeneración de sesión y mensaje genérico. | `AuthenticationTest` |
| Segundo factor (A07) | Sin código no hay sesión; intentos, vencimiento y reenvío por correo o SMS. | `TwoFactorAuthenticationTest` |
| Recuperación de contraseña (A07) | Respuestas que no revelan cuentas, cuentas desactivadas, límites, tokens de un solo uso y cierre de sesiones. | `PasswordRecoveryTest` |
| Autorización y control de acceso (A01) | Permisos por rol, mecánico asignado (404 ante órdenes ajenas) y administración solo para el administrador. | `RoleAccessTest`, `OrdenServicioTest`, `UserManagementTest` |
| Enumeración de registros (A01) | URLs con ULID; el número anterior y un ULID inexistente responden 404. | `PublicRouteKeysTest` |
| Gestión de sesiones (A07) | Mis sesiones, cierre remoto, cierre al cambiar la contraseña o desactivar la cuenta; el identificador de sesión nunca se muestra. | `UserSessionTest` |
| XSS (A03) | Etiquetas `<script>` e `<img onerror>` guardadas en clientes, vehículos y cotizaciones se muestran escapadas en el panel y en el portal del cliente. | `SecurityInjectionTest` |
| Inyección SQL (A03) | Cargas `' OR '1'='1`, comentarios, consultas apiladas y `UNION` en cuatro buscadores, en el login y en parámetros de ruta: se tratan como texto y no alteran ni filtran datos. | `SecurityInjectionTest` |
| CSRF | Un formulario sin token responde 419 fuera del entorno de pruebas. | `SecurityInjectionTest` |
| Tokens del portal (A02) | Formato, hash SHA-256, vencimiento y revocación del enlace del cliente. | `AccesoClienteTest` |
| Cabeceras y configuración (A05) | CSP, `X-Frame-Options`, `nosniff`, `Permissions-Policy` y HSTS solo en producción con HTTPS. | `SecurityHeadersTest` |
| Política de contraseñas (A07) | 12 caracteres con mayúsculas, minúsculas, números y símbolos al crear, editar y restablecer; cada regla incumplida se rechaza. | `PasswordRecoveryTest`, `UserManagementTest` |
| Manejo de errores (A05) | Las respuestas JSON 401 y 404 no revelan nombres de modelos ni rutas internas; páginas de error propias. | `ErrorResponsesTest` |
| Registro y monitoreo (A09) | La bitácora de seguridad registra los rechazos y accesos, sin contraseñas ni códigos; `/up` responde 500 si la base de datos no responde, sin mostrar el error. | `SecurityAuditLogTest`, `HealthCheckTest` |
| SSRF y URLs externas (A10) | Solo se aceptan enlaces `http`/`https`; nunca se descargan desde el servidor. | `DetalleCotizacionTest` |

## 12. Verificación de las pruebas

Para confirmar que las pruebas detectan errores reales, se introdujeron fallas temporales en el código y se restauró después:

| Falla introducida | Resultado |
| :--- | :--- |
| Redondeo `>= 50` cambiado a `> 50` en `DetalleCotizacion::lineAmountCents()`. | Detectada: «medio centavo sube» esperaba 14999 y obtuvo 14998. |
| Transición `en_espera → completado` agregada a `TrabajoReparacion::TRANSITIONS`. | No detectada al principio; se agregó el caso y ahora sí se detecta. |
| Se quitó el límite de 5 intentos del código SMS. | Detectada por `PasswordRecoveryTest`. |
| Se quitó el filtro de cuentas activas al enviar el enlace de recuperación. | Detectada por `PasswordRecoveryTest`. |
| Las ULID inválidas o el número anterior abren la orden. | Detectado por `PublicRouteKeysTest` (se espera 404). |
| Se quitó el *listener* de salud que consulta la base de datos. | Detectada por `HealthCheckTest`: esperaba 500 y obtuvo 200. |
| La política de contraseñas se bajó a `Password::min(8)`. | Detectada: fallan 5 pruebas de `PasswordRecoveryTest` y `UserManagementTest`. |

## 13. Convenciones para escribir pruebas

1. **Framework:** Pest 5 con la función `test()`; archivos creados con `php artisan make:test --pest`.
2. **Nombres** que describen el resultado y la condición.
3. **Estructura preparar → actuar → verificar.**
4. **Datasets con nombre** cuando solo cambia el dato de entrada.
5. **Valores esperados conocidos**, escritos en la prueba y no recalculados con la misma lógica del código.
6. **Tiempo controlado** con `travel()` en toda prueba que dependa de la fecha.
7. **Sin red:** las llamadas HTTP externas se simulan con `Http::fake()` y `Http::preventStrayRequests()`.
8. **Formato:** `vendor/bin/pint --dirty --format agent` después de modificar archivos PHP.

## 14. Pendientes

- Sin pruebas automatizadas todavía: el comando `seibi:cotizaciones:vencer`, reenviar y crear una nueva versión de la cotización, la decisión parcial o el rechazo del cliente desde el portal y la revocación del enlace del cliente.
- La simulación en navegador es manual; automatizarla en la CI requeriría instalar `pestphp/pest-plugin-browser`.
- El envío real de SMS y llamadas se validará cuando se contraten los créditos de Brevo y Twilio.
