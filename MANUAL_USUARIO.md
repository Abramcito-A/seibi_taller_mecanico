# 📘 Manual de Usuario — SEIBI

**Versión 1.0** · Sistema de Gestión de Taller Mecánico · **https://seibi.sbs**

Este manual explica cómo usar SEIBI en el trabajo diario del taller. Está organizado por rol: cada persona puede ir directamente a la sección de lo que le toca hacer.

> 📷 **Capturas pendientes:** los recuadros marcados con 📷 indican dónde se agregará una imagen de la pantalla.

---

## Contenido

1. [¿Qué es SEIBI?](#1-qué-es-seibi)
2. [Antes de empezar](#2-antes-de-empezar)
3. [Iniciar y cerrar sesión](#3-iniciar-y-cerrar-sesión)
4. [Recorrido general de una orden](#4-recorrido-general-de-una-orden)
5. [Recepcionista](#5-recepcionista)
6. [Mecánico](#6-mecánico)
7. [Cliente: revisar y autorizar la cotización](#7-cliente-revisar-y-autorizar-la-cotización)
8. [Administrador](#8-administrador)
9. [Estados del sistema](#9-estados-del-sistema)
10. [Preguntas frecuentes y mensajes comunes](#10-preguntas-frecuentes-y-mensajes-comunes)
11. [Credenciales de prueba](#11-credenciales-de-prueba)

---

## 1. ¿Qué es SEIBI?

SEIBI es una plataforma web para talleres mecánicos que reúne en un solo lugar:

- El registro de **clientes y vehículos**.
- La **recepción** del vehículo con fotografías de su estado inicial.
- El **diagnóstico** técnico que hace el mecánico.
- La **cotización**, con un buscador de refacciones en tiendas en línea.
- La **autorización del cliente** desde su celular, sin crear una cuenta.
- El **seguimiento de la reparación**, que el cliente consulta con el mismo enlace.

---

## 2. Antes de empezar

### 2.1. ¿Qué necesito?

- Una computadora, tableta o celular con conexión a internet.
- Un navegador actualizado (Chrome, Edge, Firefox o Safari).
- La dirección del sistema: **https://seibi.sbs**.
- Una cuenta de SEIBI que te entrega el **administrador del taller**. No existe registro público.
- Acceso a tu **correo** (ahí llega el código de verificación al iniciar sesión) y, de preferencia, un **celular** registrado por el administrador.

### 2.2. Roles

Cada cuenta tiene un rol y solo ve las opciones de ese rol.

| Rol | Qué hace |
| :--- | :--- |
| **Recepcionista** | Registra clientes y vehículos, recibe el vehículo, crea la orden de servicio y asigna al mecánico. |
| **Mecánico** | Diagnostica, cotiza, envía la cotización al cliente y registra el avance de la reparación. Solo ve las órdenes que tiene asignadas. |
| **Administrador** | Administra las cuentas del personal y el catálogo de fallas comunes. Consulta toda la operación. |
| **Cliente** | No tiene cuenta. Recibe un correo con un enlace privado para revisar, autorizar y dar seguimiento a su reparación. |

---

## 3. Iniciar y cerrar sesión

### 3.1. Iniciar sesión (verificación en dos pasos)

1. Abre **https://seibi.sbs**.
2. Escribe tu **Correo electrónico** y tu **Contraseña**. Con **Mostrar** puedes ver la contraseña mientras la escribes.
3. Presiona **Iniciar sesión**.
4. En **«Verifica que eres tú»** escribe el **código de 6 dígitos** que llegó a tu correo y presiona **Entrar**.
   - ¿No llegó? Usa **Reenviar al correo** o, si tu cuenta tiene celular, **Enviar por SMS**.
   - El código vence en 10 minutos y admite 5 intentos; después pide uno nuevo.

> 📷 Pantalla de inicio de sesión y pantalla «Verifica que eres tú».

Al entrar verás el **Panel**, con un resumen distinto para cada rol.

> 🔒 El código protege tu cuenta aunque alguien conozca tu contraseña. Si recibes un código que no pediste, cambia tu contraseña y avisa al administrador.

### 3.2. Primer acceso: pregunta secreta

La primera vez que entras (o cuando el administrador lo reactiva), SEIBI te pide elegir una **pregunta secreta** antes de continuar:

1. Elige una pregunta de la lista.
2. Escribe la **Respuesta** y confírmala. No importan mayúsculas, acentos ni espacios extra.
3. Presiona **Guardar pregunta**.

Solo tú conoces la respuesta; ni el administrador puede verla. Después ya no se muestra ni se puede cambiar por tu cuenta: si la olvidas, pide al administrador que te la **reactive**.

### 3.3. Si no puedes entrar

- **Datos incorrectos:** el sistema muestra un mensaje general sin indicar cuál dato falló, para proteger las cuentas. Revisa mayúsculas y espacios.
- **Demasiados intentos:** después de 5 intentos fallidos debes esperar un minuto antes de volver a intentar.
- **Cuenta desactivada:** si el administrador desactivó tu cuenta no podrás entrar, aunque la contraseña sea correcta.
- **Olvidé mi contraseña:** usa **«¿Olvidaste tu contraseña?»** (sección 3.4).

### 3.4. Recuperar la contraseña

En el inicio de sesión presiona **«¿Olvidaste tu contraseña?»**, elige un método y escribe el correo de tu cuenta:

| Método | Qué pasa |
| :--- | :--- |
| **Correo electrónico** | Llega un enlace para crear una contraseña nueva. Vence en 60 minutos y sirve una sola vez. |
| **Mensaje SMS** | Llega un código de 6 dígitos a tu celular registrado. |
| **Llamada telefónica** | Recibes una llamada que te dicta el código de 6 dígitos dos veces. |
| **Pregunta secreta** | Respondes la pregunta que elegiste en tu primer acceso. |

Después escribe tu **contraseña nueva** (mínimo 8 caracteres) y confírmala. Por seguridad, **se cierran tus sesiones en todos los dispositivos** y debes entrar de nuevo.

> 💡 El sistema responde igual exista o no la cuenta, para no revelar qué correos están registrados. Si no llega nada, revisa que escribiste el correo de tu cuenta y la carpeta de spam.

### 3.5. Mis sesiones (varios dispositivos)

Puedes tener SEIBI abierto en la computadora y en el celular al mismo tiempo. Con el ícono de **pantalla y celular** junto a **Salir** abres **Mis sesiones**:

- Verás cada dispositivo (navegador, sistema, IP y última actividad); el tuyo aparece como **«Este dispositivo»**.
- **Cerrar** termina la sesión en ese dispositivo; **Cerrar las demás sesiones** deja abierta solo la actual.
- Si no reconoces un dispositivo, ciérralo y cambia tu contraseña.

### 3.6. Cerrar sesión

Presiona **Salir** en el menú. Hazlo siempre que uses una computadora compartida.

---

## 4. Recorrido general de una orden

```
Recepcionista            Mecánico                         Cliente
─────────────            ────────                         ───────
Registra cliente   →
Registra vehículo  →
Nueva recepción    →   Inicia diagnóstico
(asigna mecánico)      Registra hallazgos
                       Crea la cotización
                       Envía la cotización       →   Recibe el correo
                                                      Autoriza o rechaza cada concepto
                       Inicia la reparación      ←
                       Registra y publica avances →   Ve el avance con el mismo enlace
                       Revisión final
                       Marca «Listo para entrega» →   «¡Tu vehículo está listo!»
```

---

## 5. Recepcionista

En el menú encontrarás **Panel**, **Órdenes de servicio**, **Clientes**, **Vehículos** y **Nueva recepción**.

### 5.1. Registrar un cliente

1. Entra a **Clientes** y presiona **Nuevo cliente**.
2. Captura **Nombre**, **Apellido**, **Teléfono**, **Correo electrónico** y, si quieres, la **Dirección**.
3. Presiona **Guardar cliente**.

> ⚠️ El **correo electrónico es obligatorio**: es la dirección a la que llegará la cotización.

> 📷 Formulario «Nuevo cliente».

### 5.2. Registrar un vehículo

1. Entra a **Vehículos** y presiona **Nuevo vehículo**.
2. Elige el **Cliente** dueño del vehículo.
3. Captura **Marca**, **Modelo**, **Año** (se elige de la lista), **Versión / Trim**, **Placas**, **Número de serie (VIN)** y **Kilometraje actual** (máximo 2,000,000 km).
4. Presiona **Guardar vehículo**.

> 💡 La **versión** ayuda al mecánico. Si incluye el motor (por ejemplo «1.6 Advance»), el buscador de refacciones avisa cuando una pieza es para otro motor.

### 5.3. Recibir un vehículo (Nueva recepción)

1. Presiona **Nueva recepción**.
2. En **Buscar cliente por teléfono**, escribe el teléfono en cualquier formato (`871 576 6792`, `+52 871-576-6792`). También puedes buscar por nombre o correo.
   - Si el cliente no existe, usa **Registrar cliente**.
3. Elige el **Vehículo** del cliente (si solo tiene uno, ya viene seleccionado).
   - Si el vehículo no está registrado, usa **Agregar vehículo**. Al guardarlo regresarás a la recepción con el cliente ya seleccionado.
4. En **Falla o servicio reportado** describe lo que indica el cliente. Los botones de **Fallas comunes** agregan una falla con un toque; un segundo toque la quita.
5. Elige el **Mecánico asignado**. Es obligatorio y **solo ese mecánico verá la orden**.
6. En **Fotografías del estado inicial** agrega hasta 10 fotos con **Tomar foto** (abre la cámara del celular o de la computadora) o **Elegir de galería**. Escribe en cada foto qué muestra, por ejemplo *«Rasguño en defensa delantera»*. Las fotos se reducen automáticamente antes de subirlas; con **Quitar** eliminas una antes de guardar.
7. Presiona **Guardar recepción**.

> 📷 Pantalla «Nueva recepción».

> 💡 Las fotos con descripción son la evidencia del estado en que llegó el vehículo y protegen al taller ante reclamos.

### 5.4. Corregir una recepción

Abre la orden en **Órdenes de servicio** y presiona **Corregir recepción**. Puedes ajustar la falla reportada, el mecánico, las fotos y sus descripciones.

---

## 6. Mecánico

En el menú verás **Mis órdenes**. Solo aparecen los vehículos que la recepción te asignó.

### 6.1. El expediente de la orden

Al abrir una orden verás estas pestañas:

| Pestaña | Contenido |
| :--- | :--- |
| **Resumen** | Datos principales y actividad reciente. |
| **Recepción** | Falla reportada y fotografías iniciales. |
| **Diagnósticos** | Hallazgos técnicos registrados. |
| **Cotizaciones** | Presupuestos de la orden y su estado. |
| **Seguimiento de reparación** | Trabajos autorizados, avances y etapas. |
| **Evidencias** | Todas las fotografías de la orden. |
| **Historial** | Cambios de estado de la orden. |

### 6.2. Diagnosticar

1. Presiona **Iniciar diagnóstico**. La orden pasa a «En diagnóstico».
2. Presiona **Registrar diagnóstico** (aparece arriba, en la cabecera de la orden) y captura:
   - **Título** (ej. *Balatas delanteras desgastadas*).
   - **Descripción** de lo encontrado.
   - **Severidad**: Baja, Media, Alta o Crítica.
   - **Recomendación** para el cliente.
   - **Fotografías técnicas** (opcional; hasta 5, con **Tomar foto** o **Elegir de galería**).
3. Guarda el hallazgo. Usa **Agregar hallazgo** para registrar más; cuando termines, **Crear cotización** aparece en la cabecera de la orden.

> ⚠️ **No se puede cotizar sin diagnóstico.** El botón **Nueva cotización** se habilita cuando la orden tiene al menos un hallazgo.

### 6.3. Crear una cotización

1. En la pestaña **Cotizaciones**, presiona **Nueva cotización**.
2. Captura el **Nombre del trabajo**, el **Tipo de trabajo** y una **Descripción**.
3. Presiona **Agregar concepto** por cada elemento y elige su tipo:

| Tipo | Campos | Cantidad |
| :--- | :--- | :--- |
| **Pieza (refacción)** | Refacción, marca, número de parte, precio unitario y datos de compra. | Números enteros. |
| **Servicio** | Servicio y precio del servicio. | Siempre 1. |
| **Mano de obra** | Trabajo, horas y tarifa por hora. | Horas con decimales (ej. 1.5). |
| **Otro** | Descripción y precio unitario. | Números enteros. |

4. Asigna a cada concepto una **prioridad**, obligatoria para enviar la cotización:
   - **Necesario:** requerido para la seguridad o el funcionamiento del vehículo.
   - **Recomendado:** conviene hacerlo pronto para evitar fallas mayores.
   - **Opcional:** mejora o mantenimiento que puede esperar.
5. El **Subtotal** y el **Total** se calculan solos. Guarda la cotización; queda como **Borrador** mientras no la envíes.

> 📷 Editor de cotización.

### 6.4. Buscar refacciones en línea

Dentro de la cotización:

1. En **Buscar refacción** escribe la pieza (ej. *balatas delanteras*) o un número de parte (ej. *GP3675M*) y presiona **Enter** o **Buscar ofertas**.
2. Cada resultado muestra precio, tienda e imagen, además de un aviso de compatibilidad con el vehículo de la orden:
   - **El vendedor menciona el vehículo:** el título incluye el modelo y, si hay, el rango de años.
   - **Posible incompatibilidad:** el título indica otro año, otra marca, otro motor u otro tipo de vehículo (moto, montacargas, etc.).
   - **Sin datos de compatibilidad:** la publicación no da información suficiente.
3. **Ver detalles** muestra la descripción y las características del producto.
4. **Agregar a cotización** crea el concepto con los datos de la oferta. Después puedes ajustar el precio o la cantidad.

> ⚠️ La compatibilidad **nunca se confirma** de forma automática. Verifica siempre el número de parte o la aplicación antes de cotizar.

> 💡 Si escribes un término ajeno a la mecánica (ej. *aceite de oliva*), el sistema no hace la búsqueda. Si el término es muy general (ej. *aceite*), agrega un detalle como *aceite de motor 5W-30*.

### 6.5. Enviar la cotización al cliente

1. Abre la cotización y presiona **Enviar cotización**.
2. Confirma el **Correo de destino**, que es el del cliente registrado.
3. El cliente recibe un correo con un **enlace privado** que vence a los **7 días**.

Después del envío:

- **Reenviar cotización:** manda de nuevo el correo si el cliente no lo recibió.
- **Crear nueva versión:** una cotización enviada **no se puede editar**. Si necesitas cambiar algo, crea una nueva versión. La anterior queda como «Sustituida» y su enlace deja de funcionar.
- **Registrar seguimiento:** cuando el cliente responda, anota qué harás (continuar con lo autorizado, contactar al cliente o preparar una nueva versión). La nota es obligatoria y queda en la bitácora.

> ⚠️ Si aparece **«El envío de correo está bloqueado por la configuración»**, avisa al administrador: falta configurar el servidor de correo del taller.

### 6.6. Seguimiento de la reparación

Cuando el cliente autoriza, cada concepto aceptado se convierte en un **trabajo autorizado** en la pestaña **Seguimiento de reparación**.

1. Presiona **Iniciar reparación**.
2. Para cada trabajo, usa **Registrar avance**:
   - Elige el trabajo y, si corresponde, su nuevo estado.
   - Escribe un **Título del avance** y una descripción, y agrega fotografías si quieres.
   - Elige la **Visibilidad**: *Actualización interna* (solo la ve el taller) o *Visible en el portal del cliente*.
3. Una actualización interna puede publicarse después con **Publicar al cliente**, confirmando que revisaste el texto y las fotos.
4. Lo publicado **no se edita ni se borra**: si hay un error, registra una *Corrección de una publicación*.
5. Si faltan piezas, marca la orden como **Esperando refacciones** e indica cuáles.
6. Al terminar, usa **Registrar revisión final** (ej. *Prueba de manejo sin ruidos, frenos y niveles verificados*).
7. Presiona **Marcar listo para entrega**. El cliente verá «¡Tu vehículo está listo!».

Estados de cada trabajo:

```
Pendiente ──► En proceso ──► Completado
    │             ▲   │
    ▼             │   ▼
 En espera ───────┘  En espera ──► No realizado
```

Reabrir un trabajo *Completado* o *No realizado* exige escribir un motivo.

> 🔒 En **Enlace del cliente** puedes **Revocar** el enlace (por ejemplo, si se envió a un correo equivocado). Debes escribir el motivo.

---

## 7. Cliente: revisar y autorizar la cotización

*Esta sección puede compartirse con el cliente.*

### 7.1. Revisar la cotización

1. Abre el correo del taller y presiona el enlace. No necesitas cuenta ni contraseña.
2. Verás el vehículo, la orden de servicio, la fecha de emisión y la fecha límite (**Vigente hasta**).
3. Cada concepto muestra su importe y su prioridad (*Necesario*, *Recomendado* u *Opcional*).

> 🔒 El enlace es personal. No lo compartas: quien lo tenga puede ver y autorizar tu cotización.

### 7.2. Registrar tu decisión

1. En cada concepto elige **Autorizar** o **Rechazar**. **Marcar todos como autorizados** acepta todos a la vez.
2. Si rechazas un concepto **Necesario**, el sistema te pide confirmar: *«Leí la advertencia y decido no autorizar este concepto.»*
3. Revisa el **Importe que autorizarás**.
4. Marca *«Revisé los conceptos y confirmo mi decisión.»* y presiona **Registrar mi decisión**.

La decisión se registra **una sola vez**. Si quieres cambiarla, comunícate con el taller.

> 📷 Portal del cliente desde el celular.

### 7.3. Seguir la reparación

Con el **mismo enlace** verás:

- La **Etapa actual** de tu vehículo.
- El **Avance de los trabajos** autorizados y las fotos que publique el taller.
- El aviso **«¡Tu vehículo está listo!»** cuando puedas recogerlo.

El enlace sigue disponible para consulta durante 30 días después de la entrega.

---

## 8. Administrador

En el menú verás además **Gestión de usuarios** y **Fallas comunes**.

### 8.1. Gestionar usuarios

1. Entra a **Gestión de usuarios** y presiona **Nuevo usuario**.
2. Captura **Nombre**, **Correo electrónico**, **Celular** (10 dígitos; se usa para los códigos por SMS y llamada), **Rol** (no viene preseleccionado) y una **Contraseña inicial** (mínimo 8 caracteres).
3. Presiona **Registrar usuario** y entrega los datos de acceso a la persona. En su primer acceso recibirá un código en su correo y elegirá su pregunta secreta.

Desde la lista puedes ver, en la columna **Recuperación**, qué métodos tiene listos cada cuenta (correo, SMS y pregunta secreta), y:

- **Editar** el nombre, el correo, el celular, el rol o la contraseña. Al cambiar la contraseña se cierran sus sesiones abiertas.
- **Pedirle una pregunta nueva** (en *Editar*): úsalo si olvidó su respuesta o cree que alguien la conoce; la elegirá en su siguiente acceso.
- **Cerrar sus sesiones** (en *Editar*, sección *Sesiones abiertas*): la saca de todos los dispositivos.
- **Desactivar** una cuenta. Se cierran sus sesiones y pierde el acceso de inmediato. Usa **Activar** para devolverle el acceso.

> 💡 Ya no es necesario asignar contraseñas a quien las olvida: cada persona puede recuperarla sola desde «¿Olvidaste tu contraseña?».

> 💡 Si la recepción no encuentra mecánicos al asignar una orden, revisa que haya al menos una cuenta con rol *Mecánico* activa.

### 8.2. Catálogo de fallas comunes

1. Entra a **Fallas comunes** y presiona **Nueva falla**.
2. Escribe la falla (ej. *Ruido al frenar*) y guarda.
3. Usa **Editar** para renombrarla, o desactívala para que deje de aparecer en la recepción.

---

## 9. Estados del sistema

### 9.1. Orden de servicio

| Estado | Significado |
| :--- | :--- |
| Recibida | El vehículo ingresó y espera diagnóstico. |
| En diagnóstico | El mecánico revisa el vehículo. |
| Esperando aprobación | La cotización se envió al cliente. |
| En reparación | Se realizan los trabajos autorizados. |
| Esperando refacciones | La reparación espera piezas. |
| Lista para entrega | Terminó la revisión final; el cliente puede recoger el vehículo. |
| Entregada / Cerrada | La orden terminó. |
| Cancelada | La orden se canceló. |

### 9.2. Cotización

| Estado | Significado |
| :--- | :--- |
| Borrador | Se puede editar; el cliente todavía no la ve. |
| Enviada · pendiente de respuesta | El cliente recibió el enlace. |
| Autorizada | El cliente aceptó todos los conceptos. |
| Autorizada parcialmente | El cliente aceptó solo algunos conceptos. |
| Rechazada | El cliente no aceptó ningún concepto. |
| Vencida | Pasaron 7 días sin respuesta. |
| Sustituida por otra versión | Se creó una versión nueva; este enlace ya no funciona. |
| Cancelada | La cotización se canceló. |

---

## 10. Preguntas frecuentes y mensajes comunes

**No me llega el código de verificación.**
Revisa la carpeta de spam y usa **Reenviar al correo**. Si tu cuenta tiene celular, pide el código **por SMS**. El código vence en 10 minutos.

**«El código venció o se agotaron los intentos».**
Pide un código nuevo (o inicia sesión otra vez). Cada código admite 5 intentos.

**«Demasiadas respuestas incorrectas» en la pregunta secreta.**
Espera 15 minutos o recupera tu contraseña por correo, SMS o llamada.

**Inicié sesión en una computadora ajena y olvidé salir.**
Desde otro dispositivo abre **Mis sesiones** y cierra esa sesión, o usa **Cerrar las demás sesiones**.

**No veo una orden que me corresponde (mecánico).**
Solo ves las órdenes en las que la recepción te eligió como **Mecánico asignado**. Pide a la recepción que corrija la asignación.

**El botón «Nueva cotización» está deshabilitado.**
Primero registra al menos un hallazgo de diagnóstico.

**No puedo editar una cotización enviada.**
Es intencional: el cliente debe autorizar exactamente lo que recibió. Usa **Crear nueva versión**.

**El cliente dice que su enlace no funciona.**
Puede haber vencido (7 días), haber sido sustituido por una nueva versión o revocado. Reenvía la cotización o crea una nueva versión.

**Aparece «El contenido de esta cotización cambió después de enviarse».**
El sistema detectó que el contenido no coincide con lo que se envió y bloqueó la autorización. Crea una nueva versión y envíala otra vez.

**«Revisa los campos marcados para continuar».**
Algún dato obligatorio falta o tiene un formato inválido. Los campos con error aparecen resaltados con la explicación.

**Me aparece «403» o «no tienes permiso».**
La pantalla no corresponde a tu rol. Si crees que deberías tener acceso, consulta al administrador.

---

---

## 11. Credenciales de prueba

Por seguridad, las contraseñas **no se publican en este manual ni en el repositorio**: el sistema está en producción con datos reales del taller. El administrador entrega, por un medio privado, una cuenta de prueba por rol (recepcionista, mecánico y administrador) con su correo y una contraseña temporal. Al primer acceso se pide el código de verificación (llega al correo de la cuenta) y la pregunta secreta.

Para probar como **cliente** no se necesita cuenta: basta con enviar una cotización a un correo propio y abrir el enlace que llega.

---

*Para la instalación, la configuración y los detalles técnicos consulta el [README](README.md). Para las pruebas consulta [PRUEBAS.md](PRUEBAS.md) y [CASOS_DE_PRUEBA.md](CASOS_DE_PRUEBA.md).*
