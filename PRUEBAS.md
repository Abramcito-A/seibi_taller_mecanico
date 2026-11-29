# 🧪 Pruebas Automatizadas — SEIBI

Este documento describe cómo está organizada la suite de pruebas de SEIBI, qué cubre cada archivo y cómo ejecutarla o ampliarla.

**Estado actual:** 377 pruebas y 1,168 verificaciones, todas aprobadas (186 unitarias y 191 de funcionalidad).

---

## 1. Tipos de prueba

| Tipo | Carpeta | Qué comprueba | Base de datos |
| :--- | :--- | :--- | :---: |
| **Unitarias** | `tests/Unit` | Reglas de negocio aisladas: cálculos de importes, máquinas de estado, tokens, clasificación de autopartes, compatibilidad vehicular y la protección de envío de correos. | No |
| **Funcionalidad (Feature)** | `tests/Feature` | Flujos completos a través de peticiones HTTP: inicio de sesión, permisos por rol, recepción, diagnóstico, cotización, buscador y catálogo de fallas. | Sí (`seibi_db_test`) |

Las pruebas unitarias crean los modelos en memoria (`new Cotizacion([...])`) y nunca consultan la base de datos, por lo que se ejecutan en unos 4 segundos. Cargan la aplicación de Laravel (`tests/Pest.php` extiende `Tests\TestCase` en `Unit` y `Feature`) únicamente para leer `config()`, usar fechas controladas y resolver el entorno (`local`, `production`).

---

## 2. Ejecución

