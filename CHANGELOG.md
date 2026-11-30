# Registro de cambios

Todos los cambios relevantes de SEIBI se documentan aquí. El formato sigue [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/) y el proyecto usa [Versionado Semántico](https://semver.org/lang/es/): `MAYOR.MENOR.PARCHE`.

- **MAYOR:** cambios que rompen compatibilidad (por ejemplo, una migración que la versión anterior no soporta).
- **MENOR:** funcionalidad nueva compatible.
- **PARCHE:** correcciones.

Cada versión se publica con un tag `vX.Y.Z`; el tag dispara el despliegue a producción (ver la sección 31.7 del README).

## [Sin publicar]

### Agregado
- Prueba automatizada del flujo completo (recepción → diagnóstico → cotización → autorización del cliente → reparación → listo para entrega).
- Pruebas de seguridad de XSS, inyección SQL y CSRF.
- Reporte de cobertura de pruebas (PCOV) en la CI.
- Plan de pruebas, 34 casos de prueba documentados, registro de 27 defectos y manual de usuario actualizado.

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
