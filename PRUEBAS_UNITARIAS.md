# 🧪 Pruebas Unitarias — SEIBI

**Última ejecución:** 07/12/2026 · PHP 8.4 · **187 pruebas aprobadas, 219 verificaciones, 0 fallas, 0 errores** (5.6 s).
Documentos relacionados: [plan de pruebas](PRUEBAS.md), [casos de prueba](CASOS_DE_PRUEBA.md) y [registro de defectos](REGISTRO_DE_DEFECTOS.md).

## Contenido

1. [Objetivo y alcance](#1-objetivo-y-alcance)
2. [Herramientas, ambiente y ejecución](#2-herramientas-ambiente-y-ejecución)
3. [Resultados de la ejecución](#3-resultados-de-la-ejecución)
4. [Casos de prueba por archivo](#4-casos-de-prueba-por-archivo)
5. [Verificación de las pruebas (mutación)](#5-verificación-de-las-pruebas-mutación)
6. [Cobertura y evidencias](#6-cobertura-y-evidencias)
7. [Convenciones y pendientes](#7-convenciones-y-pendientes)

---

## 1. Objetivo y alcance

Las pruebas unitarias verifican las reglas de negocio que más daño causan si fallan: los importes de una cotización, los estados de las órdenes y de la reparación, el token del enlace del cliente, el buscador de refacciones y la política de envío de correo.

**Qué cubren:**
- **Modelos** (`app/Models`): cálculos, estados, transiciones permitidas, vencimientos y validación de datos.
- **Servicios** (`app/Services`): clasificación automotriz, compatibilidad vehicular, normalización de las ofertas de SerpApi y modos de envío de correo.

**Qué queda fuera:** todo lo que necesita base de datos, rutas, sesión o HTTP. Eso lo cubren las 311 pruebas de funcionalidad e integración de `tests/Feature`, documentadas en [PRUEBAS.md](PRUEBAS.md).

**Por qué sin base de datos:** una prueba unitaria aísla una sola regla, corre en milisegundos y, si falla, señala directamente la clase con el error. Las 187 corren en unos 3 a 6 segundos.

## 2. Herramientas, ambiente y ejecución

| Elemento | Valor |
| :--- | :--- |
| Framework de pruebas | Pest 5 (sobre PHPUnit 13.4) |
| Lenguaje | PHP 8.4 en local; la CI también usa 8.5, la versión del servidor |
| Ubicación | `tests/Unit`, con la misma estructura de carpetas que `app/` |
| Dependencias externas | Ninguna: sin base de datos, sin red y sin archivos |
| Responsable | Equipo de desarrollo de SEIBI (desarrollo y pruebas) |

```bash
php artisan test --compact tests/Unit                            # solo las unitarias
php artisan test --compact tests/Unit/Models/CotizacionTest.php  # un archivo
php artisan test --compact --filter="medio centavo"              # una prueba por nombre
composer ci                                                      # formato, build y suite completa
```

El resultado esperado termina con `"result":"passed","tests":187`.

## 3. Resultados de la ejecución

| Archivo | Clase probada | Pruebas | Verificaciones | Estado |
| :--- | :--- | :---: | :---: | :---: |
| `Models/DetalleCotizacionTest` | `DetalleCotizacion` (línea de cotización) | 29 | 32 | ✅ |
| `Services/PartSearch/SerpApiOfferNormalizerTest` | `SerpApiOfferNormalizer` | 24 | 25 | ✅ |
| `Models/CotizacionTest` | `Cotizacion` | 23 | 25 | ✅ |
| `Models/TrabajoReparacionTest` | `TrabajoReparacion` | 23 | 24 | ✅ |
| `Services/PartSearch/AutomotiveRelevanceClassifierTest` | `AutomotiveRelevanceClassifier` | 23 | 27 | ✅ |
| `Services/Mail/MailDeliveryGuardTest` | `MailDeliveryGuard` | 18 | 29 | ✅ |
| `Models/OrdenServicioTest` | `OrdenServicio` | 14 | 14 | ✅ |
| `Services/PartSearch/VehicleCompatibilityEvaluatorTest` | `VehicleCompatibilityEvaluator` | 12 | 21 | ✅ |
| `Models/AccesoClienteTest` | `AccesoCliente` (enlace del cliente) | 11 | 12 | ✅ |
| `Models/ActualizacionReparacionTest` | `ActualizacionReparacion` | 9 | 9 | ✅ |
| `ExampleTest` | Prueba de humo del ejecutor | 1 | 1 | ✅ |
| **Total** | **10 clases** | **187** | **219** | ✅ |

Una «prueba» es un caso ejecutado: cuando un mismo comportamiento se comprueba con varios datos (un *dataset*), cada dato cuenta como un caso propio.

## 4. Casos de prueba por archivo

Cada fila es un comportamiento verificado. «Datos probados» lista los casos del *dataset* y «Casos» dice cuántos se ejecutan. Todos los casos están aprobados (✅).

### 4.1. DetalleCotizacion (29 casos)

Un error de redondeo cambia el total que autoriza el cliente, y una URL `javascript:` sería un XSS.

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-01 | Convierte un decimal a centavos enteros sin usar flotantes | entero, un decimal, dos decimales, espacios alrededor, tercer decimal | Monto exacto en centavos; el tercer decimal se trunca (`12.349` → 1234) | 5 |
| PU-02 | Da formato de dos decimales a una cantidad en centavos | centavos sueltos, pesos con centavos, sin separador de miles | Texto con dos decimales | 3 |
| PU-03 | Calcula el importe de una línea con redondeo *half-up* | cantidad entera, medio centavo, menos de medio centavo, precio de centavos | Medio centavo sube (1.5 × 99.99 → 14999); menos de medio baja (0.33 × 10.01 → 330) | 4 |
| PU-04 | Acepta solo URLs externas `http` o `https` | https, http, javascript, ftp, texto sin formato, nulo | Solo `http` y `https` se aceptan | 6 |
| PU-05 | No ofrece «Comprar» si la URL de origen no es segura | URL no segura | Sin botón de compra | 1 |
| PU-06 | Conserva solo la descripción y las características completas del proveedor | datos parciales del proveedor | Se descartan los datos incompletos | 1 |
| PU-07 | Lee los detalles técnicos guardados como JSON | JSON válido | Detalles disponibles como arreglo | 1 |
| PU-08 | Devuelve `null` si los detalles técnicos no tienen datos útiles | nulo, JSON inválido, arreglo vacío, características incompletas | `null` | 4 |
| PU-09 | Limita las características del proveedor a 50 | más de 50 características | Se guardan 50 | 1 |
| PU-10 | Muestra la prioridad o indica que no se clasificó | necesario, opcional, sin prioridad | Etiqueta correcta en cada caso | 3 |

### 4.2. Cotizacion (23 casos)

Estos estados deciden si una cotización se puede editar, reenviar o usar para iniciar la reparación.

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-11 | Solo una cotización enviada y sin respuesta espera la decisión del cliente | enviada y pendiente, enviada con decisión, borrador | Solo el primer caso espera decisión | 3 |
| PU-12 | Reconoce la decisión del cliente por el estado o por la respuesta registrada | aprobada, parcialmente aprobada, rechazada, sustituida con respuesta parcial, enviada sin respuesta, vencida sin respuesta | Decisión correcta en cada caso | 6 |
| PU-13 | Solo las cotizaciones aprobadas (total o parcialmente) autorizan trabajos | aprobada, parcialmente aprobada, rechazada, sustituida | Autorizan solo las dos primeras | 4 |
| PU-14 | Solo el borrador se puede editar | borrador, enviada, aprobada | Editable solo el borrador | 3 |
| PU-15 | Muestra la etiqueta del estado, legible aun para estados no catalogados | catalogado, no catalogado | Etiqueta legible en ambos | 2 |
| PU-16 | Detecta si la fecha de vencimiento ya pasó | vencida ayer, vence mañana, sin fecha | Vencida solo en el primer caso | 3 |
| PU-17 | Presenta las fechas en la zona horaria del taller | fecha en UTC | Hora de Monterrey | 1 |
| PU-18 | Muestra un guion cuando no hay fecha | fecha nula | «—» | 1 |

### 4.3. TrabajoReparacion (23 casos)

Impide, por ejemplo, marcar como completado un trabajo que nunca se inició.

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-19 | Permite solo las transiciones de estado definidas | **Permitidas:** pendiente → en proceso, pendiente → en espera, en proceso → completado, en espera → no realizado, reabrir completado, reabrir no realizado. **Prohibidas:** pendiente → completado, en proceso → no realizado, en espera → completado, pendiente → no realizado, completado → no realizado, quedarse en el mismo estado | Las permitidas pasan; las prohibidas se rechazan | 12 |
| PU-20 | Un estado desconocido no permite ninguna transición | estado inexistente | Ninguna transición | 1 |
| PU-21 | Identifica los estados finales que requieren motivo para reabrirse | completado, no realizado, en proceso, pendiente | Solo los dos primeros piden motivo | 4 |
| PU-22 | Un trabajo nuevo empieza pendiente | trabajo nuevo | Estado «pendiente» | 1 |
| PU-23 | Muestra la cantidad en horas para mano de obra y sin ceros sobrantes para piezas | mano de obra, pieza entera, pieza con decimal, pieza con miles | Formato correcto en cada caso | 4 |
| PU-24 | Muestra la etiqueta del estado y de la prioridad | estado y prioridad | Etiquetas en español | 1 |

### 4.4. OrdenServicio (14 casos)

El mecánico solo opera sus órdenes, y los avances solo se registran en los estados correctos.

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-25 | Una orden nueva empieza como recibida | orden nueva | Estado «recibida» | 1 |
| PU-26 | Identifica las órdenes terminadas | entregada, cerrada, cancelada, lista para entrega, en reparación | Terminadas: las tres primeras | 5 |
| PU-27 | Identifica los estados en que se registran avances de reparación | en reparación, esperando refacción, esperando refacciones, en diagnóstico, entregada | Admiten avances solo los tres primeros | 5 |
| PU-28 | Reconoce al mecánico asignado | asignada a él, asignada a otro, sin mecánico | Solo en el primer caso la orden es suya | 3 |

### 4.5. AccesoCliente (11 casos)

El enlace del correo es la única credencial del cliente.

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-29 | Genera tokens de 43 caracteres en base64url | token nuevo | 43 caracteres válidos | 1 |
| PU-30 | Genera un token distinto en cada llamada | dos tokens | Distintos | 1 |
| PU-31 | Guarda el token como hash SHA-256 | token nuevo | Solo se guarda el hash | 1 |
| PU-32 | Rechaza tokens con formato inválido antes de consultar la base de datos | demasiado corto, demasiado largo, caracteres de base64 estándar, con relleno, vacío | Rechazo sin consulta | 5 |
| PU-33 | Considera vencido un acceso sin fecha o con fecha pasada | venció hace un minuto, vence en un día, sin fecha | Vencido en el primero y el tercero | 3 |

### 4.6. ActualizacionReparacion (9 casos)

Evita mostrar al cliente notas internas del taller.

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-34 | El cliente solo ve los registros visibles y con fecha de publicación | visible y publicado, visible sin fecha, interno con fecha | Solo el primero es visible | 3 |
| PU-35 | Detecta si el registro cambió el estado del trabajo | cambio de estado, mismo estado, sin estado nuevo | Cambio solo en el primero | 3 |
| PU-36 | Muestra la etiqueta del tipo de registro | avance, revisión final, no catalogado | Etiqueta legible en todos | 3 |

### 4.7. SerpApiOfferNormalizer (24 casos)

El proveedor de búsqueda entrega datos incompletos o variables; esta clase los convierte al formato de la cotización.

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-37 | Omite los resultados que no son arreglos o no tienen título | resultados mal formados | Se descartan | 1 |
| PU-38 | Obtiene el precio numérico del campo extraído o del texto del precio | número extraído, número como texto, texto con separador de miles | Precio numérico correcto | 3 |
| PU-39 | Reconoce pesos mexicanos solo con evidencia explícita | campo de moneda, código en el precio, símbolo MX$, otra moneda, sin datos | MXN solo en los tres primeros | 5 |
| PU-40 | Toma el número de parte de los campos alternativos del proveedor | número de parte en otro campo | Número de parte encontrado | 1 |
| PU-41 | Acepta como enlace de compra solo direcciones del comercio | comercio, dominio que solo contiene «google», Google México, subdominio de Google, CDN de imágenes, SerpApi, protocolo ftp, valor que no es texto | Solo se acepta el enlace del comercio | 8 |
| PU-42 | Conserva el precio en la moneda original cuando el comercio publica en otra divisa | dólares, pesos mexicanos, monto en cero, código inválido, sin datos | Solo los dólares guardan moneda y monto originales (19.999 → USD 20.00); en los demás casos, nada | 5 |
| PU-43 | Normaliza etiquetas para compararlas sin acentos ni mayúsculas | etiquetas con acentos y mayúsculas | Texto normalizado | 1 |

### 4.8. AutomotiveRelevanceClassifier (23 casos)

Ahorra consultas pagadas a SerpApi y oculta productos que no son autopartes.

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-44 | Descarta, antes de consultar al proveedor, los términos ajenos a la mecánica | electrónica, aceite de cocina, jardinería | Búsqueda rechazada sin consulta | 3 |
| PU-45 | Acepta como automotrices los términos específicos | pieza, viscosidad de aceite, número de parte | Búsqueda aceptada | 3 |
| PU-46 | Marca como ambiguo un término que puede pertenecer a otro giro | término ambiguo | Clasificado como ambiguo | 1 |
| PU-47 | Trata como número de parte un solo token con letras y dígitos | con guion (`BKR5E-11`), alfanumérico (`GP3675M`), solo letras, solo dígitos, con espacio, menos de 4 caracteres, nulo | Número de parte solo en los dos primeros | 7 |
| PU-48 | Excluye una oferta ajena aunque comparta palabras con una pieza | oferta no automotriz | Excluida | 1 |
| PU-49 | Clasifica como automotriz una oferta con pieza y marca de autopartes | oferta automotriz | Aceptada | 1 |
| PU-50 | Una marca con líneas no automotrices no basta por sí sola | marca mixta sin pieza | No se acepta solo por la marca | 1 |
| PU-51 | Suma evidencia cuando la oferta coincide con el número de parte buscado | con el número buscado, sin término buscado | Más puntuación solo con coincidencia | 2 |
| PU-52 | Suma evidencia cuando el título menciona el modelo del vehículo de la orden | modelo de la orden, otro modelo | Más puntuación solo con el modelo correcto | 2 |
| PU-53 | Suma evidencia cuando la vende un comercio especializado | comercio de autopartes | Más puntuación | 1 |
| PU-54 | Normaliza el texto sin acentos, mayúsculas ni espacios repetidos | texto con acentos y espacios | Texto normalizado | 1 |

### 4.9. MailDeliveryGuard (18 casos)

Impide enviar correos reales desde desarrollo o con una configuración incompleta.

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-55 | Permite el envío real cuando la configuración está completa | configuración de producción completa | Envío real | 1 |
| PU-56 | Simula el envío con el driver `log` fuera de producción | driver `log` en desarrollo | Envío simulado | 1 |
| PU-57 | Bloquea el driver `log` en producción | driver `log` en producción | Bloqueado | 1 |
| PU-58 | Bloquea el envío e indica qué dato del `.env` corregir | remitente de ejemplo, respuesta a dominio de pruebas, `APP_URL` sin HTTPS, `APP_URL` local, `APP_URL` con IP, sin clave SMTP, dominio sin SPF ni DKIM | Bloqueado, con el motivo | 7 |
| PU-59 | Activa el modo de prueba local solo con `APP_ENV=local` y un destinatario de pruebas | entorno local con destinatario | Modo de prueba activo | 1 |
| PU-60 | Ignora el modo de prueba local fuera del entorno local | otro entorno | Modo de prueba inactivo | 1 |
| PU-61 | En modo de prueba local rechaza destinatarios distintos al de pruebas | otro destinatario | Rechazado | 1 |
| PU-62 | Fuera del modo de prueba local no restringe el destinatario | cualquier destinatario | Permitido | 1 |
| PU-63 | En desarrollo local cancela correos a otros destinatarios o con otro remitente | permitidos, destinatario no autorizado, remitente distinto | Se envía solo el primero | 3 |
| PU-64 | Fuera de desarrollo local no revisa cada mensaje | entorno de producción | Sin revisión por mensaje | 1 |

### 4.10. VehicleCompatibilityEvaluator (12 casos)

Advierte antes de cotizar una pieza que tal vez no corresponde al vehículo.

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-65 | Indica que el vendedor menciona el vehículo cuando coinciden modelo y años | rango de cuatro dígitos, rango de dos dígitos, año en adelante | Estado «mencionado», sin confirmar: «El vendedor menciona Nissan Versa 2018. No confirmada: verifica número de parte o aplicación.» | 3 |
| PU-66 | Advierte una posible incompatibilidad con evidencia del título | años distintos, otra armadora, otro tipo de vehículo, otro motor | Estado «conflicto», no confirmada, con la evidencia del título | 4 |
| PU-67 | Informa que no hay datos cuando el título no menciona el vehículo | título genérico | Estado «desconocido», sin evidencia | 1 |
| PU-68 | Trata los alias de una armadora como la misma marca | alias de armadora | Misma marca | 1 |
| PU-69 | Reconoce el modelo escrito con o sin guion | con guion, junto, con espacio | Modelo reconocido en los tres | 3 |

### 4.11. ExampleTest (1 caso)

| ID | Comportamiento verificado | Datos probados | Resultado esperado | Casos |
| :--- | :--- | :--- | :--- | :---: |
| PU-70 | El ejecutor de pruebas arranca | — | `true` es `true` | 1 |

## 5. Verificación de las pruebas (mutación)

Para comprobar que las pruebas detectan errores reales, se introdujeron fallas a propósito en el código, se ejecutó la suite y después se restauró el código:

| Falla introducida | Clase | Resultado |
| :--- | :--- | :--- |
| El redondeo `>= 50` se cambió a `> 50` | `DetalleCotizacion::lineAmountCents()` | Detectada por PU-03: «medio centavo sube» esperaba 14999 y obtuvo 14998. |
| Se agregó la transición `en_espera → completado` | `TrabajoReparacion::TRANSITIONS` | No se detectó al principio. Se agregó ese caso a PU-19 y desde entonces sí se detecta. |

La segunda fila es la evidencia más útil: si una prueba no falla ante un error, falta una prueba, y la mutación encontró ese hueco.

## 6. Cobertura y evidencias

Las 10 clases de modelos y servicios con reglas de negocio que no dependen de la base de datos tienen pruebas unitarias. El porcentaje de líneas cubiertas lo mide la CI de GitHub con PCOV en PHP 8.4 y lo publica como el artefacto **«reporte-de-cobertura»** (HTML y Clover).

| Evidencia | Dónde se obtiene |
| :--- | :--- |
| Resultado de la ejecución (187 aprobadas, 219 verificaciones) | `php artisan test --compact tests/Unit` |
| Reporte JUnit por archivo | `vendor/bin/pest tests/Unit --log-junit reporte-unitarias.xml` |
| Reporte de cobertura | GitHub Actions → workflow *CI* → artefacto «reporte-de-cobertura» |
| Cobertura en local | Instalar PCOV o Xdebug y ejecutar `php artisan test --coverage tests/Unit` |

> [!NOTE]
> La CI de GitHub está detenida por un bloqueo de facturación de la cuenta, así que todavía no hay un porcentaje de cobertura publicado. En cuanto se reactive, se agregan aquí el porcentaje y la captura del resumen.

## 7. Convenciones y pendientes

**Convenciones que siguen todas las pruebas:**
1. Pest 5 con la función `test()`; cada archivo lleva el nombre de la clase que prueba y replica su ruta dentro de `app/`.
2. El nombre de cada prueba describe, en español, el resultado y la condición.
3. Estructura preparar → actuar → verificar.
4. *Datasets* con nombre cuando solo cambia el dato de entrada.
5. Valores esperados escritos a mano (por ejemplo, 14999 centavos), nunca recalculados con la misma lógica del código.
6. Tiempo controlado con `travel()` en toda prueba que dependa de la fecha.
7. Sin red ni base de datos.

**Pendientes:**
- Publicar el porcentaje de cobertura cuando se reactive la CI de GitHub.
- `ExampleTest` es la prueba de ejemplo de Laravel; no prueba código de SEIBI y puede retirarse.
