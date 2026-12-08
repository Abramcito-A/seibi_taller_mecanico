# Registro de cambios

Todos los cambios relevantes de SEIBI se documentan aquí. El formato sigue [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/) y el proyecto usa [Versionado Semántico](https://semver.org/lang/es/): `MAYOR.MENOR.PARCHE`.

- **MAYOR:** cambios que rompen compatibilidad (por ejemplo, una migración que la versión anterior no soporta).
- **MENOR:** funcionalidad nueva compatible.
- **PARCHE:** correcciones.

Cada versión se publica con un tag `vX.Y.Z`; el tag dispara el despliegue a producción (ver la sección 31.7 del README).

## [Sin publicar]

## [1.1.0] - 2026-12-07

Calidad interna, seguridad y documentación de las Rúbricas 3 y 4.

### Agregado
- Prueba automatizada del flujo completo (recepción → diagnóstico → cotización → autorización del cliente → reparación → listo para entrega).
- Pruebas de seguridad de XSS, inyección SQL y CSRF.
- Reporte de cobertura de pruebas (PCOV) en la CI.
- Plan de pruebas, 34 casos de prueba documentados, registro de 27 defectos y manual de usuario actualizado.
- Documentación de las APIs (`API.md`): endpoints JSON internos, catálogo de rutas por rol, portal del cliente e integraciones con SerpApi, Brevo y Twilio.
- Páginas de error propias (403, 404, 419, 429, 500 y 503) con un diseño común y acciones para continuar.
- Mensajes de validación, autenticación y paginación en español (`lang/es`, `APP_LOCALE=es`).
- Retrospectivas por sprint, Sprints 7 y 8 y riesgos actualizados en la sección 30 del README.
- `composer ci`: ejecuta en local los mismos pasos que la CI (Pint, build y suite completa).
- Guía de despliegue manual con los mismos scripts del workflow, para cuando GitHub Actions no esté disponible.
- Casos de prueba CP-35 a CP-37 y defectos DEF-28 a DEF-31.
- `PRUEBAS_UNITARIAS.md`: las 187 pruebas unitarias con resultados por archivo, casos PU-01 a PU-70 y verificación por mutación.
- `RUBRICAS.md`: guía de evidencias de las Rúbricas 3 y 4, criterio por criterio, con la forma de comprobar cada uno.

### Corregido
- `/up` ahora comprueba que la base de datos responda; si no, responde 500, con lo que el despliegue regresa a la versión anterior y el monitor externo avisa.

### Cambiado
- La validación y la autorización de clientes, vehículos, recepciones y cotizaciones pasaron a Form Requests (`app/Http/Requests`). Una cotización ajena responde 404 y una ya enviada responde 403 antes de revisar los datos.
- El JavaScript en línea de la recepción y de la cotización se movió a módulos (`resources/js`) que usan un cliente común (`requestJson`) con mensajes de error en español.
- Las respuestas JSON de error (401, 403, 404, 419 y 429) usan mensajes en español y no revelan nombres de modelos.

### Seguridad
- Política única de contraseñas: mínimo 12 caracteres con mayúsculas, minúsculas, números y símbolos al crear o editar usuarios y al restablecer la contraseña (antes, 8 caracteres en el panel).

## [1.0.0] - 2026-11-30

Primera versión en producción.

### Agregado
- Recepción de vehículos con fallas comunes, mecánico asignado y fotografías descritas tomadas con la cámara.
- Diagnóstico técnico con evidencias, cotizaciones con buscador de autopartes (SerpApi) y captura manual.
- Envío de cotizaciones por correo con enlace privado; el cliente autoriza o rechaza cada concepto.
- Seguimiento de la reparación con avances publicados, revisión final y estado «Lista para entrega».
- Verificación en dos pasos al iniciar sesión (código por correo o SMS).
- Recuperación de contraseña por correo, SMS, llamada telefónica y pregunta secreta.
- Pregunta secreta en el primer acceso, reactivable solo por el administrador.
- Mis sesiones: lista de dispositivos, cierre remoto y cierre automático al cambiar la contraseña.
- Bitácora de seguridad (`storage/logs/security-*.log`) y cabeceras de seguridad en todas las páginas.
- CI/CD con GitHub Actions y despliegue en un VPS de Hetzner con versiones atómicas y rollback.

### Seguridad
- Las URLs usan un identificador público aleatorio (ULID) en lugar del número consecutivo de cada registro: `/ordenes/01jdq8z3m4x7k2p9v6t5r0wcyh` en vez de `/ordenes/7`. Las URLs numéricas anteriores dejan de funcionar.

### Corregido
- Fechas y horas consistentes: MySQL guarda en UTC y la interfaz muestra la hora de Monterrey.
- «Nueva cotización» reutiliza el borrador vacío en lugar de crear duplicados.
- Validación del teléfono del cliente; placas y VIN en mayúsculas.
- Íconos que no se mostraban y etiquetas sin acento.

[Sin publicar]: https://github.com/Abramcito-A/seibi_taller_mecanico/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/Abramcito-A/seibi_taller_mecanico/releases/tag/v1.0.0