Requisitos: haber seguido la [instalación del README](README.md#312-instalación) y crear la base de datos de pruebas `seibi_db_test` en MySQL (sus datos de conexión están en `phpunit.xml`).

```bash
# Suite completa
php artisan test --compact

# Solo las pruebas unitarias (no requieren la base de datos)
php artisan test --compact tests/Unit

# Solo las pruebas de funcionalidad
php artisan test --compact tests/Feature

# Un archivo o una prueba concreta
php artisan test --compact tests/Unit/Models/DetalleCotizacionTest.php
php artisan test --compact --filter="redondeando medio centavo"
```

---

## 3. Pruebas unitarias

Cada archivo lleva el nombre de la clase que prueba y replica su ruta dentro de `app/`. Por ejemplo, `app/Models/DetalleCotizacion.php` → `tests/Unit/Models/DetalleCotizacionTest.php`.

### 3.1. Modelos

| Archivo | Pruebas | Qué cubre | Por qué importa |
| :--- | :---: | :--- | :--- |
| `Models/DetalleCotizacionTest` | 29 | Conversión de decimales a centavos enteros, formato de importes, importe por línea con redondeo *half-up*, URLs externas seguras (solo `http`/`https`), saneamiento de los detalles técnicos del proveedor y etiquetas de prioridad. | Un error de redondeo cambia el total que autoriza el cliente; una URL `javascript:` en el botón «Comprar» sería un ataque XSS. |
| `Models/CotizacionTest` | 23 | Cuándo una cotización espera respuesta, cuándo tiene decisión del cliente, cuándo autoriza trabajos, cuándo es editable, etiquetas de estado, vencimiento y fechas en la zona horaria del taller. | Estas reglas deciden si el mecánico puede editar, reenviar o iniciar la reparación. |
| `Models/TrabajoReparacionTest` | 23 | Matriz de transiciones permitidas y prohibidas entre estados de un trabajo, estados finales, estado inicial y formato de cantidades (horas para mano de obra). | Impide, por ejemplo, marcar como «completado» un trabajo que nunca se inició. |
| `Models/AccesoClienteTest` | 11 | Formato del token del enlace privado (43 caracteres base64url), unicidad, hash SHA-256, rechazo de tokens mal formados y vencimiento del acceso. | El enlace es la única credencial del cliente; solo se guarda su hash. |
| `Models/OrdenServicioTest` | 14 | Estado inicial, órdenes terminadas, estados de reparación y reconocimiento del mecánico asignado. | El mecánico solo debe operar las órdenes que la recepción le asignó. |
| `Models/ActualizacionReparacionTest` | 9 | Cuándo el cliente ve un avance (visible **y** publicado), cuándo un registro cambia el estado del trabajo y etiquetas del tipo de registro. | Evita mostrar notas internas del taller en el portal del cliente. |

### 3.2. Servicios

| Archivo | Pruebas | Qué cubre | Por qué importa |
| :--- | :---: | :--- | :--- |
| `Services/PartSearch/AutomotiveRelevanceClassifierTest` | 23 | Términos de búsqueda excluidos, automotrices o ambiguos; detección de números de parte; puntuación de ofertas por pieza, marca, modelo del vehículo, comercio especializado y número de parte; umbral de 3 puntos. | Ahorra consultas pagadas a SerpApi y oculta productos ajenos (audífonos, aceite de oliva, bujías para podadora). |
| `Services/PartSearch/VehicleCompatibilityEvaluatorTest` | 12 | Menciones del vehículo con rangos de años (`2015-2019`, `15-19`, `2017+`), conflictos por año, armadora, tipo de vehículo o cilindrada, alias de armadoras (*Chevy* = *Chevrolet*) y modelos con o sin guion (*CR-V*, *CRV*). | Advierte al mecánico antes de cotizar una pieza que probablemente no corresponde al vehículo. |
| `Services/PartSearch/SerpApiOfferNormalizerTest` | 24 | Resultados inválidos, precio numérico desde distintos formatos, detección de MXN, número de parte en campos alternativos, enlaces de comercio frente a enlaces de Google o CDN y precio en moneda original. | El proveedor entrega datos incompletos o con formatos variables; el sistema no debe presentar un enlace de Google como enlace de compra. |
| `Services/Mail/MailDeliveryGuardTest` | 18 | Modo real, simulado, de prueba local y bloqueado; motivo exacto del bloqueo (remitente provisional, `APP_URL` sin HTTPS o local, clave SMTP ausente, dominio sin SPF/DKIM); restricción de destinatario y remitente en desarrollo local. | Impide enviar por accidente correos reales a clientes desde un entorno de desarrollo. |

### 3.3. Verificación de las pruebas

Para confirmar que las pruebas detectan errores reales, y no solo que pasan, se introdujeron fallas temporales en el código:

| Falla introducida | Resultado |
| :--- | :--- |
| Redondeo `>= 50` cambiado a `> 50` en `DetalleCotizacion::lineAmountCents()` | Detectada: «medio centavo sube» esperaba 14999 y obtuvo 14998. |
| Transición `en_espera → completado` agregada a `TrabajoReparacion::TRANSITIONS` | No detectada en la primera versión; se agregó el caso «en espera directo a completado» y ahora sí se detecta. |

Después de cada verificación el código se restauró y la suite completa volvió a pasar.

---

## 4. Pruebas de funcionalidad

| Archivo | Cubre |
| :--- | :--- |
| `AuthenticationTest` | Inicio y cierre de sesión, cuentas inactivas, límite de intentos, regeneración de sesión y comando de creación de cuentas. |
| `RoleAccessTest` | Permisos por rol y navegación. |
| `ClienteTest` / `VehiculoTest` | Registro, búsqueda, validaciones y kilometraje máximo. |
| `OrdenServicioTest` | Recepción, fotos descritas, mecánico asignado, visibilidad del mecánico y diagnóstico. |
| `CotizacionTest` | Cálculo, conceptos por tipo, diagnóstico previo y edición de borradores. |
| `PartSearchTest` | Buscador (con `Http::fake()`, sin llamadas reales a SerpApi), normalización de ofertas, agregado a la cotización y comando `seibi:cotizaciones:recuperar-enlaces`. |
| `FallaComunTest` | Catálogo de fallas comunes. |

---

## 5. Convenciones para escribir pruebas

1. **Framework:** [Pest 5](https://pestphp.com) con la función `test()`.
2. **Nombres en español** que describen el resultado y la condición: `test('solo el borrador se puede editar', ...)`.
3. **Estructura preparar → actuar → verificar**, separada por una línea en blanco.
4. **Datasets con nombre** cuando solo cambia el dato de entrada, para que una falla indique el caso:
   ```php
   test('acepta solo URLs externas http o https', function (mixed $url, bool $isSafe) {
       expect(DetalleCotizacion::isSafeExternalUrl($url))->toBe($isSafe);
   })->with([
       'https' => ['https://www.mercadolibre.com.mx/p/123', true],
       'javascript' => ['javascript:alert(1)', false],
   ]);
   ```
5. **Valores esperados conocidos**, escritos en la prueba y no recalculados con la misma lógica del código.
6. **Tiempo controlado** con `$this->travelTo(...)` en toda prueba que dependa de la fecha actual.
7. **Sin red:** las llamadas HTTP externas se simulan con `Http::fake()`.
8. **Formato:** después de modificar archivos PHP se ejecuta `vendor/bin/pint --dirty --format agent`.

Para crear un archivo nuevo:

```bash
php artisan make:test --pest --unit Models/NombreDelModeloTest   # unitaria
php artisan make:test --pest NombreDelFlujoTest                  # funcionalidad
```

---

## 6. Pendientes

- **Envío, portal del cliente y seguimiento sin pruebas:** las rutas de envío y reenvío de cotizaciones, nueva versión, el portal `/c/{token}` (consulta y decisión) y el seguimiento de la reparación no tienen pruebas de funcionalidad. Tampoco las tienen sus servicios (`QuotationDispatchService`, `QuotationDecisionService`, `RepairProgressService` y `RepairWorkService`). Es el siguiente bloque prioritario, porque ahí están la autorización del cliente y la huella de integridad.
- El comando `seibi:cotizaciones:vencer` aún no tiene pruebas.
