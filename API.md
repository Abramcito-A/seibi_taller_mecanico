# Documentación de APIs de SEIBI

SEIBI es un monolito Laravel: las pantallas se generan en el servidor (Blade) y **no hay una API REST pública**. Este documento describe tres cosas:

1. Los **endpoints JSON internos** que usa el frontend con `fetch` (sección 3).
2. El **catálogo de rutas HTTP** de la aplicación, con su rol y propósito (sección 4).
3. Las **APIs externas** que SEIBI consume desde el backend: SerpApi, Brevo, Twilio y SMTP (sección 6).

La arquitectura general está en la sección 12 del [README](README.md#12-arquitectura-tecnologías-y-patrones-de-diseño) y la integración frontend–backend en la [sección 23.3](README.md#233-integración-entre-frontend-y-backend).

---

## Contenido

1. [Convenciones generales](#1-convenciones-generales)
2. [Códigos de respuesta y errores](#2-códigos-de-respuesta-y-errores)
3. [Endpoints JSON internos](#3-endpoints-json-internos)
4. [Catálogo de rutas](#4-catálogo-de-rutas)
5. [Portal público del cliente](#5-portal-público-del-cliente)
6. [APIs externas consumidas](#6-apis-externas-consumidas)
7. [Salud del servicio](#7-salud-del-servicio)
8. [Pruebas relacionadas](#8-pruebas-relacionadas)

---

## 1. Convenciones generales

| Tema | Regla |
| :--- | :--- |
| **URL base** | Producción: `https://seibi.sbs`. Local: `http://localhost:8000` (o la URL de `APP_URL`). |
| **Autenticación** | Sesión de Laravel (cookie `seibi-session`, configurable con `SESSION_COOKIE`) obtenida en `/login` + verificación en dos pasos. No hay tokens de API ni Sanctum. Ver [AUTHENTICATION.md](AUTHENTICATION.md). |
| **CSRF** | Toda petición `POST`, `PUT`, `PATCH` o `DELETE` debe llevar el token CSRF: encabezado `X-CSRF-TOKEN` (tomado de `<meta name="csrf-token">`) o el campo `_token` en formularios. Sin él la respuesta es **419**. |
| **Formato** | Para recibir JSON (incluidos los errores) envía `Accept: application/json`. Sin ese encabezado los errores se devuelven como página HTML o redirección. |
| **Identificadores** | Los parámetros `{cliente}`, `{vehiculo}`, `{orden}`, `{cotizacion}`, `{diagnostico}`, `{usuario}`, etc. usan un **ULID público** (26 caracteres, p. ej. `01jdq8z3m4x7k2p9v6t5r0wcyh`), nunca el id numérico. |
| **Roles** | `administrador`, `recepcionista` y `mecanico`. El middleware `role:` valida el rol en cada grupo de rutas (sección 4). |
| **Mecánico asignado** | Con el middleware `mechanic.assigned`, un mecánico que consulta una `{orden}` que no le fue asignada recibe **404** (no 403), para no revelar que la orden existe. |
| **Pregunta secreta** | Mientras el usuario no configure su pregunta secreta, las peticiones JSON reciben **403** y las de navegador se redirigen a `/mi-cuenta/pregunta-secreta`. |
| **Zona horaria** | La base de datos guarda en UTC; la interfaz muestra la hora de Monterrey. |

### Ejemplo de llamada desde el navegador

```js
const token = document.querySelector('meta[name="csrf-token"]').content;

const response = await fetch(url, {
    method: 'POST',
    credentials: 'same-origin',
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': token,
    },
    body: JSON.stringify(payload),
});
```

---

## 2. Códigos de respuesta y errores

| Código | Cuándo ocurre | Cuerpo JSON |
| :---: | :--- | :--- |
| **200** | Petición correcta. | Según el endpoint. |
| **302** | Formularios HTML: redirección tras guardar o tras un error de validación (sin `Accept: application/json`). También cuando la cuenta fue desactivada o su sesión cerrada (redirige a `/login`). | — |
| **401** | Petición JSON sin sesión iniciada. | `{"message": "Unauthenticated."}` |
| **403** | Rol no permitido, cotización que ya no es borrador o pregunta secreta pendiente. | `{"message": "..."}` |
| **404** | Registro inexistente, ULID inválido, orden no asignada al mecánico u oferta que no corresponde a la búsqueda. | `{"message": "..."}` |
| **409** | Portal: la cotización no pasó la verificación de integridad. | Página HTML. |
| **410** | Portal: enlace vencido, reemplazado, versión superada o periodo de seguimiento terminado. | Página HTML. |
| **419** | Token CSRF ausente o vencido. | `{"message": "CSRF token mismatch."}` |
| **422** | Error de validación. | `{"message": "...", "errors": {"campo": ["mensaje"]}}` |
| **429** | Límite de peticiones excedido (sección 5 y rutas de autenticación). | `{"message": "Too Many Attempts."}` o página HTML en el portal. |

Ejemplo de **422**:

```json
{
    "message": "The q field is required.",
    "errors": {
        "q": ["The q field is required."]
    }
}
```

---

## 3. Endpoints JSON internos

| Método | Ruta | Nombre | Roles |
| :---: | :--- | :--- | :--- |
| `GET` | `/clientes/buscar` | `clientes.search` | administrador, recepcionista |
| `GET` | `/ordenes/{orden}/autopartes/buscar` | `autopartes.search` | mecanico |
| `GET` | `/ordenes/{orden}/autopartes/oferta/detalles` | `autopartes.details` | mecanico |
| `POST` | `/ordenes/{orden}/cotizaciones/{cotizacion}/autopartes/agregar` | `autopartes.add` | mecanico |
| `GET` | `/ordenes/{orden}/diagnosticos/estado/{envio_uuid}` | `diagnosticos.submission-status` | administrador, mecanico, recepcionista |

Todos requieren sesión activa (`auth`, `active`, `security.question`, `mechanic.assigned`).

### 3.1. Buscar clientes

`GET /clientes/buscar?q={texto}`

Autocompletado de clientes en la recepción de vehículos (`resources/views/ordenes/create.blade.php`).

| Parámetro | Tipo | Requerido | Descripción |
| :--- | :--- | :---: | :--- |
| `q` | string (query) | No | Nombre, apellido, correo o teléfono. Si solo contiene dígitos y símbolos telefónicos, se compara contra el teléfono sin formato. Vacío → lista vacía. |

**Respuesta 200** (máximo 20 resultados, ordenados por apellido y nombre):

```json
{
    "data": [
        {
            "id": "01jdq8z3m4x7k2p9v6t5r0wcyh",
            "nombre": "María",
            "apellido": "López",
            "nombre_completo": "María López",
            "telefono": "871 123 4567",
            "correo": "maria@example.com"
        }
    ]
}
```

`id` es el ULID del cliente y se usa directamente en las rutas `/clientes/{cliente}`.

### 3.2. Buscar autopartes

`GET /ordenes/{orden}/autopartes/buscar?q={pieza}&mode={modo}`

Busca ofertas en Google Shopping (vía SerpApi, sección 6.1) para el vehículo de la orden. El backend arma la consulta, filtra resultados no automotrices y ordena por relevancia y compatibilidad.

| Parámetro | Tipo | Requerido | Descripción |
| :--- | :--- | :---: | :--- |
| `q` | string | Sí | Nombre de la pieza. Entre 2 y 150 caracteres. |
| `mode` | `compatible` \| `general` | No | `compatible` (por defecto): agrega marca, modelo, año y cilindrada del vehículo; si no hay resultados reintenta solo con marca y modelo. `general`: busca el término tal cual (o con el calificador «automotriz» / «para auto» si el término es ambiguo, como «aceite» o «banda»). |

**Respuesta 200** — siempre 200; el resultado se indica en `status`:

| `status` | Significado |
| :--- | :--- |
| `success` | Hay ofertas relevantes en `offers`. |
| `no_results` | El proveedor no devolvió ofertas. |
| `no_relevant_results` | El proveedor solo devolvió productos ajenos a la mecánica automotriz. |
| `not_automotive` | El término no es automotriz; **no se consultó** al proveedor (no consume crédito). |
| `not_configured` | Falta `SERPAPI_API_KEY`. |
| `provider_error` | SerpApi no respondió o devolvió error tras los reintentos. |

En todos los casos distintos de `success`, `message` explica qué pasó y la captura manual del concepto sigue disponible.

```json
{
    "status": "success",
    "query": "balatas delanteras Nissan Versa 2018 1.6",
    "attempted_queries": ["balatas delanteras Nissan Versa 2018 1.6"],
    "summary": { "received": 20, "automotive": 14, "uncertain": 3, "excluded": 3 },
    "message": null,
    "original_term": "balatas delanteras",
    "mode": "compatible",
    "offers": [
        {
            "search_id": "6f1c2a4e-1b7d-4c55-9f0e-1f6c1b2a9d10",
            "offer_id": "a3e5b0c2-8f44-4b9e-9b21-7c0d5e6f1a22",
            "provider": "serpapi",
            "provider_engine": "google_shopping",
            "provider_product_id": "1234567890123456789",
            "page_token": "eyJ...",
            "title": "Balatas Delanteras Nissan Versa 2012-2019",
            "store_name": "Refaccionaria Ejemplo",
            "brand": "Brembo",
            "manufacturer": null,
            "part_number": "P56099",
            "price_display": "$689.00",
            "price_numeric": 689.0,
            "currency": "MXN",
            "original_currency": null,
            "original_price": null,
            "image_url": "https://...",
            "shopping_url": "https://www.google.com/shopping/product/...",
            "url": "https://tienda.example.com/producto",
            "technical_details": { "brand": "Brembo", "part_number": "P56099" },
            "relevance": {
                "status": "automotive",
                "score": 5,
                "signals": ["Pieza automotriz: \"balatas\""]
            },
            "compatibility": {
                "status": "mentioned",
                "confirmed": false,
                "label": "El vendedor menciona Nissan Versa 2018. No confirmada: verifica número de parte o aplicación.",
                "evidence": ["el título menciona Nissan Versa", "el rango de años del título incluye 2018"]
            },
            "provider_position": 1
        }
    ]
}
```

| Campo | Descripción |
| :--- | :--- |
| `search_id`, `offer_id` | UUID generados por SEIBI. Identifican la oferta en caché durante **30 minutos** y solo para el mismo usuario, orden y vehículo. Se usan en 3.3 y 3.4. |
| `relevance.status` | `automotive` o `uncertain`. Las ofertas `excluded` no se devuelven. |
| `compatibility.status` | Solo en modo `compatible`: `mentioned` (el título menciona el vehículo), `unknown` (sin datos) o `conflict` (posible incompatibilidad de marca, modelo, año o motor). `confirmed` siempre es `false`: el mecánico debe verificar la aplicación. En modo `general` es `null`. |
| `price_numeric`, `currency` | Precio normalizado. Solo se puede agregar a la cotización si la moneda es `MXN`. |
| `original_currency`, `original_price` | Precio original cuando el comercio publica en otra moneda. |
| `url` | Enlace directo del comercio (solo URLs `http/https` seguras). Puede ser `null`. |
| `shopping_url` | Enlace a la ficha de Google Shopping. |

**Errores:** 403 (rol distinto de mecánico), 404 (orden no asignada), 422 (`q` o `mode` inválidos).

### 3.3. Detalles de una oferta

`GET /ordenes/{orden}/autopartes/oferta/detalles?search_id={uuid}&offer_id={uuid}`

Completa una oferta con la ficha del producto (motor `google_product` de SerpApi): marca, fabricante, número de parte, descripción, características y el enlace del mismo comercio.

| Parámetro | Tipo | Requerido |
| :--- | :--- | :---: |
| `search_id` | UUID | Sí |
| `offer_id` | UUID | Sí |

**Respuesta 200:**

```json
{
    "status": "success",
    "offer": {
        "offer_id": "a3e5b0c2-8f44-4b9e-9b21-7c0d5e6f1a22",
        "title": "Balatas Delanteras Nissan Versa 2012-2019",
        "brand": "Brembo",
        "manufacturer": "Brembo S.p.A.",
        "part_number": "P56099",
        "url": "https://tienda.example.com/producto",
        "provider_engine": "google_shopping+google_product",
        "details_status": "enriched",
        "technical_details": {
            "brand": "Brembo",
            "manufacturer": "Brembo S.p.A.",
            "part_number": "P56099",
            "description": "Juego de balatas cerámicas...",
            "features": [{ "title": "Material", "value": "Cerámica" }]
        }
    }
}
```

`offer` contiene todos los campos de 3.2 más los enriquecidos. `details_status` puede ser:

| Valor | Significado |
| :--- | :--- |
| `enriched` | Se obtuvo la ficha del producto. |
| `not_available` | La oferta no trae identificador para consultar el detalle; se devuelve sin cambios. |
| `provider_error` | SerpApi no respondió; se devuelve sin cambios. |

**Errores:** 404 `{"message": "La oferta no corresponde a esta búsqueda, orden o vehículo."}` cuando la búsqueda venció (30 min) o pertenece a otro usuario, orden o vehículo; 422 si los UUID no son válidos.

### 3.4. Agregar una oferta a la cotización

`POST /ordenes/{orden}/cotizaciones/{cotizacion}/autopartes/agregar`

Agrega la oferta como concepto de tipo `pieza` (cantidad 1) a un **borrador** de cotización, recalcula subtotal y total e incrementa la revisión.

| Encabezado / campo | Tipo | Requerido | Descripción |
| :--- | :--- | :---: | :--- |
| `X-CSRF-TOKEN` | encabezado | Sí | Token CSRF. |
| `X-Idempotency-Key` | encabezado (o campo `idempotency_key`) | Sí | Cadena de 16 a 128 caracteres generada por el cliente (p. ej. `crypto.randomUUID()`). Si se repite la misma clave, no se crea un segundo concepto. |
| `search_id` | UUID | Sí | De la búsqueda (3.2). |
| `offer_id` | UUID | Sí | De la búsqueda (3.2). |

```http
POST /ordenes/01jdq8.../cotizaciones/01jdr2.../autopartes/agregar
Accept: application/json
Content-Type: application/json
X-CSRF-TOKEN: <token>
X-Idempotency-Key: 4b8e1f0c-2d3a-4e5f-8a9b-0c1d2e3f4a5b

{"search_id": "6f1c2a4e-...", "offer_id": "a3e5b0c2-..."}
```

**Respuesta 200:**

```json
{
    "message": "Refacción agregada correctamente a la cotización",
    "detail_id": 42,
    "revision": 3,
    "subtotal": "689.00",
    "total": "799.24",
    "row_html": "<tr>...</tr>",
    "redirect_url": "https://seibi.sbs/ordenes/01jdq8.../cotizaciones/01jdr2.../edit",
    "idempotent": false
}
```

Con una clave de idempotencia ya usada (en la última hora) la respuesta es la misma con `"idempotent": true` y el mensaje «La refacción ya estaba agregada por esta operación.». `row_html` es la fila del formulario de edición lista para insertarse (`__INDEX__` se reemplaza en el navegador).

**Errores:**

| Código | Causa |
| :---: | :--- |
| 403 | Rol distinto de mecánico o la cotización ya no es borrador («Solo los borradores pueden modificarse.»). |
| 404 | La cotización no pertenece a la orden, o la oferta no corresponde a la búsqueda / orden / vehículo. |
| 422 | Faltan `search_id`, `offer_id` o la clave de idempotencia; o la oferta no tiene un precio numérico en MXN («Captura la pieza manualmente.»). |

**Concurrencia:** se usa un candado de caché (10 s) por usuario, orden, cotización y clave, más un `SELECT ... FOR UPDATE` sobre la cotización.

### 3.5. Estado de envío de un diagnóstico

`GET /ordenes/{orden}/diagnosticos/estado/{envio_uuid}`

El formulario de diagnóstico genera un `envio_uuid` antes de enviarse. Si la conexión falla o el usuario recarga, `resources/js/app.js` consulta este endpoint para saber si el diagnóstico ya se guardó y evitar duplicados.

| Parámetro | Tipo | Descripción |
| :--- | :--- | :--- |
| `envio_uuid` | UUID (ruta) | El identificador del envío. Un valor que no sea UUID responde **404**. |

**Respuesta 200 — aún no procesado:**

```json
{ "processed": false }
```

**Respuesta 200 — ya guardado:**

```json
{
    "processed": true,
    "diagnosis": {
        "id": 15,
        "titulo": "Balatas delanteras desgastadas",
        "descripcion": "Espesor de 2 mm en ambas ruedas.",
        "severidad": "alta",
        "recomendacion": "Reemplazar balatas y rectificar discos.",
        "url": "https://seibi.sbs/ordenes/01jdq8...?seccion=diagnosticos&destacado=15#diagnostico-15"
    }
}
```

`severidad` es `baja`, `media`, `alta` o `critica`.

---

## 4. Catálogo de rutas

Rutas web (HTML con formularios). Se listan con `php artisan route:list --except-vendor`. Las rutas con `PUT|PATCH` aceptan ambos métodos (en formularios HTML se usa `_method`).

### 4.1. Acceso (invitados)

| Método | Ruta | Nombre | Descripción |
| :---: | :--- | :--- | :--- |
| GET | `/` | `home` | Redirige a `/dashboard` o a `/login`. |
| GET / POST | `/login` | `login` / `login.store` | Formulario e inicio de sesión (correo y contraseña). |
| GET / POST | `/login/verificar` | `login.two-factor` / `login.two-factor.verify` | Captura del código de 6 dígitos (MFA). **10/min por IP**. |
| POST | `/login/verificar/reenviar` | `login.two-factor.resend` | Reenvía el código por correo o SMS. **10/min por IP**. |
| POST | `/logout` | `logout` | Cierra la sesión (requiere `auth`). |

### 4.2. Recuperación de contraseña (invitados)

Todas las rutas `POST` tienen límite de **10 peticiones/min por IP** (`throttle:password-recovery`), además del límite por cuenta en `PasswordRecoveryService`.

| Método | Ruta | Nombre | Descripción |
| :---: | :--- | :--- | :--- |
| GET | `/recuperar-contrasena` | `password.request` | Elección del método. |
| POST | `/recuperar-contrasena/correo` | `password.email` | Envía el enlace por correo (vence en 60 min). |
| POST | `/recuperar-contrasena/sms` | `password.sms.send` | Envía un código por SMS (Brevo). |
| POST | `/recuperar-contrasena/llamada` | `password.call.send` | Dicta el código por llamada (Twilio). |
| GET | `/recuperar-contrasena/codigo` | `password.code.form` | Formulario del código SMS / llamada. |
| POST | `/recuperar-contrasena/codigo/verificar` | `password.code.verify` | Valida el código. |
| GET / POST | `/recuperar-contrasena/pregunta` | `password.question.form` / `password.question.start` | Inicia la recuperación por pregunta secreta. |
| POST | `/recuperar-contrasena/pregunta/responder` | `password.question.answer` | Valida la respuesta secreta. |
| GET | `/restablecer-contrasena/{token}` | `password.reset` | Formulario de contraseña nueva. |
| POST | `/restablecer-contrasena` | `password.update` | Guarda la contraseña y cierra todas las sesiones. |

Las respuestas no revelan si un correo está registrado.

### 4.3. Cuenta del usuario (todos los roles)

| Método | Ruta | Nombre | Descripción |
| :---: | :--- | :--- | :--- |
| GET / PUT | `/mi-cuenta/pregunta-secreta` | `security-question.edit` / `.update` | Configurar la pregunta secreta (obligatoria en el primer acceso). |
| GET | `/mi-cuenta/sesiones` | `sesiones.index` | Sesiones abiertas en otros dispositivos. |
| DELETE | `/mi-cuenta/sesiones/otras` | `sesiones.destroy-others` | Cierra todas las demás sesiones. |
| DELETE | `/mi-cuenta/sesiones/{reference}` | `sesiones.destroy` | Cierra una sesión. `reference` es un hash hexadecimal de 64 caracteres, no el id de sesión. |

### 4.4. Operación del taller

Leyenda de roles: **A** administrador · **R** recepcionista · **M** mecánico.

| Método | Ruta | Nombre | Roles | Descripción |
| :---: | :--- | :--- | :---: | :--- |
| GET | `/dashboard` | `dashboard` | A R M | Panel principal. |
| GET | `/clientes` | `clientes.index` | A R | Lista paginada (15) con búsqueda `?q=`. |
| GET | `/clientes/buscar` | `clientes.search` | A R | **JSON** (3.1). |
| GET / POST | `/clientes/create`, `/clientes` | `clientes.create` / `.store` | R | Alta de cliente. |
| GET | `/clientes/{cliente}` | `clientes.show` | A R | Detalle con vehículos. |
| GET / PUT\|PATCH | `/clientes/{cliente}/edit`, `/clientes/{cliente}` | `clientes.edit` / `.update` | R | Edición. |
| GET | `/vehiculos` | `vehiculos.index` | A R | Lista de vehículos. |
| GET / POST | `/vehiculos/create`, `/vehiculos` | `vehiculos.create` / `.store` | R | Alta de vehículo. |
| GET | `/vehiculos/{vehiculo}` | `vehiculos.show` | A R | Detalle. |
| GET / PUT\|PATCH | `/vehiculos/{vehiculo}/edit`, `/vehiculos/{vehiculo}` | `vehiculos.edit` / `.update` | R | Edición. |
| GET | `/ordenes` | `ordenes.index` | A R M | Órdenes (el mecánico solo ve las asignadas). |
| GET / POST | `/ordenes/create`, `/ordenes` | `ordenes.create` / `.store` | R | Recepción del vehículo con fallas comunes y fotografías. |
| GET | `/ordenes/{orden}` | `ordenes.show` | A R M | Detalle de la orden. |
| GET / PUT\|PATCH | `/ordenes/{orden}/edit`, `/ordenes/{orden}` | `ordenes.edit` / `.update` | R | Edición de la orden. |
| GET | `/ordenes/{orden}/evidencias/{evidencia}` | `ordenes.evidencias.show` | A R M | Devuelve la fotografía (imagen). |
| POST | `/ordenes/{orden}/iniciar-diagnostico` | `ordenes.iniciar-diagnostico` | M | Cambia la orden a `en_diagnostico`. |

### 4.5. Diagnóstico (mecánico)

| Método | Ruta | Nombre | Descripción |
| :---: | :--- | :--- | :--- |
| GET | `/ordenes/{orden}/diagnosticos/create` | `diagnosticos.create` | Formulario (solo con la orden `en_diagnostico`). |
| POST | `/ordenes/{orden}/diagnosticos` | `diagnosticos.store` | Guarda el hallazgo. Campos: `envio_uuid` (UUID), `titulo` (≤150), `descripcion` (≤5000), `severidad` (`baja`/`media`/`alta`/`critica`), `recomendacion` (opcional), `fotografias[]` (JPG/PNG/WebP, ≤5 MB c/u). Formulario `multipart/form-data`. |
| GET | `/ordenes/{orden}/diagnosticos/estado/{envio_uuid}` | `diagnosticos.submission-status` | **JSON** (3.5). Roles A R M. |
| POST | `/ordenes/{orden}/diagnosticos/confirmar-nuevo/{token}` | `diagnosticos.confirm-new` | Confirma guardar como nuevo un envío que difiere de uno ya procesado. |
| POST | `/ordenes/{orden}/diagnosticos/descartar-cambios/{token}/{diagnostico}` | `diagnosticos.discard-changes` | Descarta ese envío pendiente. |
| GET / PUT\|PATCH | `/ordenes/{orden}/diagnosticos/{diagnostico}/edit`, `/ordenes/{orden}/diagnosticos/{diagnostico}` | `diagnosticos.edit` / `.update` | Edición del diagnóstico. |

### 4.6. Cotizaciones

| Método | Ruta | Nombre | Roles | Descripción |
| :---: | :--- | :--- | :---: | :--- |
| GET | `/ordenes/{orden}/cotizaciones` | `cotizaciones.index` | A R M | Versiones de la cotización. |
| GET | `/ordenes/{orden}/cotizaciones/{cotizacion}` | `cotizaciones.show` | A R M | Detalle. |
| GET / POST | `/ordenes/{orden}/cotizaciones/create`, `/ordenes/{orden}/cotizaciones` | `cotizaciones.create` / `.store` | M | Nueva cotización (reutiliza el borrador vacío). |
| GET / PUT\|PATCH | `.../cotizaciones/{cotizacion}/edit`, `.../cotizaciones/{cotizacion}` | `cotizaciones.edit` / `.update` | M | Edición de conceptos (piezas y mano de obra). |
| DELETE | `.../cotizaciones/{cotizacion}` | `cotizaciones.destroy` | M | Elimina un borrador. |
| POST | `.../cotizaciones/{cotizacion}/enviar` | `cotizaciones.enviar` | M | Envía la cotización por correo con enlace privado. |
| POST | `.../cotizaciones/{cotizacion}/reenviar` | `cotizaciones.reenviar` | M | Reenvía el correo con un enlace nuevo (el anterior se revoca) y reinicia la vigencia. |
| POST | `.../cotizaciones/{cotizacion}/nueva-version` | `cotizaciones.nueva-version` | M | Crea una versión nueva a partir de la enviada. |
| POST | `.../cotizaciones/{cotizacion}/seguimiento` | `cotizaciones.seguimiento` | M | Registra qué hará el taller tras conocer la decisión del cliente (bitácora de la cotización). |
| GET | `/ordenes/{orden}/autopartes/buscar` | `autopartes.search` | M | **JSON** (3.2). |
| GET | `/ordenes/{orden}/autopartes/oferta/detalles` | `autopartes.details` | M | **JSON** (3.3). |
| POST | `.../cotizaciones/{cotizacion}/autopartes/agregar` | `autopartes.add` | M | **JSON** (3.4). |

### 4.7. Seguimiento de la reparación (mecánico)

| Método | Ruta | Nombre | Descripción |
| :---: | :--- | :--- | :--- |
| POST | `/ordenes/{orden}/seguimiento/avances` | `seguimiento.avances.store` | Registra un avance con fotografías. |
| POST | `/ordenes/{orden}/seguimiento/avances/{actualizacion}/publicar` | `seguimiento.avances.publicar` | Publica el avance en el portal del cliente. |
| POST | `/ordenes/{orden}/seguimiento/revision-final` | `seguimiento.revision-final.store` | Registra la revisión final. |
| POST | `/ordenes/{orden}/seguimiento/etapa` | `seguimiento.etapa` | Cambia la etapa (p. ej. «Lista para entrega»). |
| POST | `/ordenes/{orden}/seguimiento/accesos/{acceso}/revocar` | `seguimiento.accesos.revocar` | Revoca un enlace del cliente. |

### 4.8. Administración (administrador)

| Método | Ruta | Nombre | Descripción |
| :---: | :--- | :--- | :--- |
| GET | `/usuarios` | `usuarios.index` | Lista de cuentas. |
| GET / POST | `/usuarios/create`, `/usuarios` | `usuarios.create` / `.store` | Alta (nombre, correo, celular, rol, contraseña inicial). |
| GET / PUT\|PATCH | `/usuarios/{usuario}/edit`, `/usuarios/{usuario}` | `usuarios.edit` / `.update` | Edición. |
| PATCH | `/usuarios/{usuario}/activo` | `usuarios.toggle-active` | Activa o desactiva la cuenta (desactivar cierra sus sesiones). |
| DELETE | `/usuarios/{usuario}/sesiones` | `usuarios.close-sessions` | Cierra todas las sesiones de la cuenta. |
| GET | `/fallas-comunes` | `fallas-comunes.index` | Catálogo de fallas comunes. |
| GET / POST | `/fallas-comunes/create`, `/fallas-comunes` | `fallas-comunes.create` / `.store` | Alta. |
| GET / PUT\|PATCH | `/fallas-comunes/{falla}/edit`, `/fallas-comunes/{falla}` | `fallas-comunes.edit` / `.update` | Edición. |
| PATCH | `/fallas-comunes/{falla}/activa` | `fallas-comunes.toggle-active` | Activa o desactiva una falla. |

---

## 5. Portal público del cliente

El cliente no tiene cuenta: accede con el **token privado** que llega en el correo de la cotización. La ruta no contiene ids, y el token no se guarda como «URL anterior» en la sesión.

| Método | Ruta | Nombre | Límite | Descripción |
| :---: | :--- | :--- | :--- | :--- |
| GET | `/c/{token}` | `portal.cotizaciones.show` | 30/min por IP | Muestra la cotización o, si ya se autorizó, el seguimiento de la reparación. |
| POST | `/c/{token}/decision` | `portal.cotizaciones.decide` | 30/min y 6 POST/min por IP | Registra la decisión del cliente. |
| GET | `/c/{token}/fotos/{reference}` | `portal.cotizaciones.foto` | 120/min por IP | Fotografía publicada del seguimiento (referencia aleatoria, no id). Respuesta `Cache-Control: private, no-store`. |

**Campos de `POST /c/{token}/decision`** (formulario HTML):

| Campo | Regla | Descripción |
| :--- | :--- | :--- |
| `decisiones[{id_detalle}]` | requerido, `aceptado` \| `rechazado` | Decisión por concepto. |
| `confirmar_riesgo[{id_detalle}]` | opcional, `1` | Confirmación al rechazar un concepto de riesgo. |
| `version` | entero, requerido | Versión de la cotización que vio el cliente. |
| `revision` | entero, requerido | Revisión que vio el cliente (detecta cambios simultáneos). |
| `confirmacion_final` | `accepted` | Casilla «Revisé el resumen». |

Respuestas: redirección a `/c/{token}` con mensaje (decisión registrada o ya registrada); errores de validación regresan al formulario. Si la página estuvo abierta demasiado tiempo (419), se regresa a la cotización sin registrar nada. Los enlaces no válidos responden con una página propia:

| Código | Caso |
| :---: | :--- |
| 404 | Token inexistente. |
| 409 | La cotización no pasó la verificación de integridad. |
| 410 | Enlace vencido (7 días, `SEIBI_QUOTATION_LINK_TTL_DAYS`), reemplazado por uno nuevo, versión superada o periodo de seguimiento terminado (30 días tras cerrar la orden). |
| 429 | Demasiadas solicitudes desde la misma IP. |

Además de la CSP general, el portal agrega cabeceras propias (`portal.headers`): `Cache-Control: no-store`, `X-Robots-Tag: noindex, nofollow`, `X-Frame-Options: DENY` y `Referrer-Policy: no-referrer`.

---

## 6. APIs externas consumidas

Todas las llamadas salen **solo del backend**; ninguna clave llega al navegador ni al repositorio. Las credenciales se configuran en `.env` y se leen en `config/services.php`.

| Servicio | Uso en SEIBI | Clase | Variables |
| :--- | :--- | :--- | :--- |
| **SerpApi** (Google Shopping) | Buscador de autopartes | `App\Services\PartSearch\PartSearchService` | `SERPAPI_API_KEY`, `SERPAPI_LOCATION`, `SERPAPI_SEARCH_CACHE_MINUTES`, `SERPAPI_DETAILS_CACHE_MINUTES` |
| **Brevo SMS** | Código MFA y recuperación por SMS | `App\Services\Sms\BrevoSmsSender` | `SEIBI_SMS_DRIVER=brevo`, `BREVO_API_KEY`, `BREVO_SMS_SENDER` |
| **Twilio Voice** | Recuperación por llamada | `App\Services\Voice\TwilioVoiceCaller` | `SEIBI_VOICE_DRIVER=twilio`, `TWILIO_ACCOUNT_SID`, `TWILIO_AUTH_TOKEN`, `TWILIO_FROM` |
| **SMTP (Brevo)** | Correos de cotización, MFA y recuperación | Mailer de Laravel + `App\Services\Mail\MailDeliveryGuard` | `MAIL_*`, `SEIBI_MAIL_*`, `SEIBI_TEST_RECIPIENT` |

### 6.1. SerpApi — Google Shopping y Google Product

- **Endpoint:** `GET https://serpapi.com/search.json`
- **Autenticación:** parámetro `api_key` (no forma parte de la clave de caché).
- **Motores:**

| Motor | Uso | Parámetros principales |
| :--- | :--- | :--- |
| `google_shopping` | Búsqueda (3.2) | `q`, `gl=mx`, `hl=es-419`, `location` (`SERPAPI_LOCATION`, por defecto `Mexico`), `num=20` |
| `google_product` | Detalles (3.3) y recuperación de enlaces | `gl=mx`, `hl=es-419` y el `page_token` o `product_id` de la oferta |

- **Tiempos y reintentos:** conexión 4 s, respuesta 12 s, **2 reintentos** con 250 ms de espera solo ante fallas de conexión, errores 5xx o 429.
- **Caché:** resultados de búsqueda **360 min** y fichas de producto **60 min** (configurables). Una respuesta en caché no consume crédito.
- **Normalización:** `SerpApiOfferNormalizer` convierte `shopping_results[]` al formato de la sección 3.2 (`source` → `store_name`, `extracted_price` → `price_numeric`, `link` → `url`, `product_link` → `shopping_url`, `thumbnail` → `image_url`). Solo se aceptan URLs `http/https` seguras.
- **Filtros propios:** `AutomotiveRelevanceClassifier` (descarta productos ajenos a la mecánica y evita llamar al proveedor con términos no automotrices) y `VehicleCompatibilityEvaluator` (compara marca, modelo, año y cilindrada contra el título).
- **Fallas:** si falta la clave → `not_configured`; si el proveedor falla → `provider_error`. En ambos casos la captura manual sigue disponible (RNF-04).
- **Consumo:** el comando `php artisan seibi:serpapi:uso --dias=7` muestra las llamadas reales y las respuestas de caché por día y motor, y el saldo del plan.

### 6.2. Brevo — SMS transaccional

- **Endpoint:** `POST https://api.brevo.com/v3/transactionalSMS/sms`
- **Autenticación:** encabezado `api-key: {BREVO_API_KEY}`.
- **Cuerpo:**

```json
{
    "sender": "SEIBI",
    "recipient": "528711234567",
    "content": "SEIBI: tu codigo de acceso es 123456. Vence en 10 min. Si no intentaste entrar, cambia tu contrasena.",
    "type": "transactional"
}
```

- El texto va sin acentos para no partir el SMS en varios segmentos. `recipient` es el número internacional solo con dígitos; `sender` admite hasta 11 letras o números sin espacios (`BREVO_SMS_SENDER`).
- **Tiempo de espera:** 10 s, sin reintentos (para no enviar códigos duplicados).
- **Fallas:** sin clave, sin conexión o respuesta no exitosa → `SmsDeliveryException`; el rechazo se registra en el log con estado, código y mensaje de Brevo (nunca el código enviado). El usuario ve un mensaje genérico y puede elegir otro método.

### 6.3. Twilio — Llamada de voz

- **Endpoint:** `POST https://api.twilio.com/2010-04-01/Accounts/{TWILIO_ACCOUNT_SID}/Calls.json`
- **Autenticación:** HTTP Basic con `TWILIO_ACCOUNT_SID` y `TWILIO_AUTH_TOKEN`.
- **Cuerpo** (`application/x-www-form-urlencoded`):

| Campo | Valor |
| :--- | :--- |
| `To` | Celular del usuario en formato `+52...`. |
| `From` | `TWILIO_FROM`, un número de Twilio con capacidad de voz. |
| `Twiml` | `<Response><Say language="es-MX">…</Say><Pause length="1"/><Say language="es-MX">Repito. …</Say></Response>` (el código se dicta dos veces). |

- **Tiempo de espera:** 10 s, sin reintentos.
- **Fallas:** faltan credenciales, sin conexión o respuesta no exitosa → `VoiceDeliveryException`, registrada en el log.

### 6.4. Modo simulado (Strategy)

`AppServiceProvider` elige la implementación según la configuración:

| Interfaz | `log` (por defecto) | Real |
| :--- | :--- | :--- |
| `SmsSender` | `LogSmsSender`: escribe el SMS en `storage/logs/laravel.log`, sin costo. | `BrevoSmsSender` con `SEIBI_SMS_DRIVER=brevo` |
| `VoiceCaller` | `LogVoiceCaller`: escribe la llamada en el log. | `TwilioVoiceCaller` con `SEIBI_VOICE_DRIVER=twilio` |

En las pruebas automatizadas se usan dobles de estas interfaces o `Http::fake()`, así que no se consume crédito de ningún proveedor.

### 6.5. Correo (SMTP)

El correo usa el mailer de Laravel (`MAIL_MAILER=smtp` con Brevo SMTP en producción, `log` en desarrollo). `MailDeliveryGuard` cancela el envío en local cuando el destinatario no es `SEIBI_TEST_RECIPIENT`, para no escribir a clientes reales desde un equipo de desarrollo. Detalles en la sección 31.3 del [README](README.md#313-variables-de-entorno).

---

## 7. Salud del servicio

| Método | Ruta | Respuesta |
| :---: | :--- | :--- |
| GET | `/up` | **200** si la aplicación arranca correctamente; **500** si no. La usan el despliegue (para decidir si regresa a la versión anterior) y el monitor de disponibilidad. |

---

## 8. Pruebas relacionadas

| Archivo | Qué cubre |
| :--- | :--- |
| `tests/Feature/PartSearchTest.php` | Endpoints 3.2–3.4: estados de búsqueda, caché, propiedad de `search_id`, idempotencia, precio no MXN y borradores. SerpApi simulado con `Http::fake()`. |
| `tests/Feature/OrdenServicioTest.php` | Diagnósticos y estado de envío (3.5). |
| `tests/Feature/RoleAccessTest.php` | Matriz de roles de la sección 4, búsqueda de clientes (3.1) y 404 para órdenes no asignadas. |
| `tests/Feature/PublicRouteKeysTest.php` | ULID en las rutas; los ids numéricos responden 404. |
| `tests/Feature/CotizacionTest.php` | Alta, edición y eliminación de borradores; permisos de consulta por rol. |
| `tests/Feature/FlujoCompletoTest.php` | Flujo completo: envío de la cotización, decisión en el portal (sección 5) y seguimiento hasta «Lista para entrega». |
| `tests/Feature/PasswordRecoveryTest.php`, `TwoFactorAuthenticationTest.php` | SMS y llamada con dobles de `SmsSender` / `VoiceCaller` y peticiones HTTP a Brevo y Twilio simuladas; límites de peticiones. |
| `tests/Feature/SecurityInjectionTest.php`, `SecurityHeadersTest.php` | CSRF, XSS e inyección SQL (incluida la búsqueda de clientes) y cabeceras del sistema y del portal. |

```powershell
php artisan test --compact tests/Feature/PartSearchTest.php
```
