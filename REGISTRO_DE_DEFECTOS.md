# 🐞 Registro de Defectos — SEIBI

Defectos encontrados durante la simulación completa en navegador (recepcionista → mecánico → cliente), las pruebas automatizadas, la puesta en producción y la revisión de calidad y seguridad del Sprint 8. Cada defecto indica severidad, pasos para reproducirlo, estado y resolución.

**Severidad:** **Alta** (seguridad, pérdida de datos o un flujo principal bloqueado) · **Media** (funcionalidad incorrecta con alternativa) · **Baja** (presentación o usabilidad).
**Estado:** **Corregido** (con prueba o verificación) · **Resuelto** (configuración del entorno) · **Abierto** (pendiente, con justificación).

## Resumen

| Severidad | Corregidos o resueltos | Abiertos |
| :--- | :---: | :---: |
| Alta | 4 | 0 |
| Media | 12 | 2 |
| Baja | 11 | 2 |
| **Total** | **27** | **4** |

No hay defectos de severidad Alta abiertos, que es el criterio de salida del [plan de pruebas](PRUEBAS.md#7-criterios-de-aceptación).

| ID | Defecto | Severidad | Módulo | Estado | Resolución |
| :--- | :--- | :---: | :--- | :---: | :--- |
| DEF-01 | Horas desfasadas 6 horas en fichas, órdenes y línea de tiempo del cliente | Alta | General | Corregido | `d6c8d8d` |
| DEF-02 | «Nueva cotización» crea un borrador vacío en cada visita | Media | Cotizaciones | Corregido | `d6c8d8d` |
| DEF-03 | El teléfono del cliente acepta letras | Media | Clientes | Corregido | `d6c8d8d` |
| DEF-04 | Tras iniciar el diagnóstico no hay botón para registrarlo | Media | Órdenes | Corregido | `d6c8d8d` |
| DEF-05 | «Agregar hallazgo» y «Agregar otro hallazgo» aparecen juntos | Baja | Diagnóstico | Corregido | `d6c8d8d` |
| DEF-06 | Cinco íconos no se muestran | Baja | Interfaz | Corregido | `d6c8d8d` |
| DEF-07 | Etiquetas sin acento («Reparacion») y «Mano obra» | Baja | Cotizaciones | Corregido | `d6c8d8d` |
| DEF-08 | El panel de recepción muestra el estado crudo `lista_entrega` | Baja | Panel | Corregido | `d6c8d8d` |
| DEF-09 | Placas y VIN se guardan en minúsculas | Baja | Vehículos | Corregido | `d6c8d8d` |
| DEF-10 | En el celular la pestaña activa queda fuera de la vista | Baja | Órdenes | Corregido | `d6c8d8d` |
| DEF-11 | Con un solo vehículo, el cliente debe elegirlo a mano | Baja | Recepción | Corregido | `d6c8d8d` |
| DEF-12 | Las fotos de celular (más de 2 MB) fallan y no hay acceso a la cámara | Alta | Evidencias | Corregido | `d6c8d8d` |
| DEF-13 | El correo de la cotización trae la URL de un túnel anterior | Media | Correo | Resuelto | Entorno |
| DEF-14 | En el celular la página carga sin estilos a través del túnel | Media | Entorno | Resuelto | Entorno |
| DEF-15 | Recuperar o cambiar la contraseña no cierra las demás sesiones | Alta | Seguridad | Corregido | `d6c8d8d` |
| DEF-16 | «Nuevo usuario» trae el rol Administrador preseleccionado | Media | Usuarios | Corregido | `d6c8d8d` |
| DEF-17 | Con MFA activo no se puede entrar en desarrollo local | Media | Seguridad | Corregido | `d6c8d8d` |
| DEF-18 | El middleware del mecánico dejaría pasar una orden no resuelta con ULID | Alta | Seguridad | Corregido | `98ee34a` |
| DEF-19 | El aprovisionamiento falla en Ubuntu 26.04 (`php8.5-opcache`) | Media | Despliegue | Corregido | `6585601` |
| DEF-20 | El primer despliegue marca error al borrar la página temporal | Baja | Despliegue | Corregido | `6585601` |
| DEF-21 | El pie del portal dice «antes de decidir» después de decidir | Baja | Portal | Corregido | `d6c8d8d` |
| DEF-22 | El servidor dejó de responder (apagado) | Media | Infraestructura | Resuelto | Operación |
| DEF-23 | El certificado HTTPS no incluía `www` y dependía de `sslip.io` | Media | Despliegue | Corregido | `84028c2` |
| DEF-24 | No existe el flujo de entrega y cierre de la orden | Media | Órdenes | Abierto | Aplazado |
| DEF-25 | El mecánico no recibe aviso cuando el cliente decide | Media | Cotizaciones | Abierto | Mejora |
| DEF-26 | La recepción no captura el kilometraje de ingreso | Baja | Recepción | Abierto | Mejora |
| DEF-27 | Textos con plurales «(s)» y folios largos | Baja | Interfaz | Abierto | Mejora |
| DEF-28 | El panel acepta contraseñas de 8 caracteres, aunque la consola exige 12 con complejidad | Media | Seguridad | Corregido | `dd0ed67` |
| DEF-29 | Los mensajes de validación genéricos aparecen en inglés | Baja | Interfaz | Corregido | `33799be` |
| DEF-30 | Las respuestas JSON 404 revelan el nombre interno del modelo | Baja | Seguridad | Corregido | `33799be` |
| DEF-31 | `/up` responde 200 aunque la base de datos no responda | Media | Monitoreo | Corregido | `feature/rubrica3-calidad` |

---

## Detalle

### DEF-01 · Horas desfasadas 6 horas · Alta · Corregido
- **Pasos:** registrar un cliente a las 19:10 (hora de Monterrey) y abrir su ficha; enviar una cotización y abrir el portal del cliente.
- **Esperado:** «25/11/2026 19:10» y una línea de tiempo en orden cronológico.
- **Obtenido:** la ficha mostraba 01:10 del día siguiente, y en el portal «Diagnóstico 13:13» aparecía **antes** de «Vehículo recibido 19:12».
- **Causa:** las tablas con fecha por defecto de MySQL guardaban hora local, Eloquent guardaba UTC y algunas vistas no convertían a la zona del taller.
- **Resolución:** sesión de MySQL en UTC (`config/database.php`), todas las fechas se muestran con `formatForDisplay()` en America/Monterrey y la fecha de ingreso se interpreta en hora local.

### DEF-02 · Borradores de cotización duplicados · Media · Corregido
- **Pasos:** como mecánico, abrir dos veces «Nueva cotización» (recargar o volver atrás).
- **Esperado:** un solo borrador.
- **Obtenido:** un borrador vacío nuevo en cada visita.
- **Resolución:** `CotizacionController::create()` reutiliza el borrador vacío del mecánico. Prueba: «opening a new quotation again reuses the empty draft».

### DEF-03 · Teléfono con letras · Media · Corregido
- **Pasos:** registrar un cliente con teléfono `87-1abc`.
- **Esperado:** error de validación.
- **Obtenido:** el cliente se guardaba.
- **Resolución:** regla de al menos 10 dígitos (admite espacios, guiones, paréntesis y lada) y campo `type="tel"`. Pruebas en `ClienteTest`.

### DEF-04 · Sin siguiente paso para el mecánico · Media · Corregido
- **Pasos:** como mecánico, abrir una orden recibida y presionar «Iniciar diagnóstico».
- **Esperado:** un botón para registrar el diagnóstico.
- **Obtenido:** solo «Volver» y las pestañas; el botón estaba escondido en la pestaña Diagnósticos.
- **Resolución:** la cabecera muestra «Registrar diagnóstico» y después «Agregar hallazgo» y «Crear cotización».

### DEF-05 · Botones de hallazgo duplicados · Baja · Corregido
- **Pasos:** registrar un hallazgo y volver a la pestaña Diagnósticos.
- **Obtenido:** «Agregar hallazgo» y «Agregar otro hallazgo» al mismo tiempo.
- **Resolución:** se dejó un solo botón.

### DEF-06 · Íconos faltantes · Baja · Corregido
- **Pasos:** abrir el editor de cotización y revisar la consola del navegador.
- **Obtenido:** «icon name was not found» para `save`, `file-text`, `lock`, `user-cog` y `user-plus`; los botones salían sin ícono.
- **Resolución:** íconos registrados en `resources/js/app.js`.

### DEF-07 · Etiquetas sin acento · Baja · Corregido
- **Obtenido:** «Reparacion», «Diagnostico» y «Mano obra».
- **Resolución:** etiquetas desde `Cotizacion::WORK_TYPE_LABELS` y `DetalleCotizacion::CONCEPT_TYPE_LABELS`.

### DEF-08 · Estado crudo en el panel · Baja · Corregido
- **Obtenido:** la tabla del panel de recepción mostraba `lista_entrega`.
- **Resolución:** se muestra «Lista para entrega».

### DEF-09 · Placas y VIN sin normalizar · Baja · Corregido
- **Pasos:** registrar un vehículo con placas `abc-12-34`.
- **Obtenido:** se guardaban en minúsculas, lo que dificulta buscarlas.
- **Resolución:** placas y VIN en mayúsculas y sin espacios. Prueba en `VehiculoTest`.

### DEF-10 · Pestaña activa fuera de la vista · Baja · Corregido
- **Pasos:** en el celular, abrir «Seguimiento de reparación» de una orden.
- **Obtenido:** la barra mostraba las primeras pestañas y la activa quedaba oculta.
- **Resolución:** la pestaña activa se centra al cargar (también después de cargar la fuente).

### DEF-11 · Vehículo único sin preseleccionar · Baja · Corregido
- **Resolución:** si el cliente tiene un solo vehículo, la recepción lo selecciona.

### DEF-12 · Fotos de celular rechazadas y sin cámara · Alta · Corregido
- **Pasos:** en el celular, adjuntar en la recepción una foto de 3 a 6 MB.
- **Esperado:** la foto se guarda.
- **Obtenido:** PHP aceptaba 2 MB por archivo y 8 MB por envío; además no había forma de tomar la foto con la cámara.
- **Resolución:** componente `<x-ui.photo-input>` con **Tomar foto** (cámara del celular o webcam) y **Elegir de galería**; el navegador reduce cada foto a 1600 px (una de 5.4 MB quedó en 627 KB). En producción el límite es 8 MB por archivo y 64 MB por envío.

### DEF-13 · URL de un túnel anterior en el correo · Media · Resuelto
- **Pasos:** cambiar el túnel de Cloudflare, actualizar `APP_URL` y enviar una cotización.
- **Obtenido:** el enlace usaba la URL anterior.
- **Causa:** la extensión de Python de VS Code inyectaba el `.env` en las terminales al abrirse; esa variable tenía prioridad sobre el archivo.
- **Resolución:** se documentó abrir una terminal nueva tras cambiar el `.env`. En producción no aplica.

### DEF-14 · Página sin estilos en el celular · Media · Resuelto
- **Causa:** con `npm run dev` los recursos apuntaban a `http://[::1]:5173`, inaccesible desde el celular.
- **Resolución:** usar `npm run build` al probar desde el celular. En producción siempre se sirven los recursos compilados.

### DEF-15 · Sesiones abiertas tras cambiar la contraseña · Alta · Corregido
- **Pasos:** abrir la cuenta en dos dispositivos y recuperar la contraseña en uno.
- **Esperado:** el otro dispositivo pierde el acceso.
- **Obtenido:** seguía dentro mientras tuviera actividad.
- **Resolución:** `UserSessionService` cierra todas las sesiones al recuperar o cambiar la contraseña y al desactivar la cuenta. Pruebas en `UserSessionTest`.

### DEF-16 · Rol Administrador preseleccionado · Media · Corregido
- **Pasos:** crear un usuario sin tocar el campo Rol.
- **Obtenido:** se creaba un administrador.
- **Resolución:** el campo empieza en «Selecciona un rol» y es obligatorio.

### DEF-17 · MFA bloquea el acceso en desarrollo · Media · Corregido
- **Causa:** en desarrollo local el guardia de correo cancela los mensajes a destinatarios distintos de `SEIBI_TEST_RECIPIENT`, y las cuentas no tenían celular.
- **Resolución:** solo con `APP_ENV=local`, si el correo se cancelará, el código también se escribe en el log. En producción los códigos nunca se registran. Pruebas en `TwoFactorAuthenticationTest`.

### DEF-18 · Respaldo del middleware del mecánico · Alta · Corregido
- **Causa:** al cambiar las URLs a ULID, el respaldo de `EnsureMechanicIsAssigned` seguía buscando la orden por su número; si la orden no se hubiera resuelto antes, no la encontraría y **dejaría pasar** la petición.
- **Resolución:** el respaldo usa `resolveRouteBinding()`. Prueba: «a mechanic still cannot open an order assigned to someone else through its ULID». Detectado en revisión, antes de liberar.

### DEF-19 · Aprovisionamiento en Ubuntu 26.04 · Media · Corregido
- **Obtenido:** `E: Unable to locate package php8.5-opcache`.
- **Causa:** desde PHP 8.5, OPcache viene integrado.
- **Resolución:** el script instala cada extensión solo si existe el paquete.

### DEF-20 · Error al borrar la página temporal · Baja · Corregido
- **Resolución:** la página temporal pertenece al usuario `deploy` y, si no se puede borrar, solo se avisa.

### DEF-21 · Texto del portal después de decidir · Baja · Corregido
- **Resolución:** el pie del seguimiento dice «Si tienes dudas sobre tu reparación, comunícate con el taller».

### DEF-22 · Servidor sin respuesta · Media · Resuelto
- **Obtenido:** SSH y HTTPS sin respuesta; desde fuera, el puerto 443 rechazaba la conexión.
- **Causa:** el VPS se había apagado o reiniciado.
- **Resolución:** al encenderlo, todos los servicios arrancaron solos y la versión activa siguió intacta. Mitigación: monitor de disponibilidad sobre `/up`.

### DEF-23 · Certificado sin `www` · Media · Corregido
- **Resolución:** `set-domain.sh` emite el certificado para `seibi.sbs` y `www.seibi.sbs` (con recarga de Nginx al renovar) y redirige `www` al dominio principal.

### DEF-24 · Sin entrega y cierre de la orden · Media · Abierto
- **Descripción:** la orden llega hasta «Lista para entrega»; los estados `entregada` y `cerrada` existen, pero ninguna pantalla los usa.
- **Justificación:** aplazado en el alcance (README §20.2, cambio 9), porque el cierre requiere definir el cobro.

### DEF-25 · Sin aviso al mecánico cuando el cliente decide · Media · Abierto
- **Descripción:** al autorizar o rechazar, en especial un concepto necesario, el mecánico solo se entera al abrir la orden.
- **Propuesta:** indicador en el panel y correo al mecánico.

### DEF-26 · Sin kilometraje de ingreso · Baja · Abierto
- **Descripción:** la columna `kilometraje_ingreso` existe, pero la recepción no la pide.

### DEF-27 · Plurales «(s)» y folios largos · Baja · Abierto
- **Descripción:** textos como «1 hallazgo(s)» y folios como `OS-20261126-KJMVJWAEXU`, difíciles de dictar por teléfono.

### DEF-28 · Política de contraseñas inconsistente · Media · Corregido
- **Pasos:** como administrador, crear un usuario con la contraseña `contrasena` (10 caracteres, sin mayúsculas, números ni símbolos); o restablecer una contraseña con `abcdefgh`.
- **Esperado:** la misma política que `seibi:user:create`: mínimo 12 caracteres con mayúsculas, minúsculas, números y símbolos.
- **Obtenido:** el panel y el restablecimiento aceptaban cualquier contraseña de 8 caracteres o más.
- **Causa:** cada formulario declaraba su propia regla (`min:8`); solo el comando de consola usaba la regla completa.
- **Resolución:** política única con `Password::defaults()` en `AppServiceProvider`, usada por los cuatro puntos. Pruebas: `PasswordRecoveryTest` y `UserManagementTest`.

### DEF-29 · Mensajes de validación en inglés · Baja · Corregido
- **Pasos:** enviar un formulario con un dato de tipo incorrecto que no tenga mensaje propio (por ejemplo, un nombre que no sea texto).
- **Obtenido:** «The nombre field must be a string.»
- **Resolución:** traducciones en `lang/es` y `APP_LOCALE=es`. Ahora dice «El campo nombre debe ser texto.» Prueba: `ErrorResponsesTest`.

### DEF-30 · El 404 en JSON revela el modelo · Baja · Corregido
- **Pasos:** pedir por `fetch` una orden o cotización que no existe.
- **Obtenido:** «No query results for model [App\Models\Cotizacion]», que revela la estructura interna (OWASP A05).
- **Resolución:** las respuestas JSON 401, 403, 404, 419 y 429 usan mensajes en español sin detalles internos (`bootstrap/app.php`). Prueba: `ErrorResponsesTest`.

### DEF-31 · Salud sin revisar la base de datos · Media · Corregido
- **Pasos:** detener MySQL y abrir `/up`.
- **Esperado:** 500, para que el despliegue regrese a la versión anterior y el monitor externo avise.
- **Obtenido:** 200, porque `/up` solo comprobaba que la aplicación arrancara.
- **Resolución:** un *listener* de `DiagnosingHealth` consulta la base de datos; si falla, `/up` responde 500 sin mostrar el error. Prueba: `HealthCheckTest`.
