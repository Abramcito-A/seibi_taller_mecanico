# 🧭 Guía de Evidencias — Rúbricas 3 y 4

Índice para revisar SEIBI criterio por criterio: dónde está cada evidencia y cómo comprobarla en unos minutos.

| | |
| :--- | :--- |
| **Sistema en producción** | https://seibi.sbs |
| **Repositorio** | https://github.com/Abramcito-A/seibi_taller_mecanico |
| **Documentación técnica** | [README.md](README.md) |
| **Tablero Kanban y bitácora** | [Proyecto SEIBI en Notion](https://app.notion.com/p/4148d715702381a38b01caf59a7a8f59) |
| **Estado de las pruebas** | 498 pruebas automatizadas aprobadas (187 unitarias y 311 de funcionalidad), 1,696 verificaciones |

Todas las pruebas se ejecutan con `php artisan test --compact`; un archivo concreto, con `php artisan test --compact tests/Feature/<Archivo>.php`. Para ejecutarlas por primera vez, sigue el paso de la base de pruebas en [README §31.5](README.md#315-pruebas-automatizadas).

---

## Rúbrica 3 — Entrega del proyecto

| # | Criterio | Dónde está | Cómo comprobarlo |
| :---: | :--- | :--- | :--- |
| 1 | **Alineación con alcances, limitaciones y MVP** | [README §20](README.md#20-alineación-con-el-alcance-las-limitaciones-y-el-mvp): MVP cumplido (20.1), cambios de alcance justificados (20.2) y limitaciones que se mantienen (20.3). MVP original en [§6](README.md#6-producto-mínimo-viable-mvp). | Recorre en https://seibi.sbs el flujo recepción → diagnóstico → cotización → autorización del cliente → reparación. Automatizado: `tests/Feature/FlujoCompletoTest.php`. |
| 2 | **Fidelidad UI/UX con maquetas y prototipo** | [Figma](https://www.figma.com/design/PnxTdqqoSwtksCPH4iU0ay/Sin-t%C3%ADtulo?node-id=20-422&t=oQTyS8JAg6EfOdSp-1), wireframes en [§13](README.md#13-wireframes-de-las-pantallas-principales), correspondencia pantalla por pantalla en [§22.1](README.md#221-correspondencia-con-los-wireframes), pantallas nuevas en [§22.2](README.md#222-pantallas-nuevas-no-contempladas-en-el-prototipo) y diseño responsivo en [§22.3](README.md#223-diseño-responsivo-y-sistema-de-componentes). | Abre el Figma junto al sistema. Para el diseño responsivo, usa el modo celular del navegador (F12 → 390 px). |
| 3 | **Implementación frontend** | [§23.1](README.md#231-frontend): 16 componentes Blade reutilizables (`resources/views/components/ui`), estado con Alpine.js, módulos JavaScript (`resources/js`) y rutas con nombre. | `npm run build` compila sin errores. En el sistema: la búsqueda de cliente en la recepción y los totales en vivo de la cotización. |
| 4 | **Implementación backend** | [§23.2](README.md#232-backend): servicios, Form Requests (`app/Http/Requests`), autenticación, validación en español (`lang/es`) y manejo de errores (`bootstrap/app.php`, páginas 403, 404, 419, 429, 500 y 503). API documentada en [API.md](API.md). | `tests/Feature/ErrorResponsesTest.php` y `tests/Feature/CotizacionTest.php`. Con el sistema en local (`composer run dev`), abre `/no-existe` para ver la página 404 propia. |
| 5 | **Integración frontend-backend** | [§23.3](README.md#233-integración-entre-frontend-y-backend): cliente común `requestJson` (`resources/js/http.js`) con CSRF, sesión y mensajes de error en español; endpoints en [API.md](API.md). | En una cotización, busca una refacción con F12 → *Network* abierto: verás las peticiones JSON y sus respuestas. Automatizado: `tests/Feature/PartSearchTest.php`. |
| 6 | **Base de datos** | Diagrama entidad-relación en [§18.4](README.md#184-diagrama-entidad-relación-der) y [§25.2](README.md#252-diagrama-entidad-relación-de-las-entidades-nuevas), diccionario de datos en [§19](README.md#19-diccionario-de-datos) y [§25.3](README.md#253-diccionario-de-datos-de-las-tablas-nuevas), migraciones en [§25.1](README.md#251-migraciones-incorporadas), índices e integridad en [§25.5](README.md#255-consultas-índices-e-integridad). | `php artisan migrate:status` lista las 35 migraciones aplicadas. |
| 7 | **Control de versiones y flujo de trabajo** | GitHub Flow, nombres de ramas y commits semánticos en [§16](README.md#16-flujo-de-trabajo-con-github-flow); historial de integración en [§29.1](README.md#291-historial-de-integración). | `git log --oneline --graph` muestra las ramas por tema, los commits `feat:`, `fix:`, `docs:` y `test:`, y los merges de los PR. En GitHub: pestaña *Pull requests → Closed*. |
| 8 | **Políticas de pull request** | Plantilla en [.github/pull_request_template.md](.github/pull_request_template.md) ([§29.3](README.md#293-plantilla-de-pull-request)), checklist de revisión ([§29.4](README.md#294-checklist-de-revisión)), protección de `main` ([§29.5](README.md#295-protección-de-la-rama-main)) y resolución de conflictos ([§29.6](README.md#296-resolución-de-conflictos)). | Al abrir un PR, GitHub carga la plantilla sola. La regla de protección se ve en *Settings → Branches*. |
| 9 | **Patrones de diseño** | [§24](README.md#24-patrones-de-diseño-aplicados): MVC, Service Layer, Strategy, Factory, Observer, Adapter, Chain of Responsibility, Form Request y Query Scope, cada uno justificado, más los patrones descartados y por qué. | Strategy, Factory y Observer están en `app/Providers/AppServiceProvider.php`; los Form Requests, en `app/Http/Requests`. |
| 10 | **Autenticación de usuario** | [§26.1](README.md#261-autenticación-implementada): correo + contraseña (bcrypt, política de 12 caracteres) + token de sesión (por qué sesión y no JWT) y [§26.2](README.md#262-autenticación-multifactor-mfa): MFA con código por correo o SMS. | Inicia sesión en https://seibi.sbs: después de la contraseña se pide el código. Automatizado: `AuthenticationTest` y `TwoFactorAuthenticationTest`. |
| 11 | **Manejo de multisesiones** | [§26.3](README.md#263-manejo-de-multisesiones): lista de sesiones activas, cierre remoto de una o de todas, control por el administrador y cierre automático al cambiar la contraseña. | Entra con la misma cuenta en dos navegadores → ícono **Mis sesiones** → «Cerrar las demás sesiones»: el otro navegador vuelve al inicio de sesión. Automatizado: `UserSessionTest`. |
| 12 | **Recuperación de contraseñas** | [§26.4](README.md#264-recuperación-de-contraseñas): correo, SMS, llamada telefónica y pregunta secreta; códigos con hash, vencimiento, límite de intentos y cierre de sesiones al restablecer. | «¿Olvidaste tu contraseña?» en el inicio de sesión muestra los cuatro métodos. Automatizado: `PasswordRecoveryTest` (30 pruebas). |
| 13 | **Rutas seguras en el backend** | [§27](README.md#27-rutas-seguras-y-control-de-acceso): cadena de middleware (27.1), matriz de permisos por rol (27.2) y portal público con token (27.3). Definición en `routes/web.php`. | `php artisan route:list --except-vendor -v` muestra el middleware de cada ruta. Prueba manual: como mecánico, abre una orden que no es suya (404); como recepcionista, entra a `/usuarios` (403). Automatizado: `RoleAccessTest` y `PublicRouteKeysTest`. |
| 14 | **Principios de seguridad (OWASP)** | [§28](README.md#28-seguridad-y-buenas-prácticas): tabla OWASP Top 10, validación y saneamiento de entradas, hashing de contraseñas y variables de entorno. Pruebas en [PRUEBAS.md §11](PRUEBAS.md#11-pruebas-de-seguridad). | `SecurityInjectionTest` (XSS, inyección SQL y CSRF) y `SecurityHeadersTest`. Cabeceras en producción: `curl -I https://seibi.sbs/login`. |
| 15 | **Repositorio y documentación técnica final** | Instalación en [§31.2](README.md#312-instalación), pruebas en [§31.5](README.md#315-pruebas-automatizadas) y despliegue en [§31.7](README.md#317-despliegue-a-producción-vps-hetzner). Secretos solo en `.env`, excluido por `.gitignore`; el repositorio solo trae [.env.example](.env.example). | `git ls-files \| grep -E "(^\|/)\.env"` muestra solo `.env.example`; ningún `.env` real está en el repositorio. |
| 16 | **Metodología y análisis de riesgos por sprint** | [§30](README.md#30-metodología-y-análisis-de-riesgos-por-sprint): 8 sprints (30.1), roles y ceremonias (30.2), DoD (30.3), riesgos por sprint con probabilidad, impacto y mitigación (30.4) y retrospectivas (30.5). Tablero y bitácora en [Notion](https://app.notion.com/p/4148d715702381a38b01caf59a7a8f59). | En Notion: tarjetas `SEIBI-n` con sprint, PR y verificación; bitácora semanal; matriz de riesgos. |
| 17 | **Documentación técnica (README)** | Instalación ([§31.2](README.md#312-instalación)), ejecución ([§31.4](README.md#314-ejecución-local-y-pruebas-en-celular)), variables de entorno ([§31.3](README.md#313-variables-de-entorno)), arquitectura ([§12.1](README.md#121-arquitectura-propuesta) y [§18.2](README.md#182-arquitectura-del-sistema)), autenticación ([§26](README.md#26-autenticación-sesiones-y-recuperación-de-contraseñas)) y flujos de seguridad ([§27](README.md#27-rutas-seguras-y-control-de-acceso) y [§28](README.md#28-seguridad-y-buenas-prácticas)). | Clona el repositorio y sigue §31.2 y §31.5: el sistema arranca y las pruebas pasan. |

---

## Rúbrica 4 — Pruebas, liberación y producción

| # | Criterio | Dónde está | Cómo comprobarlo |
| :---: | :--- | :--- | :--- |
| 1 | **Plan de pruebas** | [PRUEBAS.md](PRUEBAS.md) §1–§7: objetivos, alcance, estrategia y tipos de prueba, ambientes, herramientas, responsables y criterios de aceptación. | Lectura del documento. |
| 2 | **Pruebas unitarias** | [PRUEBAS_UNITARIAS.md](PRUEBAS_UNITARIAS.md): resultados por archivo, 70 comportamientos con datos probados y resultado esperado, verificación por mutación y cobertura. Código en `tests/Unit`. | `php artisan test --compact tests/Unit` → 187 aprobadas. Reporte por archivo: `vendor/bin/pest tests/Unit --log-junit reporte-unitarias.xml`. |
| 3 | **Pruebas de integración** | [PRUEBAS.md §10.1](PRUEBAS.md#101-integración-frontend--backend--base-de-datos): 311 pruebas en `tests/Feature` que atraviesan rutas, middleware, validación, servicios y MySQL. | `php artisan test --compact tests/Feature` → 311 aprobadas. |
| 4 | **Pruebas funcionales / E2E** | [PRUEBAS.md §10.2](PRUEBAS.md#102-prueba-automatizada-de-punta-a-punta) (flujo completo automatizado) y [§10.3](PRUEBAS.md#103-simulación-manual-en-navegador-real) (simulación en navegador real, escritorio y celular). Incluye autenticación, recuperación de contraseña y rutas seguras. | `php artisan test --compact tests/Feature/FlujoCompletoTest.php`. Casos manuales en [CASOS_DE_PRUEBA.md](CASOS_DE_PRUEBA.md) §1–§7. |
| 5 | **Pruebas de seguridad** | [PRUEBAS.md §11](PRUEBAS.md#11-pruebas-de-seguridad) (matriz OWASP: autenticación, autorización, rutas, inyección, XSS, CSRF, tokens, cabeceras y bitácora) y [§12](PRUEBAS.md#12-verificación-de-las-pruebas) (fallas introducidas a propósito y detectadas). Casos CP-29 a CP-37. | `php artisan test --compact tests/Feature/SecurityInjectionTest.php tests/Feature/SecurityHeadersTest.php tests/Feature/RoleAccessTest.php`. |
| 6 | **Documentación de casos de prueba** | [CASOS_DE_PRUEBA.md](CASOS_DE_PRUEBA.md): 37 casos con ID, descripción, precondiciones, pasos, resultado esperado, resultado obtenido, estado y prueba automatizada relacionada. | Lectura del documento; cada caso indica su prueba automatizada. |
| 7 | **Registro y gestión de defectos** | [REGISTRO_DE_DEFECTOS.md](REGISTRO_DE_DEFECTOS.md): 31 defectos con severidad, pasos para reproducir, causa, estado y resolución (commit que lo corrige). Ninguno de severidad Alta abierto. | Cada defecto corregido enlaza su commit: `git show <hash>`. |
| 8 | **CI/CD y automatización de pruebas** | [.github/workflows/ci.yml](.github/workflows/ci.yml) (Pint, build y pruebas en PHP 8.4 y 8.5 con cobertura) y [deploy.yml](.github/workflows/deploy.yml) (despliegue por SSH al publicar un tag, con rollback). Ver [README §31.8](README.md#318-integración-y-despliegue-continuos-github-actions). Pipeline local equivalente: `composer ci`. | En GitHub: pestaña *Actions*. En local: `composer ci` → Pint, build y 498 pruebas aprobadas. |
| 9 | **Proceso de liberación (release)** | [README §31.9](README.md#319-proceso-de-liberación-release): versionado semántico, [CHANGELOG.md](CHANGELOG.md), checklist de release, estrategia de despliegue atómico, despliegue manual y plan de rollback (automático y manual). | `git tag` muestra `v1.0.0`; en GitHub, pestaña *Releases*. |
| 10 | **Despliegue en producción** | https://seibi.sbs en un VPS de Hetzner con HTTPS (Let's Encrypt), variables de entorno de producción y versiones atómicas. Ver [README §31.7](README.md#317-despliegue-a-producción-vps-hetzner) y la carpeta [deploy/](deploy). | Abre https://seibi.sbs (candado HTTPS). `curl -I https://seibi.sbs/login` muestra HSTS y CSP. https://seibi.sbs/up responde «Application up». |
| 11 | **Monitoreo y logging** | [README §31.10](README.md#3110-monitoreo-y-registros): registro de errores (14 días), bitácora de seguridad de accesos (90 días), accesos de Nginx, `/up` que revisa también la base de datos, monitor externo de disponibilidad y métricas de Hetzner. | https://seibi.sbs/up. Automatizado: `HealthCheckTest` y `SecurityAuditLogTest`. En el servidor: `tail -f /var/www/seibi/shared/storage/logs/security-$(date +%F).log`. |
| 12 | **Documentación de usuario / manual** | [MANUAL_USUARIO.md](MANUAL_USUARIO.md): uso por rol, flujos principales, recuperación de contraseña, Mis sesiones, estados y preguntas frecuentes. Las credenciales de prueba se entregan por un medio privado (§11 del manual). | Lectura del documento. |

---

## Criterios generales (ambas rúbricas)

| Criterio | Evidencia |
| :--- | :--- |
| Cumplimiento de la actividad | Las dos tablas anteriores: cada criterio con su evidencia y su forma de comprobarlo. |
| Calidad del trabajo | Formato verificado con Pint, 498 pruebas en verde y documentación por tema (README, PRUEBAS, PRUEBAS_UNITARIAS, CASOS_DE_PRUEBA, REGISTRO_DE_DEFECTOS, API, MANUAL_USUARIO). |
| Creatividad y originalidad | Cotizador con búsqueda real de autopartes y clasificador automotriz propio, portal del cliente sin cuenta con autorización por concepto y seguimiento con fotos. |
| Presentación y orden | Documentos con índice, tablas y enlaces entre sí; esta guía como punto de entrada. |
| Entrega y responsabilidad | Historial de commits y PR por sprint ([README §29.1](README.md#291-historial-de-integración)) y [CHANGELOG.md](CHANGELOG.md). |

---

## Configuración en las cuentas del proyecto

Estas cinco evidencias viven en la configuración de las cuentas (GitHub, UptimeRobot y Notion), no en el código. El repositorio ya incluye todo lo que necesitan:

| Evidencia | Dónde se activa | Qué la respalda en el repositorio |
| :--- | :--- | :--- |
| Ejecución de la CI en GitHub | *Settings → Billing and plans* (cuenta sin bloqueo de facturación) | `ci.yml` y `deploy.yml` listos; `composer ci` da el mismo resultado en local. |
| Protección de `main` | *Settings → Branches → Add rule* para `main`: *Require a pull request before merging*, *Require status checks to pass* (CI) y *Block force pushes* | Reglas descritas en [README §29.5](README.md#295-protección-de-la-rama-main). |
| Release de GitHub | *Releases → Draft a new release* → tag `v1.0.0` → notas de la sección `[1.0.0]` del CHANGELOG | Tag `v1.0.0` publicado y [CHANGELOG.md](CHANGELOG.md). |
| Monitor externo | UptimeRobot → *New monitor* → *Keyword* → `https://seibi.sbs/up`, palabra `Application up`, cada 5 minutos | `/up` revisa la aplicación y la base de datos (`HealthCheckTest`). |
| Tablero público | Notion → *Share → Publish* en la página del proyecto | Enlace ya incluido en el README y en esta guía. |
