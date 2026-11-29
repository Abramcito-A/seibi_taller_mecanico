## Descripción del cambio
<!-- Qué cambia y por qué. Enlaza la tarea o el criterio de la rúbrica. -->

## Tipo de cambio
- [ ] feat · [ ] fix · [ ] docs · [ ] refactor · [ ] test

## Comprobaciones realizadas
- [ ] `php artisan test --compact` sin fallos
- [ ] `vendor/bin/pint --dirty` aplicado
- [ ] `npm run build` sin errores
- [ ] Probado manualmente en escritorio y celular

## Seguridad
- [ ] No incluye `.env`, credenciales, claves de API ni datos reales de clientes
- [ ] Las rutas nuevas tienen middleware de sesión y rol

## Base de datos
- [ ] Migraciones nuevas y reversibles (sin modificar migraciones ya integradas)

## Conflictos
<!-- Si hubo conflictos: qué archivos y cómo se resolvieron (ver README, sección 29.6). -->

## Pendientes o riesgos conocidos

---

**Checklist del revisor** (README, sección 29.4)
- [ ] El PR resuelve un solo cambio y su rama parte de `main` actualizado.
- [ ] Las diferencias no incluyen archivos ajenos al cambio ni secretos.
- [ ] Las pruebas automatizadas pasan y hay pruebas nuevas para el comportamiento nuevo.
- [ ] Las rutas nuevas aplican autenticación, rol y pertenencia.
- [ ] El README se actualizó si cambió la instalación, la configuración o el comportamiento.
