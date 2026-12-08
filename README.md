<div align="center">

# 🚗 SEIBI
### Sistema de Gestión de Taller Mecánico & Cotizador Inteligente de Autopartes

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Figma](https://img.shields.io/badge/Figma-F24E1E?style=for-the-badge&logo=figma&logoColor=white)](https://www.figma.com/design/PnxTdqqoSwtksCPH4iU0ay/Sin-t%C3%ADtulo?node-id=20-422&t=oQTyS8JAg6EfOdSp-1)

---

### 📋 Portada de Identificación del Proyecto

| Dato | Información |
| :--- | :--- |
| **Nombre del Alumno** | **Cesar Abraham Echavarria Perez** |
| **Grado y Grupo** | **9A** |
| **Equipo** | **Equipo 10** |
| **Sistema** | **SEIBI — Plataforma de Gestión Automotriz** |
| **Prototipo / Figma** | [🔗 Ver Diseño en Figma](https://www.figma.com/design/PnxTdqqoSwtksCPH4iU0ay/Sin-t%C3%ADtulo?node-id=20-422&t=oQTyS8JAg6EfOdSp-1) |

---

</div>

> **Plataforma web integral para talleres mecánicos independientes:** Centralización de clientes y vehículos, elaboración ágil de cotizaciones, seguimiento de órdenes de servicio y buscador multifuente de autopartes.

---

## 📑 Tabla de Contenidos

> [!TIP]
> **Revisión por criterio:** [RUBRICAS.md](RUBRICAS.md) lleva a la evidencia de cada criterio de las Rúbricas 3 y 4 y dice cómo comprobarla.

### 📌 [Rúbrica 1](#rúbrica-1)
1. [Planteamiento del Problema](#1-planteamiento-del-problema)
2. [Justificación del Proyecto](#2-justificación-del-proyecto)
   - [2.1. Impacto Operativo y Comercial](#21-impacto-operativo-y-comercial)
   - [2.2. Impacto para el Cliente](#22-impacto-para-el-cliente)
3. [Objetivos del Proyecto](#3-objetivos-del-proyecto)
   - [3.1. Objetivo General](#31-objetivo-general)
   - [3.2. Objetivos Específicos](#32-objetivos-específicos)
4. [Alcance del Proyecto](#4-alcance-del-proyecto)
5. [Limitaciones del Proyecto](#5-limitaciones-del-proyecto)
6. [Producto Mínimo Viable (MVP)](#6-producto-mínimo-viable-mvp)
   - [6.1. Funcionalidades Indispensables (P1)](#61-funcionalidades-indispensables-p1)
   - [6.2. Funcionalidades Complementarias (P2)](#62-funcionalidades-complementarias-sujetas-al-avance-p2)
7. [Requisitos del Sistema](#7-requisitos-del-sistema)
   - [7.1. Requisitos Funcionales](#71-requisitos-funcionales)
   - [7.2. Requisitos No Funcionales](#72-requisitos-no-funcionales)
8. [Análisis de Riesgos](#8-análisis-de-riesgos)
   - [8.1. Matriz de Riesgos](#81-matriz-de-riesgos)
9. [Metodología de Desarrollo y Responsabilidades](#9-metodología-de-desarrollo-y-responsabilidades)
   - [9.1. Metodología Propuesta](#91-metodología-propuesta)
   - [9.2. Iteraciones de Trabajo](#92-iteraciones-de-trabajo)
   - [9.3. Responsabilidades del Equipo](#93-responsabilidades-del-equipo)
   - [9.4. Distribución de Responsabilidades](#94-distribución-de-responsabilidades)
10. [Desglose de Tareas y Estimaciones](#10-desglose-de-tareas-y-estimaciones)
    - [10.1. Lista de Tareas](#101-lista-de-tareas)
11. [Cronograma de Seis Semanas](#11-cronograma-de-seis-semanas)
    - [11.1. Calendario de Trabajo](#111-calendario-de-trabajo)
    - [11.2. Control Semanal](#112-control-semanal)
12. [Arquitectura, Tecnologías y Patrones de Diseño](#12-arquitectura-tecnologías-y-patrones-de-diseño)
    - [12.1. Arquitectura Propuesta](#121-arquitectura-propuesta)
    - [12.2. Tecnologías](#122-tecnologías)
    - [12.3. Patrones de Diseño](#123-patrones-de-diseño)
13. [Wireframes de las Pantallas Principales](#13-wireframes-de-las-pantallas-principales)
14. [Definición e Inventario de Contenido](#14-definición-e-inventario-de-contenido)
    - [14.1. Inventario de Contenido](#141-inventario-de-contenido)
    - [14.2. Criterios de Comunicación](#142-criterios-de-comunicación)

---

### 📌 [Rúbrica 2](#rúbrica-2)
15. [Control de Versiones y Plataforma de Alojamiento](#15-control-de-versiones-y-plataforma-de-alojamiento)
    - [15.1. Sistema de Control de Versiones: Git](#151-sistema-de-control-de-versiones-git)
    - [15.2. Plataforma de Alojamiento: GitHub](#152-plataforma-de-alojamiento-github)
16. [Flujo de Trabajo con GitHub Flow](#16-flujo-de-trabajo-con-github-flow)
    - [16.1. Rama Principal (main)](#161-rama-principal-main)
    - [16.2. Nomenclatura de Ramas](#162-nomenclatura-de-ramas)
    - [16.3. Convención de Commits](#163-convención-de-commits)
    - [16.4. Gestión de Pull Requests](#164-gestión-de-pull-requests)
    - [16.5. Política de Combinación de Ramas](#165-política-de-combinación-de-ramas)
    - [16.6. Protección y Mantenimiento del Repositorio](#166-protección-y-mantenimiento-del-repositorio)
17. [Configuración y Parámetros del Entorno de Versiones](#17-configuración-y-parámetros-del-entorno-de-versiones)
    - [17.1. Parámetros Iniciales de Git](#171-parámetros-iniciales-de-git)
    - [17.2. Control de Accesos y Protección de Ramas](#172-control-de-accesos-y-protección-de-ramas)
    - [17.3. Configuración del Archivo .gitignore](#173-configuración-del-archivo-gitignore)
    - [17.4. Gestión de Credenciales y Autenticación](#174-gestión-de-credenciales-y-autenticación)
    - [17.5. Verificación y Mantenimiento de la Configuración](#175-verificación-y-mantenimiento-de-la-configuración)
18. [Diagramas del Sistema](#18-diagramas-del-sistema)
    - [18.1. Decisiones de Diseño Aplicadas](#181-decisiones-de-diseño-aplicadas)
    - [18.2. Arquitectura del Sistema](#182-arquitectura-del-sistema)
    - [18.3. Diagrama de Casos de Uso](#183-diagrama-de-casos-de-uso)
    - [18.4. Diagrama Entidad-Relación (DER)](#184-diagrama-entidad-relación-der)
    - [18.5. Reglas de Negocio del Modelo de Datos](#185-reglas-de-negocio-del-modelo-de-datos)
    - [18.6. Consideraciones Técnicas](#186-consideraciones-técnicas)
19. [Diccionario de Datos](#19-diccionario-de-datos)
    - [19.1. Descripción General y Convenciones](#191-descripción-general-y-convenciones)
    - [19.2. Estructura de Tablas de la Base de Datos](#192-estructura-de-tablas-de-la-base-de-datos)
    - [19.3. Relaciones entre las Tablas](#193-relaciones-entre-las-tablas)
    - [19.4. Reglas de Integridad y Validación](#194-reglas-de-integridad-y-validación)

---

### 📌 [Rúbrica 3](#rúbrica-3)
20. [Alineación con el Alcance, las Limitaciones y el MVP](#20-alineación-con-el-alcance-las-limitaciones-y-el-mvp)
    - [20.1. Cumplimiento del MVP](#201-cumplimiento-del-mvp)
    - [20.2. Cambios de Alcance respecto a la Unidad 1](#202-cambios-de-alcance-respecto-a-la-unidad-1)
    - [20.3. Limitaciones que se Mantienen](#203-limitaciones-que-se-mantienen)
21. [Cambios Implementados por Módulo](#21-cambios-implementados-por-módulo)
    - [21.1. Recepción del Vehículo (Recepcionista)](#211-recepción-del-vehículo-recepcionista)
    - [21.2. Diagnóstico y Cotización (Mecánico)](#212-diagnóstico-y-cotización-mecánico)
    - [21.3. Envío y Autorización de la Cotización](#213-envío-y-autorización-de-la-cotización)
    - [21.4. Seguimiento de la Reparación](#214-seguimiento-de-la-reparación)
    - [21.5. Roles y Permisos](#215-roles-y-permisos)
22. [Interfaz y Experiencia de Usuario](#22-interfaz-y-experiencia-de-usuario)
    - [22.1. Correspondencia con los Wireframes](#221-correspondencia-con-los-wireframes)
    - [22.2. Pantallas Nuevas no Contempladas en el Prototipo](#222-pantallas-nuevas-no-contempladas-en-el-prototipo)
    - [22.3. Diseño Responsivo y Sistema de Componentes](#223-diseño-responsivo-y-sistema-de-componentes)
23. [Implementación Técnica](#23-implementación-técnica)
    - [23.1. Frontend](#231-frontend)
    - [23.2. Backend](#232-backend)
    - [23.3. Integración entre Frontend y Backend](#233-integración-entre-frontend-y-backend)
    - [23.4. Estructura del Código](#234-estructura-del-código)
24. [Patrones de Diseño Aplicados](#24-patrones-de-diseño-aplicados)
25. [Base de Datos Actualizada](#25-base-de-datos-actualizada)
    - [25.1. Migraciones Incorporadas](#251-migraciones-incorporadas)
    - [25.2. Diagrama Entidad-Relación de las Entidades Nuevas](#252-diagrama-entidad-relación-de-las-entidades-nuevas)
    - [25.3. Diccionario de Datos de las Tablas Nuevas](#253-diccionario-de-datos-de-las-tablas-nuevas)
    - [25.4. Campos Agregados y Ajustes a Tablas Existentes](#254-campos-agregados-y-ajustes-a-tablas-existentes)
    - [25.5. Consultas, Índices e Integridad](#255-consultas-índices-e-integridad)
26. [Autenticación, Sesiones y Recuperación de Contraseñas](#26-autenticación-sesiones-y-recuperación-de-contraseñas)
    - [26.1. Autenticación Implementada](#261-autenticación-implementada)
    - [26.2. Autenticación Multifactor (MFA)](#262-autenticación-multifactor-mfa)
    - [26.3. Manejo de Multisesiones](#263-manejo-de-multisesiones)
    - [26.4. Recuperación de Contraseñas](#264-recuperación-de-contraseñas)
27. [Rutas Seguras y Control de Acceso](#27-rutas-seguras-y-control-de-acceso)
    - [27.1. Capas de Protección](#271-capas-de-protección)
    - [27.2. Matriz de Permisos por Rol](#272-matriz-de-permisos-por-rol)
    - [27.3. Portal Público del Cliente](#273-portal-público-del-cliente)
28. [Seguridad y Buenas Prácticas](#28-seguridad-y-buenas-prácticas)
29. [Control de Versiones y Políticas de Pull Request](#29-control-de-versiones-y-políticas-de-pull-request)
    - [29.1. Historial de Integración](#291-historial-de-integración)
    - [29.2. Ajustes a la Política de Combinación](#292-ajustes-a-la-política-de-combinación)
    - [29.3. Plantilla de Pull Request](#293-plantilla-de-pull-request)
    - [29.4. Checklist de Revisión](#294-checklist-de-revisión)
    - [29.5. Protección de la Rama main](#295-protección-de-la-rama-main)
    - [29.6. Resolución de Conflictos](#296-resolución-de-conflictos)
30. [Metodología y Análisis de Riesgos por Sprint](#30-metodología-y-análisis-de-riesgos-por-sprint)
    - [30.1. Organización de los Sprints](#301-organización-de-los-sprints)
    - [30.2. Roles y Ceremonias](#302-roles-y-ceremonias)
    - [30.3. Definición de Terminado (DoD)](#303-definición-de-terminado-dod)
    - [30.4. Análisis de Riesgos por Sprint](#304-análisis-de-riesgos-por-sprint)
    - [30.5. Retrospectiva por Sprint](#305-retrospectiva-por-sprint)
31. [Guía Técnica de Instalación, Ejecución y Despliegue](#31-guía-técnica-de-instalación-ejecución-y-despliegue)
    - [31.1. Requisitos](#311-requisitos)
    - [31.2. Instalación](#312-instalación)
    - [31.3. Variables de Entorno](#313-variables-de-entorno)
    - [31.4. Ejecución Local y Pruebas en Celular](#314-ejecución-local-y-pruebas-en-celular)
    - [31.5. Pruebas Automatizadas](#315-pruebas-automatizadas)
    - [31.6. Comandos de Mantenimiento y Tareas Programadas](#316-comandos-de-mantenimiento-y-tareas-programadas)
    - [31.7. Despliegue a Producción (VPS Hetzner)](#317-despliegue-a-producción-vps-hetzner)
    - [31.8. Integración y Despliegue Continuos (GitHub Actions)](#318-integración-y-despliegue-continuos-github-actions)
    - [31.9. Proceso de Liberación (Release)](#319-proceso-de-liberación-release)
    - [31.10. Monitoreo y Registros](#3110-monitoreo-y-registros)
32. [Estado de Cumplimiento y Pendientes](#32-estado-de-cumplimiento-y-pendientes)

---

### 📌 [Rúbrica 4](#rúbrica-4)
33. [Pruebas: Plan, Casos, Seguridad y Defectos](#33-pruebas-plan-casos-seguridad-y-defectos)
34. [Producción, Liberación y Monitoreo](#34-producción-liberación-y-monitoreo)
35. [Manual de Usuario](#35-manual-de-usuario)
36. [Estado de Cumplimiento de la Rúbrica 4](#36-estado-de-cumplimiento-de-la-rúbrica-4)

---

<a id="rubrica-1"></a>
# Rúbrica 1

---

## 1. Planteamiento del Problema

En los talleres mecánicos independientes, el registro de clientes, vehículos, diagnósticos, cotizaciones y avances de reparación suele mantenerse de forma fragmentada en documentos físicos, hojas de cálculo o aplicaciones de mensajería instantánea. Esta dispersión genera múltiples fricciones operativas:

- **Desorganización de expedientes:** Dificultad para consultar el historial de servicio acumulado por cada vehículo de manera centralizada.
- **Búsqueda lenta e ineficiente de refacciones:** Al cotizar, el personal debe navegar en múltiples tiendas en línea y plataformas comerciales, copiando manualmente descripciones, precios, números de parte y enlaces. Al cotizar múltiples refacciones, el proceso se vuelve repetitivo, propiciando demoras e inconsistencias en la captura.
- **Riesgo de incompatibilidad:** Piezas con funciones similares no siempre son compatibles entre distintas versiones o motorizaciones. Una búsqueda general no garantiza que el componente sea apto; la compatibilidad final exige validación técnica humana antes de confirmar el presupuesto.
- **Falta de certidumbre para el cliente:** Presupuestos poco desglosados y la ausencia de información en tiempo real sobre el avance de la reparación generan desconfianza e incrementan las llamadas recurrentes solicitando actualizaciones.
---

## 2. Justificación del Proyecto

El proyecto surge de la necesidad de optimizar los procesos operativos de un taller mecánico mediante la centralización de la información y la automatización de tareas administrativas. Se busca reducir el tiempo invertido en la elaboración de cotizaciones, especialmente durante la búsqueda de refacciones en diferentes tiendas y plataformas digitales.

Para ello, se propone integrar un buscador multifuente de autopartes que permita consultar distintas opciones comerciales desde un mismo lugar, facilitando la comparación de precios y la selección de piezas adecuadas para cada vehículo. De esta manera, **SEIBI** pretende agilizar el trabajo del personal, reducir la captura manual de información y mejorar la organización y claridad de las cotizaciones entregadas a los clientes.

### 2.1. Impacto Operativo y Comercial
- **Centralización total:** La gestión de clientes y vehículos en una base de datos relacional permite recuperar expedientes completos desde una sola plataforma.
- **Agilidad en la consulta:** El buscador multifuente minimiza la apertura simultánea de pestañas y la recaptura de datos.
- **Trazabilidad de ofertas:** Al seleccionar una refacción comercial, sus datos (precio de referencia, origen y enlace) se integran directamente a la línea de cotización.

### 2.2. Impacto para el Cliente
- **Presupuestos claros y desglosados:** Visualización separada de refacciones, mano de obra, subtotales y total estimado.
- **Transparencia y evidencia:** Posibilidad de anexar notas explicativas y fotografías diagnósticas como respaldo del servicio.
- **Portal de seguimiento:** Consulta del presupuesto y del estatus de la orden mediante un enlace seguro de solo lectura, reduciendo consultas redundantes por teléfono o chat.

---

## 3. Objetivos del Proyecto

### 3.1. Objetivo General
Desarrollar una aplicación web responsiva para apoyar la gestión de un taller mecánico mediante el registro de clientes y vehículos, la elaboración de cotizaciones y el seguimiento básico de órdenes de servicio, incorporando un buscador multifuente de autopartes que reduzca el trabajo manual de búsqueda y captura y facilite la revisión de opciones comerciales por parte del personal.

### 3.2. Objetivos Específicos
- **Centralizar la información:** Implementar el registro y la consulta de clientes y vehículos, incluyendo marca, modelo, año, motorización y notas relevantes del historial de servicio.
- **Agilizar la cotización:** Permitir agregar refacciones y mano de obra, editar cantidades y precios, calcular subtotales y total, y conservar los datos de las ofertas seleccionadas como referencia.
- **Integrar el buscador de autopartes:** Consultar una API agregadora a partir de los datos del vehículo y el nombre de la pieza, mostrar en un formato uniforme los campos disponibles y permitir seleccionar una oferta para incorporarla a la cotización.
- **Apoyar la revisión de compatibilidad:** Mostrar los datos del vehículo y los identificadores de la pieza que la fuente proporcione, cuando estén disponibles, indicando que la compatibilidad final debe ser confirmada por el personal del taller.
- **Facilitar la comunicación:** Permitir adjuntar una imagen de evidencia a una orden y actualizar su estado mediante etapas predefinidas que el cliente pueda consultar con un enlace de solo lectura.
- **Diseñar una interfaz responsiva:** Procurar que las pantallas principales puedan utilizarse desde computadoras y teléfonos mediante un navegador web.

---

## 4. Alcance del Proyecto

El proyecto comprende el diseño, desarrollo y puesta en marcha de un prototipo web responsivo para gestionar la operativa básica del taller y agilizar la cotización.

### Funcionalidades contempladas en la primera versión:
- **Acceso administrativo:** Autenticación protegida para el personal responsable del taller.
- **Gestión de clientes y vehículos:** CRUD (creación, lectura, actualización y eliminación) con vinculación directa entre propietarios y vehículos.
- **Órdenes y cotizaciones:** Creación de presupuestos con cálculo automático de totales (piezas + mano de obra) vinculados al historial del vehículo.
- **Buscador inteligente y multifuente de autopartes:** Consulta comercial combinada (marca, modelo, año, motorización + pieza) mediante una API agregadora (como SerpApi / Google Shopping), normalizando campos como título, comercio, precio, moneda, imagen y enlace.
- **Selección e incorporación ágil:** Traspaso directo de la oferta comercial a la línea de cotización guardando una copia estática de los datos de referencia, con fallback a captura manual.
- **Evidencia y seguimiento básico:** Registro de estados del servicio (*Recepción*, *Diagnóstico*, *Esperando refacción*, *En reparación*, *Listo para entrega*) y carga de imagen diagnóstica (JPG/PNG).
- **Portal de cliente:** Acceso web de solo lectura a través de token/enlace único para consulta de avance y cotización.

---

## 5. Limitaciones del Proyecto

Para asegurar la entrega en un desarrollo individual en el plazo estimado de 6 semanas, se establecen las siguientes delimitaciones:

| Área | Fuera de Alcance | Alternativa / Enfoque Adoptado |
| :--- | :--- | :--- |
| **Inventario físico** | No incluye control de almacén, stock físico ni órdenes de compra automáticas. | La búsqueda comercial se utiliza exclusivamente como catálogo de referencia y cotización. |
| **Integraciones API** | No se desarrollarán conexiones directas independientes por tienda (Amazon, Mercado Libre, AutoZone). | Se utiliza una única API agregadora comercial (ej. SerpApi / Google Shopping). |
| **Compatibilidad automática** | Sin decodificación VIN automatizada ni catálogo propio de cruce de números OE/OEM. | Se presentan los datos del vehículo y de la pieza para validación y confirmación del mecánico. |
| **Precios y disponibilidad** | Sin sincronización en vivo posterior al guardado. | Se almacena una instantánea del precio consultado; el personal puede ajustar precios manualmente. |
| **Pasarelas de pago y fiscal** | Sin cobro con tarjeta, TPV ni emisión de facturas fiscales (CFDI). | Generación de cotizaciones informativas y presupuestos de servicio. |
| **Aplicación nativa** | Sin aplicaciones móviles nativas para iOS o Android. | Diseño web 100% responsivo adaptable a navegadores de escritorio y móviles. |
| **Servicios externos** | Dependencia de cuotas y disponibilidad de la API comercial. | Captura manual siempre disponible como mecanismo de contingencia. |
| **Funciones avanzadas diferidas** | Sin WebSockets, recordatorios programados por WhatsApp/SMS o video diagnóstico. | Evaluables para versiones posteriores tras consolidar el núcleo del sistema. |

---

## 6. Producto Mínimo Viable (MVP)

El MVP se estructura en dos fases de prioridad para salvaguardar la viabilidad del proyecto:

### 6.1. Funcionalidades Indispensables (P1)
1. **Autenticación administrativa:** Control de acceso seguro al panel de gestión.
2. **Gestión integral de clientes y vehículos:** Registro y consulta relacional con ficha técnica básica.
3. **Buscador multifuente de autopartes:** Conexión con una API agregadora con presentación normalizada.
4. **Incorporación a cotización y captura manual:** Selección rápida de ofertas de la API o registro manual alternativo ante fallos o ausencias de resultados.
5. **Generador y calculador de cotizaciones:** Cálculo automático de subtotales, mano de obra y totales.
6. **Almacenamiento persistente:** Historial de cotizaciones asociadas al cliente y vehículo.

### 6.2. Funcionalidades Complementarias Sujetas al Avance (P2)
1. **Evidencia fotográfica:** Subida de al menos una fotografía (JPG/PNG) del diagnóstico.
2. **Seguimiento del servicio para clientes:** Enlace web público de solo lectura con estados predefinidos de la orden.
---

## 7. Requisitos del Sistema

### 7.1. Requisitos Funcionales

| ID | Requisito Funcional | Criterio de Aceptación | Prioridad |
| :--- | :--- | :--- | :---: |
| **RF-01** | **Autenticación administrativa**<br>El sistema deberá permitir que el usuario administrador inicie sesión y bloquear las funciones de gestión cuando no exista una sesión válida. | Un usuario no autenticado no puede acceder a las pantallas ni acciones administrativas. | **P1** |
| **RF-02** | **Gestión de clientes**<br>El administrador podrá registrar, consultar, editar y eliminar los datos necesarios del cliente. | Los cambios se guardan en la base de datos y se reflejan al volver a consultar el registro. | **P1** |
| **RF-03** | **Gestión de vehículos**<br>Cada vehículo deberá estar relacionado con un cliente y guardar, como mínimo, marca, modelo, año y motorización, además de notas opcionales. | El sistema permite crear y consultar vehículos y muestra su relación con el cliente correcto. | **P1** |
| **RF-04** | **Gestión de órdenes y cotizaciones**<br>El administrador podrá crear una cotización vinculada a un cliente y un vehículo, así como consultar las cotizaciones guardadas. | Cada cotización conserva la relación con su cliente y vehículo. | **P1** |
| **RF-05** | **Búsqueda multifuente**<br>El sistema consultará una API agregadora a partir del nombre o tipo de refacción y los datos del vehículo disponibles. | Al enviar una búsqueda válida, la aplicación presenta resultados de la API o informa claramente que no hubo resultados o que ocurrió un error. | **P1** |
| **RF-06** | **Presentación uniforme de resultados**<br>Los resultados se mostrarán en un formato común con los campos disponibles, tales como título del producto, comercio, precio, moneda, enlace, imagen y número de parte. | Los campos ausentes no rompen la pantalla ni se sustituyen por datos inventados. | **P1** |
| **RF-07** | **Selección de una oferta**<br>El administrador podrá elegir un resultado y agregarlo a una cotización. Se guardará una copia de los datos disponibles en el momento de la selección, incluido el precio consultado y el enlace de origen. | La pieza seleccionada aparece como línea de cotización con su información recuperada. | **P1** |
| **RF-08** | **Captura manual alternativa**<br>El administrador podrá agregar una refacción manualmente si la API no devuelve resultados o no está disponible. | La creación de una cotización puede completarse sin depender de la respuesta del proveedor externo. | **P1** |
| **RF-09** | **Cálculo de cotización**<br>El administrador podrá especificar cantidad y precio de refacciones y mano de obra; el sistema calculará los importes y el total. | Al modificar cantidad o precio, subtotales y total se actualizan correctamente. | **P1** |
| **RF-10** | **Notas de cotización**<br>El administrador podrá agregar una nota aclaratoria al presupuesto. | La nota se guarda y aparece al consultar la cotización. | **P1** |
| **RF-11** | **Seguimiento del servicio**<br>El administrador podrá cambiar el estado de una orden entre estados predefinidos. El cliente podrá consultar la cotización y el estado mediante un enlace de solo lectura. | El estado actualizado se muestra al volver a abrir el enlace; el cliente no puede editar la información. | **P2** |
| **RF-12** | **Evidencia fotográfica**<br>El sistema permitirá adjuntar al menos una imagen JPG o PNG a una orden. | Una imagen válida se guarda y puede visualizarse al consultar la orden; un archivo no permitido se rechaza con un mensaje comprensible. | **P2** |

---

### 7.2. Requisitos No Funcionales

| ID | Requisito No Funcional | Criterio de Aceptación | Prioridad |
| :--- | :--- | :--- | :---: |
| **RNF-01** | **Diseño responsivo**<br>Las pantallas principales deberán adaptarse a escritorio y móvil mediante navegador web. | El formulario de búsqueda y la cotización pueden utilizarse en una pantalla móvil sin desplazamiento horizontal de toda la página. | **P1** |
| **RNF-02** | **Protección de credenciales y acceso**<br>Las rutas administrativas deberán validar la sesión en el servidor; las claves de la API externa no se expondrán en el frontend ni en el repositorio público. | Las pantallas privadas no son accesibles sin iniciar sesión y la clave del proveedor solo se utiliza desde el backend. | **P1** |
| **RNF-03** | **Validación de datos**<br>Los formularios deberán validar los campos obligatorios, formatos y valores numéricos antes de guardar. | Los formularios muestran mensajes ante campos requeridos vacíos o cantidades y precios inválidos. | **P1** |
| **RNF-04** | **Manejo de fallos externos**<br>La aplicación deberá informar cuando la búsqueda externa no responda, falle o no encuentre resultados y conservar disponible la captura manual. | El error de la API no bloquea la creación ni el guardado de una cotización manual. | **P1** |
| **RNF-05** | **Integridad de la cotización**<br>Los importes se calcularán con valores numéricos y las cotizaciones guardadas conservarán los datos que se seleccionaron. | Las pruebas con cantidades y precios conocidos producen los subtotales y totales esperados; la cotización existente no cambia si después cambia la publicación externa. | **P1** |
| **RNF-06** | **Separación de la integración**<br>Las llamadas a la API se realizarán desde el backend y se mantendrán separadas de la lógica de cotización. | La búsqueda puede adaptarse a otro proveedor modificando el módulo de integración, sin reconstruir el cálculo de cotizaciones. | **P1** |
| **RNF-07** | **Claridad sobre precios y compatibilidad**<br>La aplicación presentará el origen y el precio consultado cuando esos datos estén disponibles y no afirmará compatibilidad automática sin respaldo de una fuente confiable. | La interfaz indica que la compatibilidad debe ser confirmada por el personal del taller y que los datos comerciales pueden cambiar. | **P1** |
| **RNF-08** | **Privacidad del acceso del cliente**<br>El enlace de consulta deberá permitir únicamente lectura de la orden correspondiente y no exponer datos de otras órdenes. | Un enlace de prueba solo muestra la información de la orden asociada y no ofrece acciones de edición. | **P2** |
| **RNF-09** | **Rendimiento de pantallas internas**<br>En el entorno de prueba y con un conjunto de hasta 100 clientes y vehículos, las pantallas que consulten datos locales deberán responder en menos de 3 segundos, sin contar el tiempo de respuesta de la API externa. | Se mide la carga de las pantallas principales en una prueba local documentada. | **P2** |

---

## 8. Análisis de Riesgos

El análisis prioriza los eventos que podrían amenazar el flujo principal dentro de las seis semanas de desarrollo individual.

### 8.1. Matriz de Riesgos

| ID | Riesgo | Prob. | Impacto | Prevención y Mitigación | Plan de Contingencia |
| :---: | :--- | :---: | :---: | :--- | :--- |
| **R-01** | La API no ofrece resultados suficientes o acceso viable. | **Alta** | **Alto** | Probar búsquedas reales en la semana 1 y revisar campos, límites, costos y condiciones. | Evaluar otra API y conservar captura manual; no simular resultados reales. |
| **R-02** | La integración o el crecimiento del alcance retrasa el desarrollo. | **Alta** | **Alto** | Aislar la API; mantener búsqueda, selección y cotización como P1; posponer extras. | Entregar el flujo principal y dejar documentadas las funciones P2. |
| **R-03** | Se selecciona una pieza incompatible con el vehículo. | **Media** | **Alto** | Incluir datos del vehículo y número de parte si existe; exigir revisión del mecánico. | Advertir que la búsqueda no certifica compatibilidad y permite corregir la línea. |
| **R-04** | Hay errores de cálculo o relaciones incorrectas entre datos. | **Media** | **Alto** | Validar formularios y probar cantidades, precios, subtotales, totales y relaciones. | Corregir antes de entregar; mantener cotizaciones guardadas editables. |
| **R-05** | Se expone una clave de API o un cliente accede a otra orden. | **Media** | **Alto** | Proteger rutas, guardar claves en variables de entorno del servidor y limitar cada enlace a una orden. | Rotar credenciales si es necesario y comprobar que los enlaces no permiten acceder a otros registros. |
| **R-06** | El tiempo disponible se reduce por estudio, trabajo o problemas técnicos. | **Alta** | **Alto** | Usar hitos semanales, revisar avances y reservar los últimos días para pruebas. | Aplazar primero evidencia fotográfica y seguimiento P2; no sacrificar búsqueda, captura manual ni cálculo correcto. |

---

## 9. Metodología de Desarrollo y Responsabilidades

### 9.1. Metodología Propuesta
Se propone un enfoque **iterativo e incremental con organización Kanban**. El trabajo se estructura en bloques pequeños, priorizados por su aporte al flujo principal y validados antes de continuar.

- **Estados del Tablero Kanban:** `Pendiente` ➔ `En Proceso` ➔ `En Revisión / Pruebas` ➔ `Terminado`
- **Límite de WIP (Work in Progress):** Máximo 1 o 2 tareas simultáneas para evitar dispersión.
- **Revisiones periódicas:** Evaluación semanal contra los hitos del cronograma.

### 9.2. Iteraciones de Trabajo

| Iteración | Actividades Principales | Resultado Verificable |
| :---: | :--- | :--- |
| **1. Preparación** | Validar API; cerrar requisitos; modelo de datos; wireframes y configuración inicial. | Prueba de API documentada, diagrama de datos y proyecto ejecutable. |
| **2. Gestión Básica** | Autenticación y CRUD de clientes y vehículos. | Registros guardados y relacionados correctamente. |
| **3. Cotizaciones** | Órdenes, líneas de refacción, mano de obra y cálculo; consulta manual. | Cotización guardada y totales comprobados. |
| **4. Buscador** | Conector con proveedor, pantalla de resultados, selección de oferta y captura de referencia. | Una oferta puede convertirse en una línea de cotización. |
| **5. Complementos** | Diseño responsivo, evidencia fotográfica y seguimiento básico si el núcleo funciona. | Pantallas utilizables en móvil; funciones complementarias verificadas. |
| **6. Cierre** | Pruebas de flujo, seguridad, corrección de errores y preparación de entrega. | Versión demostrable, lista de pruebas y guía breve de instalación. |

### 9.3. Responsabilidades del Equipo
El proyecto será desarrollado de manera individual por **Cesar Abraham Echavarria Perez** (Grado 9A, Equipo 10), asumiendo las responsabilidades integrales de análisis, planificación, diseño, desarrollo, pruebas, aseguramiento de calidad y documentación técnica del sistema.

### 9.4. Distribución de Responsabilidades

| Responsabilidad / Área | Tareas Principales |
| :--- | :--- |
| **Análisis, Coordinación y Diseño** | Definir requisitos, priorizar tareas, actualizar el tablero, preparar wireframes y documentar decisiones. |
| **Desarrollo e Integración** | Implementar pantallas, lógica de negocio, base de datos y conexión con la API externa. |
| **Pruebas, Calidad y Entrega** | Ejecutar criterios de aceptación, revisar permisos, corregir defectos y preparar la demostración e instrucciones. |

---

## 10. Desglose de Tareas y Estimaciones

Estimaciones calculadas en días laborables de desarrollo individual. Ante desviaciones, se priorizarán estrictamente las tareas P1 aplazando P2 para no comprometer el flujo principal.

### 10.1. Lista de Tareas

| ID | Tarea | Esfuerzo Estimado | Dependencias | Criterio de Terminado |
| :---: | :--- | :---: | :---: | :--- |
| **T-01** | Prueba de viabilidad de la API agregadora. | 1 día | Ninguna | Consulta real ejecutada; campos, límites, acceso y riesgos anotados. |
| **T-02** | Cerrar requisitos, modelo de datos y wireframes. | 2 días | T-01 (en paralelo) | Documento y navegación de pantallas definidos; entidades y relaciones revisadas. |
| **T-03** | Crear proyecto, configurar entorno y autenticación. | 2 días | T-02 | El sistema se ejecuta e impide acceso administrativo sin sesión. |
| **T-04** | Implementar CRUD de clientes y vehículos. | 2 días | T-03 | Crear, consultar, editar y eliminar registros relacionados; validaciones básicas activas. |
| **T-05** | Implementar órdenes, cotizaciones y cálculo manual. | 3 días | T-04 | Guardar cotización y comprobar importes con casos conocidos. |
| **T-06** | Crear servicio de backend para consultar la API. | 2 días | T-01, T-03 | El backend consulta la fuente sin exponer la clave al navegador. |
| **T-07** | Diseñar resultados normalizados del buscador. | 2 días | T-06 | Se muestran resultados aunque falten campos opcionales. |
| **T-08** | Agregar oferta a cotización y captura manual alternativa. | 2 días | T-05, T-07 | La oferta queda guardada como referencia y la cotización funciona si falla la API. |
| **T-09** | Implementar evidencia y seguimiento básico. | 3 días | T-05 | Si hay tiempo disponible: imagen válida, estado actualizado y consulta de solo lectura probados. |
| **T-10** | Ajustar interfaz responsiva, probar el flujo y preparar la entrega. | 7 días | T-04, T-07, T-08 | Búsqueda y cotización utilizables en móvil y escritorio; criterios P1 verificados, defectos resueltos y demo lista. |

---

## 11. Cronograma de Seis Semanas

### 11.1. Calendario de Trabajo

| Semana | Actividades Principales | Hito / Entregable |
| :---: | :--- | :--- |
| **Semana 1** | Probar la API; cerrar requisitos y modelo de datos; elaborar wireframes; crear el proyecto y preparar el entorno. | **Hito 1:** Viabilidad técnica de búsqueda confirmada y base del proyecto ejecutable. |
| **Semana 2** | Implementar autenticación y gestión de clientes y vehículos. | **Hito 2:** Los datos básicos se guardan y consultan correctamente. |
| **Semana 3** | Desarrollar órdenes y cotizaciones manuales con líneas de piezas y mano de obra. | **Hito 3:** El cálculo de cotización funciona sin depender de la API. |
| **Semana 4** | Implementar el servicio de búsqueda, normalización de resultados y selección de ofertas. | **Hito 4:** Una oferta puede agregarse a una cotización guardada. |
| **Semana 5** | Integrar la búsqueda con la interfaz; ajustar diseño responsivo; añadir evidencia y seguimiento solo si el flujo P1 está estable. | **Hito 5:** Flujo principal completo y complementos desarrollados si el tiempo lo permite. |
| **Semana 6** | Pruebas de aceptación, seguridad y errores; solución de defectos; preparación de documentación y demostración. | **Hito 6:** Versión estable demostrable y criterios P1 verificados. |

### 11.2. Control Semanal
- **Inicio de semana:** Selección de tareas alcanzables y verificación de bloqueos/dependencias.
- **Fin de semana:** Demostración breve del incremento obtenido y actualización del tablero.
- **Desviaciones:** Si un hito se retrasa más de dos días laborales, se descartan o aplazan componentes P2 para salvaguardar la entrega.
- **Buenas prácticas:** Validar la API desde la primera semana y no postergar pruebas de cálculo para la fase final.

---

## 12. Arquitectura, Tecnologías y Patrones de Diseño

### 12.1. Arquitectura Propuesta
Se propone una **arquitectura monolítica modular bajo el patrón Modelo-Vista-Controlador (MVC)** sobre Laravel. Esta arquitectura simplifica el despliegue, disminuye costos de infraestructura y centraliza autenticación, lógica de cotización y acceso a datos en un solo código base sin la complejidad innecesaria de microservicios.

```
┌────────────────────────────────────────────────────────┐
│                   SEIBI Web (Blade)                    │
│             Tailwind CSS / Interfaz Móvil              │
└───────────────────────────▲────────────────────────────┘
                            │ HTTP
┌───────────────────────────▼────────────────────────────┐
│                    Laravel Backend                     │
│  ┌───────────────────────┐   ┌───────────────────────┐ │
│  │ Controladores & Rutas │   │ Modelos de Negocio    │ │
│  └───────────┬───────────┘   └───────────┬───────────┘ │
│              │                           │             │
│  ┌───────────▼───────────┐               │             │
│  │   PartSearchService   │               │             │
│  └───────────┬───────────┘               │             │
└──────────────┼───────────────────────────┼─────────────┘
               │ HTTP                      │ Eloquent ORM
       ┌───────▼───────┐           ┌───────▼───────┐
       │ API Comercial │           │  Base Datos   │
       │  (Agregador)  │           │     MySQL     │
       └───────────────┘           └───────────────┘
```

### 12.2. Tecnologías

| Componente | Tecnología Propuesta | Justificación |
| :--- | :--- | :--- |
| **Aplicación y Backend** | **Laravel (PHP)** | Gestiona rutas, validación, sesiones, reglas de negocio, almacenamiento de archivos y llamadas HTTP seguras desde el servidor. |
| **Interfaz Web** | **Blade + Tailwind CSS** *(Alpine.js opcional)* | Facilita componentes responsivos y modernos sin la sobrecarga de un framework SPA separado. |
| **Base de Datos** | **MySQL** | Motor relacional robusto para vincular clientes, vehículos, órdenes, líneas de cotización y piezas seleccionadas. |
| **Integración Comercial** | **Cliente HTTP Laravel + `PartSearchService`** | Centraliza la consulta externa, aislando credenciales en el servidor y transformando datos uniformemente. |
| **Almacenamiento de Archivos** | **Laravel Storage** | Gestión segura de evidencias fotográficas con validación de tipo MIME y tamaño de imagen. |
| **Control de Versiones** | **Git / GitHub** | Control de cambios, versionado y respaldo del desarrollo por fases. |

### 12.3. Patrones de Diseño
- **Modelo-Vista-Controlador (MVC):** Desacoplamiento claro entre la capa de presentación (Blade), lógica y control (Controllers) y persistencia (Eloquent Models).
- **Service Layer & Adapter (`PartSearchService`):** Clase de servicio dedicada a la comunicación con la API agregadora que transforma el payload externo al formato unificado de SEIBI, permitiendo cambiar de proveedor sin afectar la lógica de cotizaciones.

---

## 13. Wireframes de las Pantallas Principales

> [!TIP]
> **Prototipo Interactivo y Wireframes en Figma:**  
> Puedes consultar el diseño interactivo, los flujos y la distribución visual de las pantallas directamente en Figma:  
> 🔗 **[Abrir Proyecto de Wireframes en Figma](https://www.figma.com/design/PnxTdqqoSwtksCPH4iU0ay/Sin-t%C3%ADtulo?node-id=20-422&t=oQTyS8JAg6EfOdSp-1)**

---

### 13.1. Acceso y Panel Principal
- **Login administrativo:** Formulario simple y directo para validar credenciales del personal.
- **Dashboard del taller:** Tarjetas de acceso rápido apilables verticalmente en dispositivos móviles:
  - *Nuevo Cliente / Vehículo*
  - *Nueva Cotización*
  - *Órdenes Activas y Recientes*

### 13.2. Registro de Vehículo y Buscador de Autopartes
- **Ficha del vehículo:** Selector de cliente + campos: Marca, Modelo, Año, Motorización y Notas.
- **Buscador integrado:**
  - Barra de búsqueda de refacciones que hereda automáticamente los datos del vehículo seleccionado.
  - Cuícula de resultados: Título, imagen, tienda, precio y botón `[Agregar a Cotización]`.
  - Etiqueta de advertencia sobre confirmación técnica requerida por el mecánico.

### 13.3. Editor de Cotización y Consulta del Cliente
- **Editor administrativo:**
  - Tabla dinámica de conceptos: Refacciones añadidas (con enlace comercial y precio de referencia) y conceptos de Mano de Obra.
  - Campos de cantidad, precio unitario, subtotal y total calculado al vuelo.
  - Selector de estado de servicio y área para adjuntar imagen diagnóstica.
- **Vista pública del cliente:**
  - Enlace seguro sin permisos de edición.
  - Visualización del desglose de piezas, costo de mano de obra, notas del taller y barra de progreso del estado del vehículo.

---

## 14. Definición e Inventario de Contenido

### 14.1. Inventario de Contenido

| Elemento | Contenido Previsto | Origen / Consideración |
| :--- | :--- | :--- |
| **Nombre e Identidad** | Marca de trabajo: **SEIBI**; textos breves de navegación y títulos del sistema. | Nombre interno sujeto a evolución; no se usarán marcas de terceros como identidad del taller. |
| **Datos de Clientes** | Nombre, teléfono y correo estrictamente necesarios para el contacto y seguimiento. | Capturados exclusivamente por personal autorizado del taller. |
| **Datos del Vehículo** | Marca, modelo, año, motorización, placas y notas de historial de servicio. | Capturados en recepción; indispensables para afinar la búsqueda de refacciones. |
| **Resultados Comerciales** | Título de la pieza, comercio, precio, moneda, enlace directo e imagen (si existe). | Datos provistos por la API externa; respetando atribuciones, caché y límites del proveedor. |
| **Notas de Cotización** | Descripción del servicio, observaciones diagnósticas y aclaraciones de garantía. | Redactadas por el personal con lenguaje claro y comprensible para el cliente final. |
| **Estados de Servicio** | *Recepción*, *Diagnóstico*, *Esperando refacción*, *En reparación*, *Listo para entrega*. | Catálogo interno estándar y uniforme tanto en vista administrativa como pública. |
| **Evidencia Fotográfica** | Imágenes JPG o PNG de la pieza dañada o la zona de trabajo. | Fotografías tomadas por el taller; prohibido el uso de imágenes protegidas de terceros. |
| **Mensajes del Sistema** | Notificaciones de validación, errores de conexión con la API, confirmaciones de guardado. | Mensajes concisos, directos y accionables con orientación de cómo proseguir. |
| **Datos de Prueba** | Semillas de clientes, autos y cotizaciones ficticias (Seeders / Factories). | Identificados claramente como registros de testing para evitar confusiones. |

### 14.2. Criterios de Comunicación
- **Etiquetas claras y accionables:** Usar nombres directos en botones como *“Buscar refacción”*, *“Agregar a cotización”*, *“Guardar presupuesto”* y *“Actualizar estado”*.
- **Claridad monetaria:** Indicar la divisa explícitamente (ej. MXN) y evitar sumar monedas distintas sin conversión.
- **Alternativa permanente:** Si una búsqueda no arroja resultados o la API no responde, garantizar siempre la captura manual accesible.
- **Responsabilidad sobre compatibilidad:** Informar en la interfaz que las ofertas comerciales son de referencia y que la compatibilidad debe ser validada por el mecánico.
- **Desglose transparente:** Separar visiblemente costos de refacciones, mano de obra e importe total para máxima comprensión del cliente.

---

<a id="rubrica-2"></a>
# Rúbrica 2

---

## 15. Control de Versiones y Plataforma de Alojamiento

### 15.1. Sistema de Control de Versiones: Git
Se utilizará **Git** como sistema de control de versiones para registrar y administrar los cambios realizados durante el desarrollo de SEIBI. Esta herramienta permitirá:
- **Historial y trazabilidad:** Mantener un registro cronológico y detallado de todas las modificaciones.
- **Puntos de restauración:** Recuperar versiones anteriores y seguras ante posibles regresiones o fallos.
- **Desarrollo aislado:** Trabajar en ramas independientes para construir nuevas funcionalidades sin afectar directamente la versión principal y estable del sistema.

Su implementación facilitará el seguimiento de los cambios en los módulos de gestión vehicular, generación de cotizaciones y búsqueda multifuente de autopartes. Asimismo, permitirá identificar las modificaciones realizadas en cada etapa del desarrollo y mantener una estructura organizada del código fuente y los archivos de documentación.

### 15.2. Plataforma de Alojamiento: GitHub
Se utilizará **GitHub** como plataforma para alojar el repositorio remoto de SEIBI, el cual será público desde el inicio del desarrollo. Esta decisión permitirá centralizar el código fuente, la documentación técnica, los diagramas y los archivos de configuración en un mismo espacio, facilitando su consulta, seguimiento y mantenimiento.

La combinación de Git y GitHub permitirá implementar un flujo de trabajo basado en ramas, commits descriptivos y solicitudes de integración (*pull requests*) cuando se requiera revisar cambios antes de incorporarlos a la rama principal. Debido a que el desarrollo estará a cargo de una sola persona, se utilizará un flujo de trabajo simplificado que mantenga la trazabilidad de las modificaciones sin introducir procesos innecesarios.

> [!CAUTION]
> **Seguridad en Repositorio Público:** Al mantener el repositorio público, se establecerán medidas estrictas para evitar la exposición de información sensible. Los archivos de configuración locales, las contraseñas, las claves de API y los datos reales de clientes **no se incorporarán al repositorio**. Para ello, se utilizará un archivo `.gitignore` y se mantendrán las credenciales fuera del código fuente mediante variables de entorno.

En conjunto, Git y GitHub proporcionarán un mecanismo de control, organización y respaldo del historial del proyecto, permitiendo gestionar los cambios de manera ordenada y conservar una referencia centralizada de la evolución de SEIBI.

---

## 16. Flujo de Trabajo con GitHub Flow

SEIBI utilizará **GitHub Flow** como metodología de trabajo para administrar los cambios del código fuente y la documentación. Este flujo se adapta al desarrollo individual del proyecto, ya que permite trabajar sobre funcionalidades específicas mediante ramas temporales y mantener la rama principal en un estado estable.

### 16.1. Rama Principal (`main`)
La rama `main` será la rama principal del repositorio y contendrá la versión integrada y funcional del sistema. Los cambios se incorporarán después de revisar las modificaciones y comprobar que no introduzcan errores conocidos.

### 16.2. Nomenclatura de Ramas
Las ramas temporales utilizarán nombres en minúsculas, sin espacios ni acentos, acompañados de un prefijo que identifique el propósito del cambio:

| Prefijo | Propósito | Ejemplo |
| :--- | :--- | :--- |
| `feature/` | Desarrollo de funcionalidades nuevas | `feature/buscador-autopartes` |
| `fix/` | Corrección de errores | `fix/calculo-cotizacion` |
| `docs/` | Modificaciones de documentación | `docs/arquitectura-seibi` |
| `refactor/` | Reorganización del código sin modificar su comportamiento esperado | `refactor/servicio-busqueda` |
| `test/` | Incorporación o modificación de pruebas | `test/cotizaciones` |

Cada rama se creará a partir de la versión actualizada de `main` y estará enfocada en un cambio concreto. Una vez integrada, se eliminará si ya no es necesaria.

### 16.3. Convención de Commits
Los commits utilizarán mensajes descriptivos que permitan identificar el propósito de cada modificación. Se adoptará una convención basada en **Conventional Commits**, utilizando tipos como `feat`, `fix`, `docs`, `refactor` y `test`:

```text
<tipo>: <descripción concisa en imperativo>
```

#### Ejemplos:
- `feat: agregar buscador de autopartes`
- `fix: corregir calculo de cotizacion`
- `docs: actualizar diagrama de arquitectura`
- `refactor: separar servicio de busqueda`
- `test: agregar pruebas de cotizaciones`

> [!NOTE]
> Cada commit deberá representar un cambio identificable y atómico, evitando mensajes genéricos que dificulten la consulta del historial.

### 16.4. Gestión de Pull Requests
Los cambios desarrollados en ramas temporales se incorporarán a `main` mediante solicitudes de integración (*pull requests*). Cada solicitud incluirá:
1. Un título descriptivo.
2. Una explicación breve del cambio introducido.
3. Las comprobaciones y pruebas realizadas.

Antes de integrar una solicitud, se revisarán las diferencias del código y se ejecutarán las pruebas pertinentes según el tipo de modificación. También se comprobará que no se incorporen credenciales, información sensible ni archivos ajenos al cambio.

Dado que el desarrollo estará a cargo de una sola persona, la revisión se realizará mediante una **autoinspección rigurosa del cambio**. No se establecerá como requisito la aprobación de otro desarrollador, aunque se conservará el procedimiento de revisión previo a la integración.

### 16.5. Política de Combinación de Ramas
Se utilizará la estrategia **Squash and merge** para integrar las solicitudes de cambio, agrupando los commits de cada rama en un único commit dentro de `main`. Esto permitirá mantener un historial principal más compacto y facilitar la identificación de las funcionalidades incorporadas.

La rama principal deberá mantenerse siempre estable y no se integrarán cambios con errores conocidos pendientes de resolver. Después de una integración satisfactoria, la rama temporal podrá eliminarse.

### 16.6. Protección y Mantenimiento del Repositorio
Se procurará configurar `main` para que los cambios se incorporen mediante *pull requests* en lugar de realizar modificaciones directas sobre la rama principal. Las reglas se ajustarán a las necesidades del desarrollo individual para evitar requisitos que dependan de la aprobación de otros colaboradores.

Como el repositorio será público, no se almacenarán contraseñas, claves de API, archivos `.env` ni información real de clientes. Estas medidas se complementarán con el archivo `.gitignore` y la gestión de credenciales mediante variables de entorno.

Con este flujo de trabajo, SEIBI mantendrá un historial trazable, una organización consistente de las modificaciones y un procedimiento de integración que permita desarrollar nuevas funcionalidades sin comprometer innecesariamente la estabilidad del sistema.

---

## 17. Configuración y Parámetros del Entorno de Versiones

Para mantener un entorno de desarrollo organizado y seguro, SEIBI utilizará una configuración de Git y GitHub que permita identificar los cambios realizados, controlar el acceso al repositorio y evitar la exposición de información sensible. Las configuraciones se adaptarán al desarrollo individual del sistema y al uso de un repositorio público desde el inicio.

### 17.1. Parámetros Iniciales de Git
Se configurarán los parámetros globales de Git para establecer la identidad del autor de los commits y utilizar `main` como nombre predeterminado de la rama inicial en los nuevos repositorios:

| Parámetro | Descripción | Comando de Configuración |
| :--- | :--- | :--- |
| `user.name` | Nombre que identificará al autor de los commits. | `git config --global user.name "Tu Nombre"` |
| `user.email` | Dirección de correo asociada a la actividad del desarrollador (preferentemente la dirección privada de GitHub). | `git config --global user.email "usuario@users.noreply.github.com"` |
| `init.defaultBranch` | Establece `main` como nombre predeterminado de la rama inicial. | `git config --global init.defaultBranch main` |

Esta configuración permitirá mantener una identificación consistente de los cambios y utilizar la misma nomenclatura de ramas en los repositorios nuevos.

### 17.2. Control de Accesos y Protección de Ramas
El repositorio de SEIBI se mantendrá público para permitir la consulta del código fuente y la documentación. Sin embargo, los permisos para modificar el proyecto estarán restringidos a la cuenta propietaria y a los colaboradores que sean autorizados expresamente.

- Se establecerá `main` como rama principal y se procurará configurar su protección para impedir eliminaciones accidentales y actualizaciones destructivas mediante *force push* (`git push --force`).
- Los cambios se integrarán mediante *pull requests*, siguiendo el flujo de trabajo GitHub Flow definido para el proyecto.
- Debido a que el desarrollo estará a cargo de una sola persona, no se exigirá la aprobación obligatoria de terceros. Antes de integrar una modificación, el desarrollador revisará las diferencias y realizará las pruebas pertinentes para comprobar que el cambio no introduzca errores conocidos.

### 17.3. Configuración del Archivo `.gitignore`
Se incorporará un archivo `.gitignore` en la raíz del repositorio para excluir archivos locales, temporales y de configuración privada que no deban formar parte del control de versiones.

Entre las exclusiones iniciales se considerarán:
- **Variables de entorno y secretos:** Archivos como `.env` y configuraciones que contengan credenciales o llaves privadas.
- **Registros y archivos temporales:** Logs de ejecución (`*.log`), carpetas de almacenamiento en caché y temporales de depuración.
- **Pruebas y métricas:** Reportes y archivos de cobertura de pruebas.
- **Archivos del sistema operativo:** `.DS_Store`, `Thumbs.db`, archivos locales de editores (`.vscode/`, `.idea/`).
- **Respaldos locales:** Copias de seguridad auxiliares y volcados de datos locales.

> [!TIP]
> Se permitirá la inclusión de un archivo `.env.example` que contenga únicamente nombres de variables y valores de ejemplo sin credenciales funcionales. Las reglas específicas para dependencias (`/vendor`, `/node_modules`) y archivos generados se incorporarán una vez confirmadas las tecnologías definitivas del sistema.
>
> *Nota importante:* El archivo `.gitignore` se revisará durante la configuración del repositorio, teniendo en cuenta que sus reglas no excluyen automáticamente archivos que ya hayan sido versionados previamente en el historial de Git.

### 17.4. Gestión de Credenciales y Autenticación
- **Conexión segura:** La conexión entre el entorno local y GitHub se realizará mediante HTTPS con **Git Credential Manager**, permitiendo gestionar la autenticación sin almacenar manualmente tokens o contraseñas en texto plano dentro del código fuente.
- **Seguridad de la cuenta:** Se habilitará la autenticación de dos factores (2FA) en la cuenta de GitHub y se conservarán los códigos de recuperación en un lugar seguro.
- **Aislamiento de API Keys:** Las credenciales de servicios externos, incluidas las posibles claves de la API comercial utilizada por el buscador multifuente de autopartes, se mantendrán en variables de entorno privadas y no se incorporarán al repositorio público. Las claves que necesite el buscador se gestionarán exclusivamente desde el backend, evitando exponerlas en el código enviado al navegador.

> [!CAUTION]
> En caso de que una credencial se publique accidentalmente, se deberá revocar o reemplazar inmediatamente y revisar la exposición para determinar si es necesario realizar acciones adicionales de purga sobre el historial del repositorio.

### 17.5. Verificación y Mantenimiento de la Configuración
La configuración se comprobará al preparar el repositorio y se revisará periódicamente durante el desarrollo:
1. **Identidad:** Verificar que los commits reflejen el autor y correo correctos.
2. **Autenticación:** Comprobar la conexión cifrada y autenticada con GitHub.
3. **Exclusiones:** Validar que `.gitignore` esté ignorando debidamente archivos no deseados y secretos.
4. **Protección:** Asegurar la integridad y restricciones configuradas sobre la rama `main`.

Estas medidas permitirán mantener un historial de cambios organizado, reducir el riesgo de publicar información sensible y proteger la integridad del código fuente sin incorporar procesos de administración innecesarios para un proyecto desarrollado individualmente.

---

## 18. Diagramas del Sistema

Este apartado documenta la arquitectura de software, los casos de uso principales y el diagrama entidad-relación (DER) de SEIBI mediante diagramas visuales en Mermaid.

### 18.1. Decisiones de Diseño Aplicadas
1. **Una orden por visita:** Cada entrada del automóvil al taller se registra mediante una orden de servicio única.
2. **Varias cotizaciones por orden:** Cada cotización representa un trabajo o grupo de conceptos que puede aprobarse o rechazarse independientemente (por ejemplo, una afinación mayor puede ser una cotización y un cambio de balatas otra).
3. **Gestión de garantías vinculadas:** Una nueva atención por garantía genera una orden adicional relacionada mediante `id_orden_origen` con la orden original, manteniéndose la orden inicial debidamente cerrada.
4. **Enlace individual por orden:** Cada orden cuenta con un enlace web privado con token revocable y fecha de expiración opcional, permitiendo al cliente consultar la información diagnóstica y responder a cada cotización de forma segura.
5. **Plantillas editables:** Las plantillas de diagnóstico, mantenimiento y reparación ofrecen conceptos sugeridos. El mecánico los revisa y ajusta antes de enviar la cotización; dichos conceptos se copian de manera estática a la cotización para evitar que futuras ediciones de la plantilla alteren presupuestos históricos.
6. **Validación técnica de autopartes:** El buscador comercial permite localizar ofertas en tiendas en línea; la compatibilidad final debe ser comprobada y autorizada por el mecánico.

---

### 18.2. Arquitectura del Sistema
La interfaz web separa el panel de control del mecánico del portal público del cliente. El backend en Laravel controla la autenticación, ejecuta la lógica de órdenes y cotizaciones, gestiona la persistencia en base de datos, almacena evidencias fotográficas y centraliza las consultas a la API externa de autopartes protegiendo las credenciales en el servidor.

```mermaid
flowchart TB
    MEC["Mecánico<br/>Panel administrativo"]
    CLI["Cliente<br/>Enlace individual por orden"]

    subgraph WEB["Aplicación web responsiva SEIBI"]
        ADMIN["Interfaz administrativa"]
        PORTAL["Vista del cliente"]
    end

    subgraph BACK["Backend / API de SEIBI"]
        AUTH["Autenticación y autorización<br/>Sesión del mecánico y validación del enlace"]
        OPS["Gestión operativa<br/>Clientes · Vehículos · Órdenes · Diagnósticos"]
        QUOTES["Cotizaciones independientes<br/>Conceptos · Aprobación/rechazo · Fecha de respuesta"]
        TEMPLATES["Plantillas de servicio<br/>Diagnóstico · Mantenimiento · Reparación"]
        TRACK["Seguimiento e historial de estados<br/>Cierre de orden y órdenes de garantía relacionadas"]
        SEARCH["Conector de búsqueda de autopartes"]
        EVID["Gestión de evidencias"]
    end

    DB[("Base de datos relacional<br/>MySQL")]
    FILES[("Almacenamiento de imágenes")]
    API["API agregadora de ofertas<br/>Google Shopping / SerpApi"]

    MEC --> ADMIN
    CLI --> PORTAL
    ADMIN <-->|Solicitudes y respuestas| AUTH
    PORTAL <-->|Enlace seguro de una orden| AUTH
    AUTH --> OPS
    OPS <--> DB
    QUOTES <--> DB
    TEMPLATES <--> DB
    TRACK <--> DB
    OPS --> QUOTES
    OPS --> TEMPLATES
    OPS --> TRACK
    QUOTES --> |"Registrar decisión y fecha"| DB
    SEARCH <--> API
    QUOTES --> SEARCH
    EVID <--> FILES
    EVID <--> DB
    OPS --> EVID
    AUTH -->|Autoriza solo datos de la orden vinculada| PORTAL
```

---

### 18.3. Diagrama de Casos de Uso
El mecánico administra los registros y procesos internos de servicio, mientras que el cliente interactúa de forma restringida mediante el enlace de su orden para consultar avances y tomar decisiones sobre sus cotizaciones.

```mermaid
flowchart LR
    MEC["ACTOR<br/>Mecánico"]
    CLI["ACTOR<br/>Cliente"]
    EXT["SISTEMA EXTERNO<br/>API agregadora"]

    subgraph SEIBI["SEIBI — Sistema de gestión del taller"]
        UC1([Iniciar sesión])
        UC2([Gestionar clientes y vehículos])
        UC3([Registrar recepción y orden de servicio])
        UC4([Registrar diagnóstico y evidencias])
        UC5([Crear cotización para un trabajo])
        UC6([Crear cotización desde plantilla])
        UC7([Administrar plantillas de servicio])
        UC8([Buscar autopartes])
        UC9([Agregar oferta a cotización])
        UC10([Agregar concepto manualmente])
        UC11([Enviar enlace de la orden al cliente])
        UC12([Actualizar estado de reparación])
        UC13([Cerrar orden de servicio])
        UC14([Crear orden de garantía vinculada])
        UC15([Acceder mediante enlace individual])
        UC16([Consultar diagnóstico y evidencias])
        UC17([Consultar cotizaciones de la orden])
        UC18([Aprobar o rechazar una cotización])
        UC19([Guardar decisión y fecha de respuesta])
        UC20([Consultar avance del vehículo])
    end

    MEC --> UC1
    MEC --> UC2
    MEC --> UC3
    MEC --> UC4
    MEC --> UC5
    MEC --> UC6
    MEC --> UC7
    MEC --> UC8
    MEC --> UC9
    MEC --> UC10
    MEC --> UC11
    MEC --> UC12
    MEC --> UC13
    MEC --> UC14

    EXT -->|Devuelve ofertas| UC8
    UC8 --> UC9
    UC6 --> UC5

    CLI --> UC15
    CLI --> UC16
    CLI --> UC17
    CLI --> UC18
    CLI --> UC20
    UC15 --> UC16
    UC15 --> UC17
    UC15 --> UC20
    UC18 --> UC19
```

---

### 18.4. Diagrama Entidad-Relación (DER)
El modelo relacional soporta el ciclo de vida completo del servicio: múltiples órdenes por vehículo, cotizaciones independientes por orden, plantillas reutilizables, historial de estados, accesos tokenizados y órdenes de garantía vinculadas.

```mermaid
erDiagram
    USUARIOS ||--o{ ORDENES_SERVICIO : atiende
    CLIENTES ||--o{ VEHICULOS : posee
    VEHICULOS ||--o{ ORDENES_SERVICIO : ingresa_en
    ORDENES_SERVICIO o|--o{ ORDENES_SERVICIO : es_origen_de_garantia
    ORDENES_SERVICIO ||--o{ DIAGNOSTICOS : contiene
    USUARIOS ||--o{ DIAGNOSTICOS : registra
    ORDENES_SERVICIO ||--o{ EVIDENCIAS : conserva
    DIAGNOSTICOS o|--o{ EVIDENCIAS : puede_documentar
    ORDENES_SERVICIO ||--o{ COTIZACIONES : contiene
    PLANTILLAS_SERVICIO o|--o{ COTIZACIONES : sirve_como_base
    COTIZACIONES ||--o{ DETALLES_COTIZACION : incluye
    PLANTILLAS_SERVICIO ||--o{ DETALLES_PLANTILLA : contiene
    ORDENES_SERVICIO ||--o{ HISTORIAL_ESTADOS : registra
    USUARIOS ||--o{ HISTORIAL_ESTADOS : actualiza
    ORDENES_SERVICIO ||--o{ ACCESOS_CLIENTE : habilita

    USUARIOS {
        int id_usuario PK
        string nombre
        string correo UK
        string password_hash
        boolean activo
    }

    CLIENTES {
        int id_cliente PK
        string nombre
        string telefono
        string correo
    }

    VEHICULOS {
        int id_vehiculo PK
        int id_cliente FK
        string marca
        string modelo
        int anio
        string motor_version
        string placas
        string vin
        int kilometraje_actual
    }

    ORDENES_SERVICIO {
        int id_orden PK
        int id_vehiculo FK
        int id_usuario_responsable FK
        int id_orden_origen FK
        string folio UK
        string tipo_orden
        string sintoma_reportado
        string estado_actual
        datetime fecha_recepcion
        datetime fecha_cierre
    }

    DIAGNOSTICOS {
        int id_diagnostico PK
        int id_orden FK
        int id_usuario FK
        string tipo_diagnostico
        string descripcion
        datetime fecha_registro
    }

    EVIDENCIAS {
        int id_evidencia PK
        int id_orden FK
        int id_diagnostico FK
        string ruta_archivo
        string tipo_mime
        string descripcion
        datetime fecha_registro
    }

    PLANTILLAS_SERVICIO {
        int id_plantilla PK
        string nombre
        string categoria
        string descripcion
        boolean activa
        datetime fecha_actualizacion
    }

    DETALLES_PLANTILLA {
        int id_detalle_plantilla PK
        int id_plantilla FK
        string tipo_concepto
        string descripcion
        decimal cantidad_sugerida
        decimal precio_sugerido
    }

    COTIZACIONES {
        int id_cotizacion PK
        int id_orden FK
        int id_plantilla FK
        string nombre_trabajo
        string tipo_trabajo
        string estado
        decimal subtotal
        decimal total
        datetime fecha_creacion
        datetime fecha_envio
        datetime fecha_respuesta
    }

    DETALLES_COTIZACION {
        int id_detalle PK
        int id_cotizacion FK
        string tipo_concepto
        string descripcion
        decimal cantidad
        decimal precio_unitario
        decimal importe
        string moneda
        string tienda_origen
        string marca
        string numero_parte
        string url_origen
    }

    HISTORIAL_ESTADOS {
        int id_historial PK
        int id_orden FK
        int id_usuario FK
        string estado
        string observacion
        datetime fecha_cambio
    }

    ACCESOS_CLIENTE {
        int id_acceso PK
        int id_orden FK
        string token_hash UK
        datetime creado_en
        datetime expira_en
        datetime revocado_en
        datetime ultimo_acceso
    }
```

---

### 18.5. Reglas de Negocio del Modelo de Datos
- **Entidad Orden:** Una orden representa una visita del vehículo al taller; una misma orden puede contener múltiples cotizaciones independientes.
- **Cotizaciones modulares:** Cada cotización agrupa un trabajo o conjunto de conceptos autorizables como unidad (mano de obra, diagnóstico y refacciones).
- **Decisión del cliente:** La respuesta del cliente se almacena a nivel cotización mediante su estado (`aprobada`/`rechazada`) y `fecha_respuesta`, permitiendo aprobación granular.
- **Garantías vinculadas:** Una atención por garantía se registra como una nueva orden con `tipo_orden = 'garantia'` y `id_orden_origen` apuntando a la orden de servicio previa (la cual permanece cerrada).
- **Inmutabilidad de plantillas:** Los conceptos de una plantilla se copian como nuevos registros en `detalles_cotizacion`. Cualquier modificación posterior en la plantilla no alterará las cotizaciones creadas previamente.
- **Seguridad en enlaces públicos:** Cada enlace individual está vinculado a una sola orden. El backend valida el token hash, su vigencia y si no ha sido revocado antes de mostrar la información.
- **Precios históricos:** Los precios de refacciones externas se copian de forma estática al momento de su selección para evitar descuadres si la oferta comercial cambia en internet.
- **Validación técnica obligatoria:** La correspondencia de una pieza localizada en el buscador es referencial y debe ser validada por el mecánico antes de autorizar el presupuesto.

### 18.6. Consideraciones Técnicas
> [!NOTE]
> La arquitectura implementada se basa en **Laravel (PHP)** con **MySQL** y el uso de la API agregadora **Google Shopping (SerpApi)**, alineada con las decisiones documentadas en la Sección 12.

---

## 19. Diccionario de Datos

### 19.1. Descripción General y Convenciones
El diccionario de datos define la estructura relacional de la base de datos de SEIBI en **MySQL**, integrada por 12 tablas principales para la gestión de usuarios, clientes, vehículos, órdenes, diagnósticos, evidencias, cotizaciones y enlaces de seguimiento.

#### Convenciones de Restricciones y Atributos:
| Sigla | Significado | Descripción |
| :---: | :--- | :--- |
| **PK** | *Primary Key* | Llave primaria que identifica de forma única cada registro. |
| **FK** | *Foreign Key* | Llave foránea que establece una relación referencial con otra tabla. |
| **NN** | *Not Null* | Campo obligatorio; no permite valores nulos. |
| **UQ** | *Unique* | Restricción de unicidad; no permite valores duplicados. |
| **AI** | *Auto Increment* | Incremento numérico automático administrado por el motor de base de datos. |
| **NULL** | *Permite Null* | Campo opcional que admite valores nulos. |
| **DEFAULT** | *Valor por Defecto* | Valor asignado automáticamente al omitir el atributo en la inserción. |
| **ENUM** | *Enumeración* | Conjunto limitado y predefinido de valores textuales permitidos. |

---

### 19.2. Estructura de Tablas de la Base de Datos

#### 19.2.1. Tabla `usuarios`
Almacena las cuentas del personal autorizado para acceder al sistema.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_usuario` | INT | PK, NN, AI | Identificador único del usuario. |
| `nombre` | VARCHAR(100) | NN | Nombre completo del usuario. |
| `correo` | VARCHAR(150) | NN, UQ | Correo electrónico utilizado para identificar la cuenta. |
| `password_hash` | VARCHAR(255) | NN | Contraseña cifrada con algoritmo de hash seguro. |
| `rol` | ENUM | NN | Rol asignado: `administrador`, `mecanico` o `recepcionista`. |
| `activo` | TINYINT(1) | NN, DEFAULT 1 | Indica si la cuenta está habilitada en el sistema. |
| `fecha_creacion` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha y hora de creación de la cuenta. |
| `fecha_actualizacion` | DATETIME | NULL | Fecha y hora de la última modificación. |

#### 19.2.2. Tabla `clientes`
Almacena los datos de los clientes propietarios de los vehículos atendidos en el taller.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_cliente` | INT | PK, NN, AI | Identificador único del cliente. |
| `nombre` | VARCHAR(100) | NN | Nombre del cliente. |
| `apellido` | VARCHAR(100) | NN | Apellido del cliente. |
| `telefono` | VARCHAR(20) | NN | Número telefónico principal de contacto. |
| `correo` | VARCHAR(150) | NULL | Correo electrónico para notificaciones. |
| `direccion` | VARCHAR(255) | NULL | Domicilio del cliente. |
| `fecha_registro` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha de alta en el sistema. |
| `fecha_actualizacion` | DATETIME | NULL | Fecha de la última modificación de los datos. |

#### 19.2.3. Tabla `vehiculos`
Registra los vehículos asociados a cada cliente. Un cliente puede tener múltiples automóviles registrados.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_vehiculo` | INT | PK, NN, AI | Identificador único del vehículo. |
| `id_cliente` | INT | FK, NN | Propietario del vehículo. Referencia a `clientes.id_cliente`. |
| `marca` | VARCHAR(60) | NN | Marca del automóvil (ej. Toyota, Nissan). |
| `modelo` | VARCHAR(80) | NN | Modelo específico (ej. Corolla, Sentra). |
| `anio` | YEAR | NN | Año de fabricación del modelo. |
| `version` | VARCHAR(100) | NULL | Motorización o versión técnica (ej. 2.0L 4 Cilindros). |
| `placas` | VARCHAR(15) | NULL | Matrícula de circulación del vehículo. |
| `numero_serie` | VARCHAR(50) | NULL | Número de identificación vehicular (VIN), si está disponible. |
| `fecha_registro` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha de registro del automóvil. |
| `fecha_actualizacion` | DATETIME | NULL | Fecha de la última modificación de los datos. |

#### 19.2.4. Tabla `ordenes_servicio`
Registra las órdenes de trabajo generadas por cada visita del vehículo al taller mecánico.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_orden` | INT | PK, NN, AI | Identificador único de la orden. |
| `id_vehiculo` | INT | FK, NN | Vehículo ingresado. Referencia a `vehiculos.id_vehiculo`. |
| `id_usuario` | INT | FK, NN | Personal responsable de recepción. Referencia a `usuarios.id_usuario`. |
| `folio` | VARCHAR(30) | NN, UQ | Código único visible de la orden (ej. `ORD-2026-001`). |
| `fecha_ingreso` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha y hora de recepción del automóvil. |
| `kilometraje_ingreso` | INT | NULL | Odómetro registrado al momento del ingreso. |
| `descripcion_problema` | TEXT | NN | Falla o servicio solicitado por el cliente. |
| `observaciones` | TEXT | NULL | Notas visuales o inventario de recepción. |
| `estado` | ENUM | NN | Estado: `recibida`, `en_diagnostico`, `esperando_aprobacion`, `en_reparacion`, `lista_entrega`, `cerrada` o `cancelada`. |
| `fecha_cierre` | DATETIME | NULL | Fecha y hora de entrega y liquidación de la orden. |
| `fecha_actualizacion` | DATETIME | NULL | Fecha de la última actualización del registro. |

#### 19.2.5. Tabla `diagnosticos`
Contiene los hallazgos y fallas identificadas durante la inspección técnica del vehículo.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_diagnostico` | INT | PK, NN, AI | Identificador único del diagnóstico. |
| `id_orden` | INT | FK, NN | Orden asociada. Referencia a `ordenes_servicio.id_orden`. |
| `id_usuario` | INT | FK, NN | Mecánico que realiza el diagnóstico. Referencia a `usuarios.id_usuario`. |
| `titulo` | VARCHAR(150) | NN | Resumen breve de la falla detectada. |
| `descripcion` | TEXT | NN | Explicación detallada del problema mecánico o eléctrico. |
| `severidad` | ENUM | NN | Nivel de severidad: `baja`, `media`, `alta` o `critica`. |
| `recomendacion` | TEXT | NULL | Acción correctiva o preventiva recomendada. |
| `fecha_diagnostico` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha y hora en que se levantó el diagnóstico. |
| `fecha_actualizacion` | DATETIME | NULL | Fecha de la última modificación. |

#### 19.2.6. Tabla `evidencias`
Almacena referencias a fotografías y documentos que respaldan el diagnóstico o las piezas sustituidas.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_evidencia` | INT | PK, NN, AI | Identificador único de la evidencia. |
| `id_orden` | INT | FK, NN | Orden asociada. Referencia a `ordenes_servicio.id_orden`. |
| `id_diagnostico` | INT | FK, NULL | Diagnóstico específico vinculado (opcional). Referencia a `diagnosticos.id_diagnostico`. |
| `id_usuario` | INT | FK, NN | Usuario que sube el archivo. Referencia a `usuarios.id_usuario`. |
| `tipo_archivo` | ENUM | NN | Tipo de recurso: `imagen` o `documento`. |
| `nombre_archivo` | VARCHAR(255) | NN | Nombre original del archivo en el sistema. |
| `ruta_archivo` | VARCHAR(500) | NN | Ruta interna en el disco de almacenamiento de Laravel. |
| `descripcion` | VARCHAR(255) | NULL | Nota aclaratoria de la foto o evidencia. |
| `fecha_creacion` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha y hora de carga del archivo. |

#### 19.2.7. Tabla `historial_estados`
Mantiene una bitácora inmutable de todas las transiciones de estado por las que atraviesa una orden.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_historial` | INT | PK, NN, AI | Identificador único del cambio de estado. |
| `id_orden` | INT | FK, NN | Orden vinculada. Referencia a `ordenes_servicio.id_orden`. |
| `id_usuario` | INT | FK, NULL | Usuario responsable de la actualización. Referencia a `usuarios.id_usuario`. |
| `estado_anterior` | VARCHAR(40) | NULL | Estado previo de la orden. |
| `estado_nuevo` | VARCHAR(40) | NN | Nuevo estado asignado. |
| `comentario` | TEXT | NULL | Motivo o justificación del cambio de estado. |
| `fecha_cambio` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha y hora exacta de la transición. |

#### 19.2.8. Tabla `cotizaciones`
Almacena presupuestos específicos generados para una orden de servicio con aprobación individual.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_cotizacion` | INT | PK, NN, AI | Identificador único de la cotización. |
| `id_orden` | INT | FK, NN | Orden de trabajo a la que pertenece. Referencia a `ordenes_servicio.id_orden`. |
| `id_usuario` | INT | FK, NN | Personal que formula la cotización. Referencia a `usuarios.id_usuario`. |
| `folio` | VARCHAR(30) | NN, UQ | Código único de cotización (ej. `COT-2026-001`). |
| `titulo` | VARCHAR(150) | NN | Título del trabajo (ej. *Afinación Menor*, *Frenos Delanteros*). |
| `tipo` | ENUM | NN | Clasificación: `mantenimiento`, `reparacion`, `diagnostico` u `otro`. |
| `descripcion` | TEXT | NULL | Descripción detallada de los trabajos incluidos. |
| `subtotal` | DECIMAL(10,2) | NN, DEFAULT 0.00 | Suma de importes antes de impuestos. |
| `impuestos` | DECIMAL(10,2) | NN, DEFAULT 0.00 | Monto correspondiente a impuestos (IVA). |
| `total` | DECIMAL(10,2) | NN, DEFAULT 0.00 | Total neto a pagar por el cliente. |
| `estado` | ENUM | NN | Estatus: `borrador`, `enviada`, `aprobada`, `rechazada`, `cancelada` o `vencida`. |
| `decision_cliente` | ENUM | NN | Decisión del cliente: `pendiente`, `aprobada` o `rechazada`. |
| `fecha_creacion` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha de captura de la cotización. |
| `fecha_envio` | DATETIME | NULL | Fecha en que se habilitó en el enlace del cliente. |
| `fecha_decision` | DATETIME | NULL | Fecha en que el cliente aceptó o rechazó el presupuesto. |
| `observaciones` | TEXT | NULL | Condiciones de pago, garantías y notas aclaratorias. |
| `fecha_actualizacion` | DATETIME | NULL | Fecha de la última edición. |

#### 19.2.9. Tabla `detalles_cotizacion`
Detalla los conceptos de mano de obra y refacciones asociadas a una cotización específica.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_detalle` | INT | PK, NN, AI | Identificador único del renglón. |
| `id_cotizacion` | INT | FK, NN | Cotización madre. Referencia a `cotizaciones.id_cotizacion`. |
| `tipo_concepto` | ENUM | NN | Tipo: `pieza`, `servicio`, `mano_obra` u `otro`. |
| `descripcion` | VARCHAR(255) | NN | Descripción o nombre de la pieza o servicio. |
| `cantidad` | DECIMAL(10,2) | NN | Cantidad requerida. |
| `precio_unitario` | DECIMAL(10,2) | NN | Precio por unidad. |
| `importe` | DECIMAL(11,2) | Calculado | Subtotal resultante (`cantidad * precio_unitario`). |

#### 19.2.10. Tabla `plantillas_servicio`
Plantillas estandarizadas para agilizar la cotización de servicios rutinarios en el taller.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_plantilla` | INT | PK, NN, AI | Identificador único de la plantilla. |
| `nombre` | VARCHAR(150) | NN | Nombre del paquete (ej. *Cambio de Aceite Sintético*). |
| `tipo_servicio` | ENUM | NN | Tipo: `mantenimiento`, `reparacion`, `diagnostico` u `otro`. |
| `descripcion` | TEXT | NULL | Alcance de la plantilla predeterminada. |
| `activa` | TINYINT(1) | NN, DEFAULT 1 | Disponibilidad de la plantilla para nuevos presupuestos. |
| `id_usuario` | INT | FK, NN | Creador de la plantilla. Referencia a `usuarios.id_usuario`. |
| `fecha_creacion` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha de registro de la plantilla. |
| `fecha_actualizacion` | DATETIME | NULL | Fecha de la última modificación. |

#### 19.2.11. Tabla `detalles_plantilla`
Conceptos precargados y sugeridos dentro de cada plantilla de servicio.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_detalle_plantilla` | INT | PK, NN, AI | Identificador único del concepto en plantilla. |
| `id_plantilla` | INT | FK, NN | Plantilla a la que pertenece. Referencia a `plantillas_servicio.id_plantilla`. |
| `tipo_concepto` | ENUM | NN | Clasificación: `pieza`, `servicio`, `mano_obra` u `otro`. |
| `descripcion` | VARCHAR(255) | NN | Descripción del componente o actividad sugerida. |
| `cantidad` | DECIMAL(10,2) | NN, DEFAULT 1.00 | Cantidad recomendada por defecto. |
| `precio_unitario_sugerido` | DECIMAL(10,2) | NN, DEFAULT 0.00 | Precio sugerido de referencia inicial. |

#### 19.2.12. Tabla `accesos_cliente`
Gestiona los accesos web tokenizados para que los clientes consulten y respondan a su orden de servicio.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_acceso` | INT | PK, NN, AI | Identificador único del enlace de acceso. |
| `id_orden` | INT | FK, NN | Orden autorizada. Referencia a `ordenes_servicio.id_orden`. |
| `token_hash` | CHAR(64) | NN, UQ | Hash seguro (SHA-256) del token único del enlace. |
| `fecha_creacion` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha y hora en que se emitió el enlace. |
| `fecha_expiracion` | DATETIME | NULL | Límite temporal de vigencia del enlace (opcional). |
| `revocado` | TINYINT(1) | NN, DEFAULT 0 | Bandera de revocación manual de acceso. |
| `ultimo_acceso` | DATETIME | NULL | Timestamp de la última visita del cliente al enlace. |

---

### 19.3. Relaciones entre las Tablas
- **Usuarios y Órdenes:** Un usuario administrativo registra y administra múltiples órdenes de servicio, diagnósticos y cotizaciones.
- **Clientes y Vehículos:** Un cliente puede poseer varios vehículos registrados; cada vehículo pertenece a un único cliente.
- **Vehículos y Órdenes:** Un vehículo puede tener múltiples órdenes a lo largo de su historial de servicio en el taller.
- **Órdenes y Diagnósticos:** Una orden puede albergar múltiples diagnósticos técnicos documentados por el mecánico.
- **Órdenes y Evidencias:** Las evidencias fotográficas se asocian a la orden de servicio y, opcionalmente, a un diagnóstico en específico.
- **Órdenes e Historial:** Cada cambio de estado de una orden genera un registro inmutable en `historial_estados`.
- **Órdenes y Cotizaciones:** Una orden de servicio puede contener múltiples cotizaciones independientes con aprobación separada por el cliente.
- **Cotizaciones y Detalles:** Cada cotización se desglosa en múltiples conceptos de piezas y mano de obra.
- **Plantillas y Detalles:** Las plantillas reutilizables agrupan conceptos sugeridos que se copian de forma estática a las cotizaciones.
- **Órdenes y Accesos de Cliente:** Cada orden puede contar con uno o más enlaces tokenizados para consulta de solo lectura y aprobación por parte del cliente.

---

### 19.4. Reglas de Integridad y Validación
1. **Identidad única:** Toda tabla cuenta con una llave primaria `INT AUTO_INCREMENT` que garantiza la unicidad de sus registros.
2. **Integridad referencial:** Las relaciones entre tablas están respaldadas por llaves foráneas (`FOREIGN KEY`) con restricciones de integridad para evitar registros huérfanos.
3. **Obligatoriedad de datos:** Los atributos indispensables están configurados como `NOT NULL`.
4. **Folios de control:** Los folios de órdenes de servicio y cotizaciones cuentan con restricción de unicidad (`UNIQUE`) a nivel de base de datos.
5. **Precisión monetaria:** Todos los importes monetarios se definen con tipos `DECIMAL(10,2)` para evitar fallos de redondeo inherentes a datos de coma flotante.
6. **Consistencia en cálculos:** El importe de cada concepto se calcula mediante `cantidad * precio_unitario`.
7. **Cuadre de presupuestos:** El subtotal, los impuestos y el total deben validarse en el backend de Laravel antes de registrar o enviar una cotización.
8. **Decisiones independientes:** La aprobación o el rechazo de una cotización se gestiona de forma autónoma sin comprometer las demás cotizaciones de la misma orden.
9. **Protección de presupuestos autorizados:** Una cotización enviada o aprobada no puede sufrir modificaciones de precios o conceptos sin generar una nueva revisión o autorización por parte del cliente.
10. **Preservación histórica:** No se permite la eliminación directa de clientes o vehículos que cuenten con órdenes de servicio activas o históricas vinculadas.

---

<a id="rubrica-3"></a>
# Rúbrica 3

> [!NOTE]
> **Entrega del proyecto.** Esta sección documenta la implementación de SEIBI y los cambios realizados respecto a lo planeado en las Rúbricas 1 y 2. Cada cambio indica **qué se modificó** y **por qué**. Los apartados siguen el orden de los criterios específicos de la rúbrica de evaluación; las funciones que todavía no están programadas se señalan como **Pendiente de implementación**.

#### Correspondencia con los criterios de evaluación

| Criterio de la rúbrica | Sección |
| :--- | :--- |
| Alineación con Alcances, Limitaciones y MVP | [20](#20-alineación-con-el-alcance-las-limitaciones-y-el-mvp) |
| Implementación de funcionalidades y cambios | [21](#21-cambios-implementados-por-módulo) |
| Fidelidad UI/UX respecto al maquetado y prototipo | [22](#22-interfaz-y-experiencia-de-usuario) |
| Implementación Frontend, Backend e Integración | [23](#23-implementación-técnica) |
| Uso de Patrones de Diseño | [24](#24-patrones-de-diseño-aplicados) |
| Base de Datos | [25](#25-base-de-datos-actualizada) |
| Autenticación, Multisesiones y Recuperación de Contraseñas | [26](#26-autenticación-sesiones-y-recuperación-de-contraseñas) |
| Manejo de Rutas Seguras en el Backend | [27](#27-rutas-seguras-y-control-de-acceso) |
| Principios de Seguridad y Buenas Prácticas | [28](#28-seguridad-y-buenas-prácticas) |
| Control de Versiones y Políticas de Pull Request | [29](#29-control-de-versiones-y-políticas-de-pull-request) |
| Metodología y Análisis de Riesgos por Sprint | [30](#30-metodología-y-análisis-de-riesgos-por-sprint) |
| Repositorio y Documentación Técnica (README) | [31](#31-guía-técnica-de-instalación-ejecución-y-despliegue) |
| Resumen de cumplimiento | [32](#32-estado-de-cumplimiento-y-pendientes) |

---

## 20. Alineación con el Alcance, las Limitaciones y el MVP

### 20.1. Cumplimiento del MVP
Todas las funcionalidades del MVP definidas en la [Sección 6](#6-producto-mínimo-viable-mvp) están implementadas, incluidas las complementarias (P2).

| Prioridad | Funcionalidad (Sección 6) | Estado | Implementación |
| :---: | :--- | :---: | :--- |
| **P1** | Autenticación administrativa | ✅ Implementada | Inicio de sesión con correo y contraseña, sesión en base de datos, roles (`administrador`, `mecanico`, `recepcionista`) y cuentas activas/inactivas. Ver [Sección 26](#26-autenticación-sesiones-y-recuperación-de-contraseñas). |
| **P1** | Gestión de clientes y vehículos | ✅ Implementada | Registro, consulta y edición relacionados; búsqueda de clientes por teléfono; alta de vehículo desde el perfil del cliente o desde la recepción. |
| **P1** | Buscador multifuente de autopartes | ✅ Implementada | Consulta a Google Shopping mediante SerpApi desde el backend, normalización de ofertas, clasificación de relevancia automotriz y caché de resultados. |
| **P1** | Incorporación a cotización y captura manual | ✅ Implementada | Una oferta se agrega como concepto con un clic; la captura manual siempre está disponible si la API no responde. |
| **P1** | Generador y calculador de cotizaciones | ✅ Implementada | Importes calculados en centésimas enteras (sin flotantes) con redondeo al centavo, iguales en el navegador y en el servidor. |
| **P1** | Almacenamiento persistente | ✅ Implementada | Historial de cotizaciones por orden, con versiones, bitácora de eventos y decisiones del cliente. |
| **P2** | Evidencia fotográfica | ✅ Implementada | Fotografías de recepción, diagnóstico y reparación en almacenamiento privado; cada foto de recepción lleva su descripción. |
| **P2** | Seguimiento del servicio para clientes | ✅ Ampliada | Enlace privado para consultar **y autorizar** la cotización, y después consultar el avance de la reparación. |

### 20.2. Cambios de Alcance respecto a la Unidad 1
| # | Cambio | Planeado (U1 / U2) | Implementado | Por qué |
| :---: | :--- | :--- | :--- | :--- |
| 1 | **Decisión del cliente en línea** | Enlace de solo lectura con estados (P2). | El cliente autoriza o rechaza **cada concepto** desde su enlace; se registra la fecha, la versión y el importe autorizado. | Evita confirmar presupuestos por llamada o mensaje, deja constancia verificable de la decisión y permite autorizaciones parciales. |
| 2 | **Enlace por cotización** | Un enlace por orden ([18.1](#181-decisiones-de-diseño-aplicadas), decisión 4). | Un enlace por cotización enviada; se revoca al reenviar o al crear una versión nueva. | Una orden tiene varias cotizaciones y versiones; cada enlace debe autorizar exactamente la versión que el cliente recibió. |
| 3 | **Seguimiento de reparación** | Estados generales de la orden. | Trabajos derivados de los conceptos autorizados, con avances, fotos publicadas y revisión final. | El cliente ve el avance real de lo que autorizó, no solo un estado genérico. |
| 4 | **Rol de recepcionista y mecánico asignado** | El mecánico como único actor interno ([18.3](#183-diagrama-de-casos-de-uso)). | La recepción registra clientes, vehículos y órdenes, y asigna cada vehículo a un mecánico; el mecánico solo ve sus órdenes. | Separa la atención al cliente del trabajo técnico y deja claro quién es responsable de cada vehículo. |
| 5 | **Fallas comunes** | No contemplado. | Catálogo administrable de fallas frecuentes que la recepción selecciona con un clic. | Agiliza la recepción y homologa la forma de describir las fallas. |
| 6 | **Sin eliminación de registros** | T-04: crear, consultar, editar y **eliminar**. | Clientes, vehículos y órdenes no se eliminan; las fallas comunes se ocultan. | Conserva el historial de servicio y evita perder evidencia de trabajos ya realizados (regla 10 de la [Sección 19.4](#194-reglas-de-integridad-y-validación)). |
| 7 | **Plantillas de servicio** | Casos de uso UC6 y UC7. | ⏸️ Aplazada: las tablas existen, sin pantallas. | No forma parte del MVP; se priorizaron la autorización del cliente y el seguimiento. |
| 8 | **Órdenes de garantía** | Caso de uso UC14. | ⏸️ Aplazada: existe `id_orden_origen`, sin flujo en pantalla. | No forma parte del MVP. |
| 9 | **Entrega y cierre de la orden** | Caso de uso UC13. | ⏸️ Aplazada: la orden llega hasta «Lista para entrega». | El cierre requiere definir el cobro, que está fuera del alcance (Sección 5). |
| 10 | **Seguridad de las cuentas** | La [Sección 5](#5-limitaciones-del-proyecto) dejaba fuera los SMS; la recuperación de contraseña quedaba a cargo del administrador. | Verificación en dos pasos (MFA), recuperación por correo, SMS, llamada telefónica y pregunta secreta, y control de multisesiones ([Sección 26](#26-autenticación-sesiones-y-recuperación-de-contraseñas)). | La rúbrica de la Unidad 3 exige MFA y los cuatro métodos de recuperación. Los SMS y las llamadas se usan solo para la seguridad del personal, con modo simulado sin costo para desarrollo. |

### 20.3. Limitaciones que se Mantienen
Se respetan las limitaciones de la [Sección 5](#5-limitaciones-del-proyecto): no hay pagos en línea, inventario, WebSockets ni notificaciones por WhatsApp. Los SMS y las llamadas telefónicas se usan únicamente para la seguridad de las cuentas del personal (cambio 10). La compatibilidad de una pieza encontrada en el buscador **nunca se confirma automáticamente**; siempre la valida el mecánico.

---

## 21. Cambios Implementados por Módulo

Cada cambio se describe con el formato **Qué cambió** / **Por qué**.

### 21.1. Recepción del Vehículo (Recepcionista)
| Cambio | Qué cambió | Por qué |
| :--- | :--- | :--- |
| **Fallas comunes** | Sobre «Falla o servicio reportado» aparecen botones con las fallas del catálogo; un toque agrega la falla como una línea y otro toque la quita. El administrador gestiona el catálogo en *Fallas comunes*. | Acelera la captura, reduce errores de escritura y permite describir las fallas de forma consistente. |
| **Descripción por fotografía** | Cada fotografía muestra su vista previa con un campo obligatorio «¿Qué muestra?» (ej. *Rasguño en defensa delantera*). Al corregir la recepción se editan también las descripciones guardadas. | Una foto sin contexto no sirve como evidencia; la descripción identifica rasguños y golpes previos y protege al taller ante reclamos. |
| **Se retira «Observaciones de recepción»** | El cuadro general de observaciones se sustituye por la descripción de cada foto. Las órdenes anteriores conservan y muestran sus observaciones. | La información quedaba duplicada y desordenada; ligarla a cada foto la hace verificable. |
| **Se retira el kilometraje de ingreso** | El formulario de recepción ya no pide kilometraje; se conserva el kilometraje actual del vehículo (máximo 2,000,000 km). | Evita capturar el mismo dato en dos lugares y valores fuera de rango que provocaban errores en la base de datos. |
| **Mecánico asignado** | La recepción elige un mecánico activo, de forma obligatoria; la asignación queda en el historial de la orden. | Cada vehículo tiene un responsable técnico identificado. |
| **Búsqueda por teléfono** | La búsqueda de clientes reconoce teléfonos sin importar el formato (`871 576 6792`, `+52 871-576-6792`). | El teléfono es el dato que el cliente proporciona con más frecuencia en el mostrador. |
| **Alta de vehículo desde la recepción** | «Agregar vehículo» regresa a la recepción con el cliente ya seleccionado. | Evita perder el avance de la recepción al registrar un vehículo nuevo. |
| **Correo del cliente obligatorio** | El correo electrónico es obligatorio al registrar un cliente. | Es el destinatario del enlace privado de la cotización. |

### 21.2. Diagnóstico y Cotización (Mecánico)
| Cambio | Qué cambió | Por qué |
| :--- | :--- | :--- |
| **Diagnóstico antes de cotizar** | No se puede crear ni guardar una cotización si la orden no tiene al menos un hallazgo de diagnóstico; el botón aparece deshabilitado con un aviso. | Toda cotización debe justificarse con una falla documentada. |
| **Formulario por tipo de concepto** | Cada tipo muestra solo sus campos: **Pieza** (refacción, marca, número de parte, cantidad, precio y datos de compra), **Servicio** (descripción y precio; cantidad fija de 1), **Mano de obra** (trabajo, horas y tarifa por hora) y **Otro** (descripción, cantidad y precio). El servidor aplica las mismas reglas. | No es lo mismo cotizar una pieza que un servicio; mostrar solo los campos pertinentes evita datos incoherentes. |
| **Cantidades enteras** | Piezas, servicios y otros solo aceptan números enteros; la mano de obra acepta horas con decimales. | No se venden fracciones de una pieza, pero sí fracciones de hora de trabajo. |
| **Prioridad de cada concepto** | Cada concepto se clasifica como *Necesario*, *Recomendado* u *Opcional*; es obligatorio para enviar. | El cliente entiende qué es urgente; rechazar un concepto necesario exige confirmar una advertencia. |
| **Buscador de refacciones** | Enter ejecuta la búsqueda, el botón queda junto al campo y, al agregar una pieza, la búsqueda se limpia y la pantalla lleva al concepto agregado. | Antes Enter enviaba la cotización completa por error. |

### 21.3. Envío y Autorización de la Cotización
| Cambio | Qué cambió | Por qué |
| :--- | :--- | :--- |
| **Envío por correo** | La cotización se envía por correo (Brevo SMTP) con un enlace privado `/c/{token}`; solo se guarda el hash SHA-256 del token. | Si la base de datos se filtra, los enlaces no se pueden reconstruir. |
| **Vigencia y vencimiento** | El enlace vence a los 7 días (`SEIBI_QUOTATION_LINK_TTL_DAYS`); el comando `seibi:cotizaciones:vencer` se ejecuta cada hora. | Los precios de las refacciones cambian; una cotización vieja no debe autorizarse. |
| **Versiones** | Una cotización enviada no se edita: se crea una nueva versión y la anterior queda «Sustituida» con su enlace revocado. | Lo que autoriza el cliente debe ser exactamente lo que recibió. |
| **Huella de integridad** | Al enviar se calcula una huella SHA-256 del contenido; si cambia, la autorización se bloquea. | Detecta cualquier modificación posterior al envío. |
| **Autorización por concepto** | El cliente autoriza o rechaza cada concepto; el sistema calcula el importe autorizado y registra la decisión una sola vez. | Permite autorizaciones parciales sin renegociar toda la cotización. |
| **Bitácora de eventos** | Se registran envíos, consultas, decisiones, vencimientos, revocaciones e intentos con contenido alterado (`eventos_cotizacion`). | Trazabilidad completa ante cualquier aclaración con el cliente. |
| **Modos de correo** | `MailDeliveryGuard` decide entre *simulado* (log), *prueba local* (solo a un destinatario de prueba) y *real*. | Impide enviar correos reales por accidente mientras el dominio no tenga SPF y DKIM verificados. |

### 21.4. Seguimiento de la Reparación
| Cambio | Qué cambió | Por qué |
| :--- | :--- | :--- |
| **Trabajos autorizados** | Cada concepto aceptado genera un trabajo de reparación (sin duplicados), ligado a la versión exacta autorizada. | El seguimiento se basa solo en lo que el cliente pagará. |
| **Estados por trabajo** | `pendiente` → `en_proceso` → `en_espera` / `completado` / `no_realizado`; reabrir un trabajo exige motivo. | Refleja el avance real y deja constancia de cada cambio. |
| **Avances y publicación** | El mecánico registra avances con fotos como *internos* o *publicados al cliente*; lo publicado no se edita, solo se corrige con un registro nuevo. | Separa las notas del taller de lo que ve el cliente y conserva la trazabilidad. |
| **Etapas manuales de la orden** | Iniciar reparación, esperando refacciones, revisión final y «Listo para entrega» son acciones explícitas. | Ningún cambio de estado ocurre por accidente; «Listo» exige revisión final. |
| **Enlace en modo seguimiento** | Tras autorizar, el mismo enlace muestra el avance en solo lectura mientras la orden esté activa y 30 días después del cierre (`SEIBI_TRACKING_LINK_DAYS_AFTER_CLOSE`). | El cliente no necesita otro enlace ni otra cuenta. |

### 21.5. Roles y Permisos
| Cambio | Qué cambió | Por qué |
| :--- | :--- | :--- |
| **Mecánico: solo sus órdenes** | El menú muestra «Mis órdenes»; el mecánico no ve Clientes ni Vehículos y recibe «no encontrado» si intenta abrir una orden ajena. | Cada mecánico trabaja solo los vehículos que se le asignaron y no consulta datos de otros clientes. |
| **Administrador: catálogo de fallas** | Nuevo menú *Fallas comunes* para agregar, renombrar y ocultar fallas. | El catálogo debe poder actualizarse sin modificar código. |

---

## 22. Interfaz y Experiencia de Usuario

### 22.1. Correspondencia con los Wireframes
Las pantallas principales siguen la distribución del [prototipo en Figma](#13-wireframes-de-las-pantallas-principales):

| Pantalla del prototipo | Implementación | Diferencias y motivo |
| :--- | :--- | :--- |
| Acceso y panel principal | Inicio de sesión y panel por rol. | El panel cambia según el rol (administrador, recepcionista o mecánico), porque cada uno necesita información distinta. |
| Registro de vehículo | Alta y edición de vehículo con selector de año. | El año se elige de una lista para evitar valores inválidos. |
| Buscador de autopartes | Integrado dentro del editor de cotización. | Se eliminó el salto entre pantallas: el mecánico busca y agrega sin salir de la cotización. |
| Editor de cotización | Conceptos por tipo, prioridad y total en vivo. | Se agregaron la prioridad y los campos por tipo (Sección 21.2). |
| Consulta del cliente | Portal `/c/{token}` con autorización y seguimiento. | Pasó de consulta a autorización por concepto (Sección 20.2). |

### 22.2. Pantallas Nuevas no Contempladas en el Prototipo
- **Recepción de servicio** con fallas comunes, mecánico asignado y fotografías descritas.
- **Expediente de la orden** con pestañas: Resumen, Recepción, Diagnósticos, Cotizaciones, Seguimiento de reparación, Evidencias e Historial.
- **Portal del cliente** en modo seguimiento (etapas, avance y fotos publicadas).
- **Gestión de usuarios** y **Fallas comunes** (administrador).

> [!IMPORTANT]
> Estas pantallas deben incorporarse al prototipo de Figma para mantener la correspondencia entre diseño e implementación.

### 22.3. Diseño Responsivo y Sistema de Componentes
- **Sistema de diseño propio:** colores, tipografía y sombras definidos como tokens de Tailwind CSS v4 (`resources/css/app.css`) y componentes Blade reutilizables en `resources/views/components/ui` (botón, campo, selector, panel, insignia, alerta, diálogo de confirmación, estado vacío, paginación).
- **Responsivo:** el panel interno se adapta de escritorio a celular con navegación móvil; el portal del cliente está diseñado primero para celular, porque el cliente abre el enlace desde su teléfono.
- **Accesibilidad:** etiquetas en todos los campos, foco visible, `aria-live` en mensajes dinámicos, diálogos con foco atrapado y estados con texto además de color.

---

## 23. Implementación Técnica

### 23.1. Frontend
- **Blade + Tailwind CSS v4 + Alpine.js**, compilados con **Vite**. Íconos de Lucide importados de forma selectiva.
- **Navegación del lado del servidor:** SEIBI es un monolito MVC ([Sección 12.1](#121-arquitectura-propuesta)); las rutas las resuelve Laravel y el estado de la interfaz (modales, filtros, totales en vivo, selección de fallas) lo maneja Alpine.js. Se descartó una SPA porque el sistema no requiere actualizaciones en tiempo real y una SPA duplicaría validaciones y autenticación.
- **Componentes reutilizables:** 16 componentes Blade en `resources/views/components/ui` (botón, campo, panel, alerta, insignia, tarjeta, paginación, diálogo de confirmación, etc.) usados en todas las pantallas; las páginas de error comparten la plantilla `layouts/error`.
- **JavaScript por módulos:** las vistas no contienen scripts en línea; cada comportamiento vive en un módulo de `resources/js` que recibe su configuración mediante atributos `data-` (URLs y etiquetas que genera Blade):

| Módulo | Responsabilidad |
| :--- | :--- |
| `http.js` | `requestJson()`: única forma de llamar a los endpoints JSON; agrega CSRF y encabezados, y traduce cualquier error (sin conexión, 401, 419, 422, 5xx) a un mensaje en español. |
| `quotation-form.js` | Conceptos dinámicos, cálculo de totales en centésimas y buscador de refacciones de la cotización. |
| `client-search.js` | Buscador accesible (combobox) de clientes en la recepción. |
| `photo-uploader.js` | Vista previa, descripción obligatoria y límite de fotografías. |
| `app.js` | Punto de entrada: Alpine.js, íconos, animaciones y verificación de reenvíos del diagnóstico. |

### 23.2. Backend
- **Laravel 13 sobre PHP 8.4** con controladores delgados y la lógica de negocio en servicios (`app/Services`).
- **Validación** en cada petición, con reglas que también se aplican en el servidor aunque el formulario las oculte (por ejemplo, la cantidad fija del servicio). Los formularios principales usan **Form Requests** (`app/Http/Requests`): `ClienteRequest`, `VehiculoRequest`, `RecepcionOrdenRequest` y `CotizacionRequest` concentran reglas, mensajes, validaciones cruzadas (`after()`: descripción de cada foto, horas contra unidades enteras) y autorización (`authorize()`: una recepción solo se corrige en «Recibida», una cotización solo se edita en borrador y dentro de su orden). Así, el rechazo por permisos ocurre antes de validar los datos.
- **Idioma:** la aplicación corre con `APP_LOCALE=es`; `lang/es/validation.php` traduce todas las reglas de Laravel y da a cada campo su nombre en pantalla («El campo año debe ser un número entero.»), de modo que ningún mensaje aparece en inglés aunque la regla no tenga un texto propio.
- **Transacciones con bloqueo de fila** (`lockForUpdate`) en envíos, decisiones del cliente, avances de reparación y cambios de etapa, para evitar dobles registros.
- **Manejo de errores** centralizado en `bootstrap/app.php`:
  - Páginas propias en español para **403, 404, 419, 429, 500 y 503**, más las de enlaces vencidos o inválidos del portal. La página 500 no depende de la sesión ni de la base de datos para mostrarse.
  - Las respuestas JSON de error (401, 403, 404, 419 y 429) llegan en español; el 404 nunca revela qué modelo se buscó.
  - Las sesiones vencidas al confirmar una decisión del portal regresan a la cotización sin registrar nada.

### 23.3. Integración entre Frontend y Backend
Las interacciones dinámicas llaman a los endpoints JSON siempre mediante `requestJson()` (`resources/js/http.js`), que envía `Accept: application/json` y el token CSRF, interpreta la respuesta y muestra al usuario un mensaje en español si algo falla (sin conexión, sesión terminada, página vencida, datos inválidos o error del servidor). Las acciones que crean datos llevan además una clave de idempotencia para que un doble clic no duplique el registro.

| Endpoint | Uso |
| :--- | :--- |
| `GET /clientes/buscar` | Autocompletado de clientes en la recepción. |
| `GET /ordenes/{orden}/autopartes/buscar` | Búsqueda de refacciones para el vehículo de la orden. |
| `GET /ordenes/{orden}/autopartes/oferta/detalles` | Detalles técnicos de una oferta. |
| `POST /ordenes/{orden}/cotizaciones/{cotizacion}/autopartes/agregar` | Agrega una oferta como concepto, con clave de idempotencia para evitar duplicados. |
| `GET /ordenes/{orden}/diagnosticos/estado/{envio_uuid}` | Comprueba si un diagnóstico ya se guardó ante reenvíos del formulario. |

> [!NOTE]
> No se expone una API REST pública: todos los endpoints JSON son internos, requieren sesión y validan el rol. Es una decisión de arquitectura del monolito (Sección 12.1).

La referencia completa de estos endpoints (parámetros, respuestas y errores), el catálogo de rutas por rol y las APIs externas que consume el backend (SerpApi, Brevo, Twilio y SMTP) está en [`API.md`](API.md).

### 23.4. Estructura del Código
| Carpeta | Contenido |
| :--- | :--- |
| `app/Http/Controllers` | Controladores por módulo (clientes, vehículos, órdenes, diagnósticos, cotizaciones, envío, portal, seguimiento, usuarios, fallas comunes). |
| `app/Http/Requests` | Form Requests: reglas, mensajes y autorización de clientes, vehículos, recepciones y cotizaciones. |
| `app/Http/Middleware` | Rol, cuenta activa, mecánico asignado, cabeceras de seguridad del portal y sesión sin URLs privadas. |
| `app/Services/PartSearch` | Buscador de autopartes: consulta, normalización, relevancia y compatibilidad. |
| `app/Services/Cotizaciones` | Envío, reenvío, versiones, vencimiento y decisión del cliente. |
| `app/Services/Reparaciones` | Trabajos autorizados, avances, etapas y datos del portal. |
| `app/Services/Mail` | Reglas que deciden si un correo puede enviarse. |
| `app/Console/Commands` | Comandos de mantenimiento ([Sección 31.6](#316-comandos-de-mantenimiento-y-tareas-programadas)). |
| `database/migrations` | Esquema versionado de la base de datos. |
| `lang/es` | Mensajes de validación, acceso, contraseñas y paginación en español. |
| `resources/views/components/ui` | Componentes Blade reutilizables. |
| `resources/js` | Módulos de JavaScript (ver [23.1](#231-frontend)). |
| `tests/Feature` | Pruebas automatizadas por módulo. |

---

## 24. Patrones de Diseño Aplicados

Esta sección amplía la [Sección 12.3](#123-patrones-de-diseño) con los patrones presentes en el código y la razón de cada uno:

| Patrón | Dónde se aplica | Justificación |
| :--- | :--- | :--- |
| **Modelo-Vista-Controlador (MVC)** | Modelos Eloquent, vistas Blade y controladores de Laravel. | Separa presentación, control y datos en un monolito fácil de desplegar. |
| **Service Layer** | `QuotationDispatchService`, `QuotationDecisionService`, `RepairWorkService`, `RepairProgressService`, `PasswordRecoveryService`, `TwoFactorService`, `OneTimeCodeService`, `UserSessionService`. | Concentra las reglas de negocio fuera de los controladores para reutilizarlas desde el panel, el portal y los comandos. |
| **Adapter** | `PartSearchService` y `SerpApiOfferNormalizer`. | Convierte la respuesta de SerpApi al formato de SEIBI; cambiar de proveedor no afecta a las cotizaciones. |
| **Strategy** | `SmsSender` (`BrevoSmsSender` / `LogSmsSender`) y `VoiceCaller` (`TwilioVoiceCaller` / `LogVoiceCaller`), elegidos en `AppServiceProvider` según `SEIBI_SMS_DRIVER` y `SEIBI_VOICE_DRIVER`. | El MFA y la recuperación dependen de la interfaz, no del proveedor: cambiar de proveedor o usar el modo simulado no modifica los flujos, y las pruebas sustituyen la estrategia por un doble. |
| **Chain of Responsibility (Middleware)** | `auth`, `active`, `security.question`, `role`, `mechanic.assigned`, `portal.headers`, `throttle`, `SetSecurityHeaders`. | Cada filtro valida una sola condición y deja pasar la petición al siguiente; agregar una regla no modifica los controladores. |
| **Observer** | Listeners registrados en `AppServiceProvider`: `MessageSending` (política de envío de correo) y `Login`, `Logout` y `PasswordReset` (bitácora de seguridad `SecurityAuditLog`). | Los emisores (el *mailer* y el guard de autenticación) no conocen a sus observadores: aplicar la política de correo o registrar un evento de seguridad no exige tocar cada lugar que envía correo o abre sesión. |
| **Factory** | *Simple Factory*: los *closures* de `AppServiceProvider` que crean `SmsSender` y `VoiceCaller` según la configuración. *Object Mother*: fábricas de modelos (`database/factories`) con estados como `assignedTo()`. | El código que usa el SMS o la llamada nunca construye el proveedor ni conoce sus credenciales; las fábricas de modelos generan datos de prueba consistentes en un solo lugar. |
| **Form Request** | `ClienteRequest`, `VehiculoRequest`, `RecepcionOrdenRequest` y `CotizacionRequest` (`app/Http/Requests`). | Separa la validación y la autorización del controlador: si la petición no está permitida o los datos no son válidos, el controlador nunca se ejecuta. |
| **Query Scope** | `OrdenServicio::visibleTo()`, `User::activeMechanics()`, `FallaComun::activas()`, `Cliente::buscar()`. | Reglas de consulta reutilizables y con nombre; la visibilidad del mecánico se aplica igual en el listado y en el panel. |

**Patrones evaluados y descartados:**
- **Repository:** Eloquent ya funciona como una capa de acceso a datos (*Active Record*) y los *Query Scopes* dan nombre a las consultas que se repiten. Un repositorio por modelo duplicaría esa interfaz sin un segundo origen de datos que lo justifique.
- **Singleton:** ningún servicio guarda estado compartido entre peticiones. Los servicios se registran con `bind` (una instancia nueva cada vez) para que las pruebas los sustituyan por dobles sin efectos secundarios.

---

## 25. Base de Datos Actualizada

### 25.1. Migraciones Incorporadas
| Migración | Cambio | Por qué |
| :--- | :--- | :--- |
| `add_proveedor_fields_to_detalles_cotizacion` | Fabricante, ficha de Google Shopping, proveedor y detalles técnicos. | Conservar la instantánea de la oferta al agregarla. |
| `add_revision_fields_to_cotizaciones` | `revision`, `version`, `id_cotizacion_origen`. | Versiones de cotización y control de ediciones simultáneas. |
| `add_link_recovery_fields_to_detalles_cotizacion` | Precio del proveedor y estado del enlace de compra. | Recuperar el enlace directo de compra cuando la oferta no lo trae. |
| `add_proveedor_token_to_detalles_cotizacion` | Token de la oferta del proveedor. | Consultar después los detalles de la misma oferta. |
| `add_original_currency_fields_to_detalles_cotizacion` | Moneda y precio originales. | Registrar ofertas en otra moneda sin mezclarlas con MXN. |
| `add_prioridad_and_decision_to_detalles_cotizacion` | Prioridad, decisión del cliente y confirmación de riesgo. | Autorización por concepto. |
| `add_autorizacion_fields_to_cotizaciones` | Estados nuevos, importe autorizado, vencimiento y huella. | Flujo de envío y autorización. |
| `add_cotizacion_fields_to_accesos_cliente` | Cotización, usuario que envía y correo de destino. | Un enlace por cotización enviada. |
| `create_eventos_cotizacion_table` | Bitácora de la cotización. | Trazabilidad. |
| `create_trabajos_reparacion_table` | Trabajos autorizados. | Seguimiento de reparación. |
| `create_actualizaciones_reparacion_table` | Avances, correcciones y revisión final. | Bitácora del seguimiento. |
| `add_id_actualizacion_to_evidencias_table` | Relación de fotos con avances. | Fotos del seguimiento. |
| `create_fallas_comunes_table` | Catálogo de fallas con 16 fallas iniciales. | Fallas comunes en la recepción. |
| `add_id_mecanico_to_ordenes_servicio_table` | Mecánico asignado. | Asignación de vehículos. |
| `add_recuperacion_fields_to_users_table` | `telefono`, `pregunta_secreta` y `respuesta_secreta` (hash). | Código por SMS o llamada, MFA por SMS y pregunta secreta. |
| `add_ulid_route_keys_to_tables` | Columna `ulid` (única) en usuarios, clientes, vehículos, órdenes, diagnósticos, cotizaciones, evidencias, avances, accesos y fallas comunes; se rellena para los registros existentes. | Identificador público en las URLs en lugar del número consecutivo. |

Todas las migraciones son reversibles (método `down`).

### 25.2. Diagrama Entidad-Relación de las Entidades Nuevas
Complementa el [DER de la Sección 18.4](#184-diagrama-entidad-relación-der):

```mermaid
erDiagram
    USERS ||--o{ ORDENES_SERVICIO : "recibe (id_usuario)"
    USERS o|--o{ ORDENES_SERVICIO : "trabaja (id_mecanico)"
    ORDENES_SERVICIO ||--o{ COTIZACIONES : contiene
    COTIZACIONES o|--o| COTIZACIONES : "version_de"
    COTIZACIONES ||--o{ DETALLES_COTIZACION : incluye
    COTIZACIONES ||--o{ ACCESOS_CLIENTE : "se_envia_por"
    COTIZACIONES ||--o{ EVENTOS_COTIZACION : registra
    ACCESOS_CLIENTE o|--o{ EVENTOS_COTIZACION : origina
    DETALLES_COTIZACION ||--o| TRABAJOS_REPARACION : "genera_si_se_acepta"
    ORDENES_SERVICIO ||--o{ TRABAJOS_REPARACION : agrupa
    TRABAJOS_REPARACION ||--o{ ACTUALIZACIONES_REPARACION : avanza
    ORDENES_SERVICIO ||--o{ ACTUALIZACIONES_REPARACION : "revision_final"
    ACTUALIZACIONES_REPARACION o|--o{ EVIDENCIAS : adjunta

    EVENTOS_COTIZACION {
        bigint id_evento PK
        bigint id_cotizacion FK
        bigint id_acceso FK
        bigint id_usuario FK
        string tipo
        json datos
        datetime fecha
    }

    TRABAJOS_REPARACION {
        bigint id_trabajo PK
        bigint id_orden FK
        bigint id_cotizacion FK
        bigint id_detalle FK
        int version_cotizacion
        string descripcion
        decimal cantidad
        string estado
        datetime fecha_autorizacion
    }

    ACTUALIZACIONES_REPARACION {
        bigint id_actualizacion PK
        bigint id_orden FK
        bigint id_trabajo FK
        string tipo
        string titulo
        string estado_nuevo
        boolean visible_cliente
        datetime fecha_publicacion
    }

    FALLAS_COMUNES {
        bigint id_falla PK
        string nombre UK
        boolean activa
    }
```

### 25.3. Diccionario de Datos de las Tablas Nuevas

#### 25.3.1. Tabla `eventos_cotizacion`
Bitácora de la cotización, independiente de `historial_estados` (que pertenece a la orden).

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_evento` | BIGINT | PK, NN, AI | Identificador del evento. |
| `id_cotizacion` | BIGINT | FK, NN | Cotización. Referencia a `cotizaciones.id_cotizacion`. |
| `id_acceso` | BIGINT | FK, NULL | Enlace desde el que actuó el cliente. Referencia a `accesos_cliente.id_acceso`. |
| `id_usuario` | BIGINT | FK, NULL | Usuario interno que realizó la acción. Referencia a `users.id`. |
| `tipo` | VARCHAR(40) | NN | `enviada`, `reenviada`, `envio_aceptado`, `envio_fallido`, `consultada`, `autorizada`, `rechazada`, `vencida`, `sustituida`, `revocada`, `version_creada`, `seguimiento_registrado` o `integridad_invalida`. |
| `datos` | JSON | NULL | Detalle del evento; nunca incluye el token del enlace. |
| `ip` | VARCHAR(45) | NULL | Dirección IP de origen. |
| `user_agent` | VARCHAR(255) | NULL | Navegador de origen. |
| `fecha` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha y hora del evento. |

#### 25.3.2. Tabla `trabajos_reparacion`
Un trabajo por cada concepto que el cliente aceptó, en una versión exacta de la cotización. Conserva una copia de los datos del concepto, sin precios.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_trabajo` | BIGINT | PK, NN, AI | Identificador del trabajo. |
| `id_orden` | BIGINT | FK, NN | Orden. Referencia a `ordenes_servicio.id_orden`. |
| `id_cotizacion` | BIGINT | FK, NN | Cotización autorizada. Referencia a `cotizaciones.id_cotizacion`. |
| `id_detalle` | BIGINT | FK, NN, UQ | Concepto aceptado; la unicidad evita trabajos duplicados. |
| `version_cotizacion` | INT | NN | Versión autorizada de la cotización. |
| `tipo_concepto` | ENUM | NULL | `pieza`, `servicio`, `mano_obra` u `otro`. |
| `descripcion` | VARCHAR(255) | NN | Copia de la descripción del concepto. |
| `cantidad` | DECIMAL(10,2) | NN | Cantidad autorizada. |
| `prioridad` | ENUM | NULL | `necesario`, `recomendado` u `opcional`. |
| `estado` | ENUM | NN, DEFAULT `pendiente` | `pendiente`, `en_proceso`, `en_espera`, `completado` o `no_realizado`. |
| `fecha_autorizacion` | DATETIME | NN | Fecha de la decisión del cliente. |
| `fecha_inicio` | DATETIME | NULL | Primera vez que pasó a `en_proceso`. |
| `fecha_finalizacion` | DATETIME | NULL | Fecha en que se completó o se marcó como no realizado. |
| `id_usuario_responsable` | BIGINT | FK, NULL | Último usuario que registró un avance. |
| `fecha_creacion` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha de creación. |
| `fecha_actualizacion` | DATETIME | NULL | Última modificación. |

#### 25.3.3. Tabla `actualizaciones_reparacion`
Bitácora del seguimiento. Los registros no se editan ni se eliminan; un registro interno solo puede publicarse.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_actualizacion` | BIGINT | PK, NN, AI | Identificador del registro. |
| `id_orden` | BIGINT | FK, NN | Orden. Referencia a `ordenes_servicio.id_orden`. |
| `id_trabajo` | BIGINT | FK, NULL | Trabajo; vacío en la revisión final de la orden. |
| `id_usuario` | BIGINT | FK, NULL | Usuario que registró el avance. |
| `tipo` | ENUM | NN, DEFAULT `avance` | `avance`, `correccion` o `revision_final`. |
| `id_actualizacion_corregida` | BIGINT | FK, NULL | Publicación que corrige este registro. |
| `titulo` | VARCHAR(150) | NN | Título del avance. |
| `descripcion` | TEXT | NULL | Detalle de lo realizado. |
| `motivo` | TEXT | NULL | Motivo de espera, de no realización o de reapertura. |
| `estado_anterior` / `estado_nuevo` | VARCHAR(20) | NULL | Cambio de estado del trabajo, si lo hubo. |
| `visible_cliente` | TINYINT(1) | NN, DEFAULT 0 | Indica si el cliente puede verlo. |
| `fecha_publicacion` | DATETIME | NULL | Fecha en que se publicó al cliente. |
| `id_usuario_publicacion` | BIGINT | FK, NULL | Usuario que publicó. |
| `fecha_creacion` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha del registro. |

#### 25.3.4. Tabla `fallas_comunes`
Catálogo administrable de fallas frecuentes para la recepción.

| Campo | Tipo de Dato | Restricciones | Descripción |
| :--- | :--- | :--- | :--- |
| `id_falla` | BIGINT | PK, NN, AI | Identificador de la falla. |
| `nombre` | VARCHAR(120) | NN, UQ | Texto que se agrega a «Falla o servicio reportado». |
| `activa` | TINYINT(1) | NN, DEFAULT 1 | Si se ofrece en la recepción; las fallas no se eliminan, se ocultan. |
| `fecha_creacion` | DATETIME | NN, DEFAULT CURRENT_TIMESTAMP | Fecha de registro. |
| `fecha_actualizacion` | DATETIME | NULL | Última modificación. |

### 25.4. Campos Agregados y Ajustes a Tablas Existentes
| Tabla | Campo o ajuste | Descripción |
| :--- | :--- | :--- |
| `ordenes_servicio` | `id_mecanico` (FK, NULL) | Mecánico asignado; solo él puede ver y trabajar la orden. |
| `ordenes_servicio` | `estado` | Incluye además `esperando_refacciones` y `entregada`. |
| `cotizaciones` | `revision`, `version`, `id_cotizacion_origen` | Control de ediciones y versiones. |
| `cotizaciones` | `importe_autorizado`, `fecha_vencimiento`, `huella_contenido` | Autorización, vigencia e integridad. |
| `cotizaciones` | `estado` / `decision_cliente` | Estados `parcialmente_aprobada` y `sustituida`; decisión `parcial`. |
| `detalles_cotizacion` | `prioridad`, `decision_cliente`, `riesgo_confirmado_en` | Autorización por concepto. |
| `detalles_cotizacion` | `fabricante`, `url_shopping`, `proveedor*`, `detalles_tecnicos`, `enlace_*`, `moneda_original`, `precio_moneda_original`, `titulo_proveedor` | Instantánea de la oferta del buscador. |
| `accesos_cliente` | `id_cotizacion`, `id_usuario`, `correo_destino` | Enlace por cotización enviada. |
| `evidencias` | `id_actualizacion` (FK, NULL) | Foto ligada a un avance de reparación. |
| `evidencias` | `descripcion` | Ahora obligatoria para las fotos nuevas de recepción. |
| `users` | `telefono`, `pregunta_secreta`, `respuesta_secreta` | Celular capturado por el administrador; pregunta elegida por el usuario en su primer acceso; la respuesta se guarda normalizada y con hash `bcrypt`. |
| `sessions` | Tabla de sesiones de Laravel (`user_id`, `ip_address`, `user_agent`, `last_activity`) | Fuente de «Mis sesiones» y del cierre remoto de sesiones. |
| `password_reset_tokens` | Tabla del *password broker* de Laravel | Token de un solo uso (hash) para crear la contraseña nueva; lo usan las cuatro vías de recuperación. |
| Usuarios | `users` con `id_rol` → `roles` | Se usa la tabla `users` de Laravel; el rol es una relación con `roles` en lugar de un ENUM. |
| `cotizaciones` | Sin `impuestos` | Los precios se capturan con impuestos incluidos; la columna de la Sección 19.2.8 no se implementó. |

### 25.5. Consultas, Índices e Integridad
- **Índices** para las consultas más frecuentes: `(estado, fecha_vencimiento)` en cotizaciones, `(id_mecanico, estado)` en órdenes, `(id_cotizacion, revocado)` en accesos y `(id_trabajo, fecha_creacion)` en avances.
- **Precarga de relaciones** (`with`) en listados y expedientes para evitar consultas repetidas.
- **Llaves foráneas con `restrict`** en datos históricos: no se puede borrar una cotización autorizada, un trabajo con avances ni una evidencia con su archivo.

---

## 26. Autenticación, Sesiones y Recuperación de Contraseñas

### 26.1. Autenticación Implementada
| Elemento | Implementación |
| :--- | :--- |
| **Credenciales** | Correo electrónico (identificador único de la cuenta) y contraseña; contraseñas con hash `bcrypt` (12 rondas). |
| **Política de contraseñas** | Mínimo 12 caracteres con mayúsculas, minúsculas, números y símbolos (`Password::defaults()` en `AppServiceProvider`). Se aplica igual al crear o editar usuarios, al restablecer la contraseña y en `seibi:user:create`. |
| **Segundo factor (MFA)** | Código de 6 dígitos al correo de la cuenta (o por SMS si tiene celular) después de la contraseña. Ver [26.2](#262-autenticación-multifactor-mfa). |
| **Sesión** | Guard `web` de Laravel con sesión almacenada en base de datos (`SESSION_DRIVER=database`), cookie `HttpOnly` y `SameSite=Lax`; vence tras 120 minutos de inactividad. |
| **Protección del inicio de sesión** | Máximo 5 intentos por minuto por combinación de correo e IP; la sesión se regenera al validar la contraseña y otra vez al validar el código, y el token CSRF al salir. |
| **Control de cuentas** | Solo cuentas activas pueden entrar; el administrador activa o desactiva cuentas y siempre debe existir un administrador activo. |
| **Creación de cuentas** | No hay registro público: el administrador crea cuentas desde *Gestión de usuarios* (nombre, correo, celular, rol y contraseña inicial) o con `php artisan seibi:user:create`. |
| **Primer acceso** | Antes de usar el sistema, el usuario elige su pregunta secreta (middleware `security.question`); el administrador nunca conoce la respuesta. |
| **Acceso del cliente** | Sin cuenta: token aleatorio de 32 bytes en el enlace, guardado como hash SHA-256, con vencimiento y revocación. |

**¿Por qué sesión y no JWT?** La rúbrica admite cualquiera de los dos tipos de token; SEIBI usa el **token de sesión** de Laravel por estas razones:

| Criterio | Sesión en base de datos (elegida) | JWT |
| :--- | :--- | :--- |
| **Arquitectura** | El panel es un monolito Blade del mismo dominio; no hay aplicación móvil ni API pública que consuman terceros. | Pensado para clientes separados o servicios distribuidos que validan el token sin consultar al servidor. |
| **Revocación** | Inmediata: cerrar una sesión, cambiar la contraseña o desactivar la cuenta borra la fila de `sessions` y el acceso termina en la siguiente petición (Sección 26.3). | El token sigue siendo válido hasta que vence, salvo que se mantenga una lista de revocación, lo que equivale a volver a tener estado en el servidor. |
| **Almacenamiento en el navegador** | Cookie `HttpOnly`, `Secure` y `SameSite=Lax`: JavaScript no puede leerla, así que un XSS no puede robarla. | Suele guardarse en `localStorage`, al alcance de cualquier script de la página. |
| **CSRF** | Cubierto por el token CSRF de Laravel en formularios y `fetch` (`resources/js/http.js`). | Necesita su propia protección si viaja en cookie. |
| **Multisesiones** | La tabla `sessions` permite listar dispositivos y cerrarlos uno por uno. | Requiere una tabla adicional para lograr lo mismo. |

El identificador de sesión es aleatorio, se regenera después de la contraseña y otra vez después del código MFA (evita la fijación de sesión) y se guarda cifrado en producción (`SESSION_ENCRYPT=true`).

### 26.2. Autenticación Multifactor (MFA)
```mermaid
sequenceDiagram
    actor U as Usuario
    participant L as Login
    participant M as Verificación
    participant C as Correo / SMS
    U->>L: correo + contraseña
    L->>L: valida credenciales (5 intentos/min)
    L->>C: código de 6 dígitos (hash, 10 min)
    L-->>U: redirige a «Verifica que eres tú»
    U->>M: código
    M->>M: compara hash (5 intentos)
    M-->>U: abre la sesión y regenera su identificador
```

- **Flujo:** con la contraseña correcta la sesión queda *pendiente* (sin autenticar) y se envía un código al correo. El usuario puede pedir que se reenvíe al correo o por SMS si tiene celular. Solo al capturar el código se abre la sesión.
- **Seguridad:** el código se guarda con hash, vence en 10 minutos, se invalida al usarse o tras 5 intentos fallidos, y la verificación pendiente caduca a los 10 minutos. Si la cuenta se desactiva entre los dos pasos, no puede terminar de entrar. Las rutas del segundo paso tienen un límite de 10 peticiones por minuto por IP.
- **Implementación:** `AuthenticatedSessionController`, `TwoFactorChallengeController`, `TwoFactorService` y `OneTimeCodeService` (compartido con la recuperación por SMS y llamada).
- **Configuración:** `SEIBI_MFA_ENABLED=true` (valor por defecto). Desactivarlo solo en desarrollo local sin correo ni SMS.
- **Desarrollo local:** si el guardia de correo cancelará el mensaje (destinatario distinto de `SEIBI_TEST_RECIPIENT`), el código también se escribe en `storage/logs/laravel.log`. Solo ocurre con `APP_ENV=local`; en producción los códigos nunca se registran.

### 26.3. Manejo de Multisesiones
Un usuario puede tener la cuenta abierta en varios dispositivos a la vez (por ejemplo, celular y computadora), con control sobre ellas:

| Función | Implementación |
| :--- | :--- |
| **Mis sesiones** | Ícono en la cabecera. Lista las sesiones vigentes del usuario (navegador, sistema, IP y última actividad) a partir de la tabla `sessions`, y marca «Este dispositivo». |
| **Cerrar sesiones remotas** | Botón para cerrar una sesión específica y otro para cerrar todas las demás; la sesión actual se conserva. |
| **Control administrativo** | En *Editar usuario* el administrador ve cuántas sesiones tiene abiertas la cuenta y puede cerrarlas todas. |
| **Cierre automático** | Recuperar la contraseña, que el administrador la cambie o desactivar la cuenta cierra todas sus sesiones. |
| **Privacidad del identificador** | La pantalla nunca muestra el identificador real de la sesión; cada sesión se identifica por su hash SHA-256. |

Implementación: `UserSessionService` y `UserSessionController`. Requiere `SESSION_DRIVER=database`.

### 26.4. Recuperación de Contraseñas
Desde «¿Olvidaste tu contraseña?» en el inicio de sesión, el usuario elige uno de cuatro métodos. Todos terminan en el mismo formulario, protegido por el token de un solo uso del *password broker* de Laravel:

| Método | Flujo | Proveedor |
| :--- | :--- | :--- |
| **Correo electrónico** | Enlace para crear la contraseña nueva; vence en 60 minutos y sirve una sola vez. | Brevo SMTP |
| **SMS** | Código de 6 dígitos al celular registrado; vence en 10 minutos y admite 5 intentos. | Brevo (API de SMS transaccional) |
| **Llamada telefónica** | Una llamada dicta el código de 6 dígitos dos veces, dígito por dígito; mismas reglas que el SMS. | Twilio Voice |
| **Pregunta secreta** | Responder la pregunta elegida en el primer acceso (sin importar mayúsculas, acentos ni espacios); 5 errores la bloquean 15 minutos. | — |

- **Sin enumeración de cuentas:** el correo, el SMS y la llamada responden igual exista o no la cuenta.
- **Cuentas desactivadas:** no se pueden recuperar.
- **Límites:** 10 solicitudes por minuto por IP, además de los intentos por cuenta.
- **Al restablecer:** se cierran todas las sesiones de la cuenta.
- **Pregunta secreta:** solo se configura en el primer acceso o cuando el administrador la reactiva desde *Editar usuario*; el usuario no puede verla ni cambiarla después.
- **Modo simulado:** con `SEIBI_SMS_DRIVER=log` y `SEIBI_VOICE_DRIVER=log` (valores por defecto) el SMS y la llamada se escriben en `storage/logs/laravel.log` sin costo; en producción se usan `brevo` y `twilio`.

---

## 27. Rutas Seguras y Control de Acceso

### 27.1. Capas de Protección
Todas las rutas internas pasan por una cadena de middleware definida en `routes/web.php` y `bootstrap/app.php`:

| Middleware | Función |
| :--- | :--- |
| `auth` | Exige sesión iniciada; sin sesión redirige al inicio de sesión. |
| `active` | Expulsa a las cuentas desactivadas aunque tengan una sesión abierta. |
| `security.question` | Mientras el usuario no tenga pregunta secreta, lo lleva a configurarla antes de usar el sistema. |
| `role:...` | Permite la ruta solo a los roles indicados; si no, responde 403. |
| `mechanic.assigned` | Un mecánico solo entra a las órdenes `{orden}` que tiene asignadas; si no, responde 404 para no revelar que la orden existe. |
| `portal.headers` | Cabeceras de seguridad del portal público (sin caché, sin indexación, sin marcos ni *Referer*). |
| `throttle:two-factor` / `throttle:password-recovery` | 10 peticiones por minuto por IP en la verificación en dos pasos y en la recuperación de contraseña. |
| `SetSecurityHeaders` (grupo `web`) | Cabeceras de seguridad en todas las páginas: CSP, `X-Frame-Options`, `nosniff`, `Referrer-Policy`, `Permissions-Policy` y HSTS en producción con HTTPS. |
| `throttle:portal-cotizaciones` / `throttle:portal-fotos` | Límite de peticiones por IP: 30 consultas por minuto y 6 envíos de decisión por minuto; las fotos tienen un límite propio de 120 por minuto. |

**Identificadores públicos en las URLs:** las rutas usan un ULID aleatorio por registro (por ejemplo `/ordenes/01jdq8z3m4x7k2p9v6t5r0wcyh`) en lugar del número consecutivo, para que no se pueda adivinar cuántos registros hay ni probar números vecinos. Lo implementa el trait `HasPublicUlid` (basado en `HasUlids` de Laravel) sobre la columna `ulid`; la llave primaria numérica y las relaciones no cambian, y un valor que no es un ULID válido responde 404 sin consultar la base de datos.

Además, cada controlador vuelve a comprobar la pertenencia (por ejemplo, que la cotización sea de la orden indicada y que la evidencia sea de esa orden) para impedir el acceso cambiando identificadores en la URL.

### 27.2. Matriz de Permisos por Rol
| Módulo | Administrador | Recepcionista | Mecánico |
| :--- | :---: | :---: | :---: |
| Clientes y vehículos | Consulta | Registra y edita | Sin acceso |
| Recepción (crear y corregir) | — | ✅ | — |
| Órdenes | Todas (consulta) | Todas (consulta) | Solo asignadas |
| Diagnóstico | Consulta | Consulta | Registra y edita |
| Cotizaciones y buscador | Consulta | Consulta | Crea, edita y envía |
| Seguimiento de reparación | Consulta | Consulta | Registra avances y etapas |
| Usuarios, sesiones de otros y fallas comunes | ✅ | — | — |
| Mis sesiones | ✅ | ✅ | ✅ |

### 27.3. Portal Público del Cliente
- Las rutas `/c/{token}` no reciben identificadores internos: todo se obtiene del acceso ligado al token.
- El token se valida por formato, hash, revocación, vigencia y relación entre acceso, cotización y orden.
- Las fotos se piden por una referencia aleatoria (UUID) y solo se entregan si pertenecen a una actualización publicada de esa misma cotización.
- La URL con el token nunca se guarda en la sesión como «página anterior».

---

## 28. Seguridad y Buenas Prácticas

Medidas aplicadas, relacionadas con el **OWASP Top 10 (2021)**:

| Riesgo OWASP | Medida en SEIBI |
| :--- | :--- |
| **A01 Control de acceso roto** | Middleware de rol y de mecánico asignado, comprobación de pertenencia en cada controlador, 404 ante recursos ajenos e identificadores públicos ULID en las URLs que impiden enumerar registros (Sección 27). |
| **A02 Fallas criptográficas** | Contraseñas, respuestas secretas y códigos de un solo uso con `bcrypt`; tokens del portal y de recuperación guardados como hash; huella SHA-256 del contenido de la cotización. |
| **A03 Inyección** | Consultas con Eloquent y parámetros enlazados; Blade escapa toda salida; los textos dinámicos del navegador se insertan con `textContent`. |
| **A04 Diseño inseguro** | Decisiones del cliente de una sola vez, publicaciones del seguimiento no editables, versiones en lugar de ediciones y transacciones con bloqueo. |
| **A05 Configuración insegura** | Secretos solo en `.env` (excluido del repositorio); cookies `HttpOnly`/`SameSite`; `SESSION_SECURE_COOKIE` en producción; proxies de confianza limitados a la misma máquina; cabeceras CSP, `X-Frame-Options`, `nosniff`, `Permissions-Policy` y HSTS en todas las páginas. |
| **A07 Fallas de identificación** | Política única de contraseñas (12 caracteres con mayúsculas, minúsculas, números y símbolos), verificación en dos pasos, límite de intentos (inicio de sesión, códigos y pregunta secreta), regeneración de sesión, cierre de sesiones al cambiar la contraseña, respuestas que no revelan qué cuentas existen y cuentas desactivables. |
| **A08 Integridad de datos** | Archivos con nombre UUID generado por el servidor, validación de tipo MIME y tamaño (5 MB) y rechazo de rutas con `..`. |
| **A09 Registro y monitoreo** | Bitácora de eventos de la cotización, historial de estados de la orden y registro de fallos de envío de correo, sin guardar credenciales ni tokens. |
| **A10 SSRF** | Las URLs externas (comercio e imagen) se aceptan solo con esquema `http`/`https` y no se descargan desde el servidor. |

**Validación y saneamiento de entradas:**
- Toda escritura pasa por reglas del servidor (`FormRequest` o `validate()`); el navegador solo adelanta la ayuda visual.
- Asignación masiva cerrada: cada modelo declara `$fillable` y los controladores guardan solo `$request->validated()`.
- Los textos se recortan y normalizan antes de guardarse (teléfonos, correos en minúsculas, respuestas secretas sin acentos ni espacios), y los números y montos se validan con expresiones regulares y rangos.
- Única consulta SQL escrita a mano: `Cliente::buscar()`, con el valor enlazado como parámetro (`whereRaw(..., [$valor])`).
- Las contraseñas y respuestas secretas nunca se devuelven al formulario (`dontFlash` en `bootstrap/app.php`).

**Variables de entorno:** las credenciales (base de datos, SerpApi, Brevo, Twilio, `APP_KEY`) solo existen en `.env`, que está en `.gitignore`. El código las lee mediante `config()`, nunca con `env()` fuera de `config/`, para que funcione la caché de configuración. En el servidor, `.env` vive en `shared/` con permisos `640` y cada versión lo enlaza (Sección 31.7).

**Otras prácticas:**
- Protección CSRF en todos los formularios y peticiones `fetch`.
- Almacenamiento privado de evidencias fuera de `public/`, servido solo por controladores que validan el acceso.
- Política *no-referrer* en el portal para que el token no llegue a sitios externos.

> [!NOTE]
> **Producción:** además de las cabeceras, activar `SESSION_ENCRYPT=true` para cifrar el contenido de las sesiones guardadas en la base de datos (ver [Sección 31.7](#317-despliegue-a-producción-vps-hetzner)).

---

## 29. Control de Versiones y Políticas de Pull Request

### 29.1. Historial de Integración
El desarrollo siguió GitHub Flow ([Sección 16](#16-flujo-de-trabajo-con-github-flow)) con ramas `feature/` y Pull Requests hacia `main`:

| PR | Rama | Contenido | Fecha |
| :---: | :--- | :--- | :---: |
| #1 | `feature/cotizaciones-buscador-refacciones` | Cotizaciones, buscador de refacciones y gestión de usuarios. | 16/11/2026 |
| #2 | `feature/cotizaciones-autorizacion-seguimiento` | Envío, autorización y seguimiento de cotizaciones. | 20/11/2026 |
| #3 | `feature/cotizaciones-mejoras-mecanico` | Diagnóstico previo, buscador y cantidades enteras. | 23/11/2026 |
| #4 | `feature/pulido-modulos` | Mejoras de clientes, vehículos y recepción. | 23/11/2026 |
| — | `feature/pruebas-funciones-faltantes` | Roles (mecánico asignado, fallas comunes, fotos descritas, conceptos por tipo) y kilometraje máximo. | En curso |

Las ramas integradas se eliminaron del repositorio local y de GitHub.

### 29.2. Ajustes a la Política de Combinación
- **Qué cambió:** la [Sección 16.5](#165-política-de-combinación-de-ramas) establece *Squash and merge*, pero los PR #1 a #4 se integraron con *merge commit*. A partir de esta entrega se usará *Squash and merge* en todos los PR.
- **Por qué:** con *Squash and merge* cada funcionalidad queda en un solo commit dentro de `main`, como se definió en la Rúbrica 2.
- **Convención de commits:** los primeros commits («Primer Commit», «Correcciones del documento») no seguían Conventional Commits; desde la integración del código todos los commits usan `feat`, `fix`, `docs`, `refactor` o `test`.

### 29.3. Plantilla de Pull Request
Cada PR usará la siguiente plantilla, guardada en `.github/pull_request_template.md`:

```markdown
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

## Pendientes o riesgos conocidos
```

### 29.4. Checklist de Revisión
Antes de aprobar un PR se verifica:
1. El PR resuelve un solo cambio y su rama parte de `main` actualizado.
2. Las diferencias no incluyen archivos ajenos al cambio ni secretos.
3. Las pruebas automatizadas pasan y hay pruebas nuevas para el comportamiento nuevo.
4. Las rutas nuevas aplican autenticación, rol y pertenencia.
5. El README se actualizó si cambió la instalación, la configuración o el comportamiento.

### 29.5. Protección de la Rama `main`
Reglas por configurar en GitHub (*Settings → Branches → Branch protection rules*) para `main`:
- **Require a pull request before merging**, con **1 aprobación obligatoria**.
- **Require conversation resolution before merging**.
- **Block force pushes** y **restrict deletions**.
- **Squash merging** como única opción de combinación (*Settings → General → Pull Requests*).

> [!NOTE]
> **Qué cambió respecto a la Rúbrica 2:** la [Sección 17.2](#172-control-de-accesos-y-protección-de-ramas) no exigía aprobación por tratarse de un desarrollo individual. **Por qué:** la rúbrica de esta unidad pide aprobación obligatoria. Como GitHub no permite aprobar un PR propio, se debe agregar como colaborador a un revisor con permiso de escritura (un integrante del equipo o el profesor).

### 29.6. Resolución de Conflictos
1. Actualizar `main` local: `git checkout main && git pull --ff-only`.
2. En la rama del PR, integrar `main`: `git merge main` (o `git rebase main` si la rama no se ha compartido).
3. Resolver cada archivo en conflicto conservando ambos cambios cuando sean compatibles; ejecutar las pruebas.
4. Subir la rama; si se usó *rebase* sobre una rama ya publicada, usar `git push --force-with-lease`, nunca `--force`.
5. Registrar en la descripción del PR qué archivos tuvieron conflicto y cómo se resolvieron.

**Caso aplicado:** los cambios de cotizaciones y los de clientes y vehículos se desarrollaron mezclados en una sola rama. Se separaron en dos ramas (`feature/cotizaciones-autorizacion-seguimiento` y `feature/pulido-modulos`), dividiendo archivo por archivo los bloques de cada tema. Después, `feature/pulido-modulos` se rebasó sobre `main` actualizado; sus pruebas pasaron antes de integrarla en el PR #4.

---

## 30. Metodología y Análisis de Riesgos por Sprint

### 30.1. Organización de los Sprints
Se aplicó la metodología **Kanban iterativa** de la [Sección 9](#9-metodología-de-desarrollo-y-responsabilidades) en sprints de aproximadamente una semana. Los periodos corresponden a las fechas del historial del repositorio.

**Tablero y bitácora:** el trabajo se gestiona en Notion ([proyecto SEIBI](https://app.notion.com/p/4148d715702381a38b01caf59a7a8f59)), con el tablero Kanban *SEIBI — Tablero de desarrollo* (tarjetas `SEIBI-n` con sprint, prioridad, PR y nivel de verificación), la bitácora semanal y la matriz de riesgos. Reglas del tablero:
- Límite de trabajo en curso (WIP) de **2 tarjetas**, por tratarse de una sola persona.
- Una tarjeta pasa a *Hecho* solo con evidencia de verificación: prueba automatizada, PR integrado o comprobación en producción.
- Cada defecto encontrado se registra como tarjeta propia, ligada a la prueba que lo cubre.
- Cada semana se agrega una entrada a la bitácora con lo logrado, los problemas y los siguientes pasos.

| Sprint | Periodo | Objetivo | Resultado (evidencia) |
| :---: | :--- | :--- | :--- |
| **1** | 13 – 20 oct 2026 | Requisitos, modelo de datos, wireframes y documentación (Rúbricas 1 y 2). | README, diagramas y Figma (commits `docs:`). |
| **2** | 21 oct – 2 nov 2026 | Autenticación, roles, clientes y vehículos. | Pruebas de acceso por roles (`test:` del 2 nov). |
| **3** | 3 – 9 nov 2026 | Órdenes, cotizaciones y buscador de refacciones. | Commit `feat(cotizaciones)` del 9 nov. |
| **4** | 10 – 16 nov 2026 | Gestión de usuarios, consolidación y primera integración. | PR #1. |
| **5** | 17 – 20 nov 2026 | Envío por correo, autorización del cliente y seguimiento de reparación. | PR #2. |
| **6** | 21 – 23 nov 2026 | Mejoras del mecánico, pulido de módulos y cambios de roles. | PR #3, PR #4 y rama `feature/pruebas-funciones-faltantes`. |
| **7** | 24 – 30 nov 2026 | MFA, recuperación por cuatro métodos, multisesiones, ULID en las URLs, pruebas de seguridad, CI/CD y despliegue en producción. | SEIBI-45, 46 y 47; PR #5 y #6; etiqueta `v1.0.0`; sistema en `https://seibi.sbs`. |
| **8** | 1 – 7 dic 2026 | Calidad del código y de la experiencia: Form Requests, mensajes en español, páginas de error, módulos JavaScript, política de contraseñas y documentación de la Rúbrica 3. | Rama `feature/rubrica3-calidad` y su PR. |

### 30.2. Roles y Ceremonias
| Rol | Responsabilidad |
| :--- | :--- |
| **Responsable del producto** | Prioriza el tablero según el MVP y valida cada incremento. |
| **Facilitador** | Cuida el límite de trabajo en curso (WIP) y elimina bloqueos. |
| **Desarrollo y pruebas** | Implementa, prueba y documenta. |

Por tratarse de un desarrollo individual ([Sección 9.3](#93-responsabilidades-del-equipo)), los tres roles los asume la misma persona.

| Ceremonia | Momento | Resultado |
| :--- | :--- | :--- |
| **Planeación del sprint** | Inicio de semana | Tareas seleccionadas en el tablero. |
| **Revisión diaria del tablero** | Cada día de trabajo | Tarjetas movidas entre `Pendiente`, `En Proceso`, `En Revisión / Pruebas` y `Terminado`. |
| **Revisión del incremento** | Fin del sprint | PR integrado y demostración funcional. |
| **Retrospectiva** | Fin del sprint | Problemas, soluciones y acciones (Sección 30.5) y riesgos actualizados (Sección 30.4), registrados en la bitácora semanal de Notion. |

### 30.3. Definición de Terminado (DoD)
Una tarea se considera **Terminada** cuando:
1. Cumple su criterio de terminado ([Sección 10.1](#101-lista-de-tareas)).
2. Tiene pruebas automatizadas del comportamiento nuevo y toda la suite pasa.
3. Valida datos en el servidor y protege sus rutas por rol.
4. Funciona en escritorio y en celular.
5. Está integrada a `main` mediante un PR revisado.
6. Está documentada en el README cuando cambia el alcance, la base de datos o la configuración.

### 30.4. Análisis de Riesgos por Sprint
La [matriz de la Sección 8.1](#81-matriz-de-riesgos) se actualizó al cierre de cada sprint con los riesgos reales que surgieron:

| Sprint | Riesgo | Prob. | Impacto | Mitigación aplicada | Estado |
| :---: | :--- | :---: | :---: | :--- | :---: |
| **1** | R-01: La API no ofrece resultados suficientes. | Alta | Alto | Prueba real con SerpApi (Google Shopping, México) y captura manual como alternativa. | ✅ Mitigado |
| **2** | Un rol accede a funciones que no le corresponden. | Media | Alto | Middleware de rol y pruebas automatizadas de acceso por rol. | ✅ Mitigado |
| **3** | Resultados no automotrices o piezas incompatibles (R-03). | Alta | Alto | Clasificador de relevancia automotriz y advertencia de compatibilidad no confirmada. | ✅ Mitigado |
| **3** | Agotar las consultas del plan de SerpApi. | Media | Medio | Caché de búsquedas (360 min) y comando `seibi:serpapi:uso`. | ✅ Mitigado |
| **4** | Errores de cálculo o ediciones simultáneas (R-04). | Media | Alto | Cálculo en centésimas enteras y campo `revision` que rechaza formularios desactualizados. | ✅ Mitigado |
| **5** | Los correos no llegan porque el dominio no tiene SPF y DKIM. | Alta | Alto | `MailDeliveryGuard` con modo simulado y modo de prueba local hacia un solo destinatario. | ⚠️ Controlado |
| **5** | Un cliente accede a otra orden o el contenido cambia tras el envío (R-05). | Media | Alto | Token con hash, un enlace por cotización y huella de integridad. | ✅ Mitigado |
| **5** | La URL del túnel de pruebas cambia en cada reinicio y rompe los enlaces. | Alta | Medio | Actualizar `APP_URL` en cada arranque; en producción, dominio fijo con HTTPS. | ⚠️ Controlado |
| **6** | Un mecánico ve vehículos que no le asignaron. | Media | Alto | Middleware `mechanic.assigned` y pruebas de visibilidad. | ✅ Mitigado |
| **6** | Cambios no relacionados mezclados en una rama. | Media | Medio | Separación en ramas y PR por tema (Sección 29.6). | ✅ Mitigado |
| **6** | Valores fuera de rango provocan errores de base de datos. | Media | Medio | Validación de máximos (kilometraje ≤ 2,000,000 km). | ✅ Mitigado |
| **6** | R-06: El tiempo no alcanza para MFA, multisesiones y recuperación de contraseñas. | Alta | Alto | Diseño documentado (Sección 26) y priorización en el Sprint 7, donde se implementaron los tres (SEIBI-45, 46 y 47). | ✅ Mitigado (S7) |
| **7** | Un despliegue defectuoso deja el sistema caído. | Media | Alto | Versiones atómicas en `releases/`, verificación de `/up` y reversión automática a la versión anterior (Sección 31.7). | ✅ Mitigado |
| **7** | Exponer secretos del servidor en el repositorio o en el *pipeline*. | Baja | Alto | `.env` compartido fuera del repositorio con permisos `640` y secretos en el *environment* de GitHub Actions. | ✅ Mitigado |
| **7** | Pérdida de datos por falla del servidor. | Baja | Alto | Respaldo diario de la base de datos con `cron`; falta activar los respaldos del proveedor (Hetzner). | ⚠️ Controlado |
| **7** | Costo de SMS y llamadas reales. | Media | Medio | Modo simulado por defecto (`log`) y proveedores reales solo en producción. | ⚠️ Controlado |
| **7** | La protección de `main` exige un segundo revisor que no existe. | Alta | Medio | Autorrevisión con la plantilla y la lista de verificación de las Secciones 29.3 y 29.4; se agregará un revisor con permiso de escritura (Sección 29.5). | ⚠️ Controlado |
| **8** | GitHub Actions bloqueado por facturación (SEIBI-58). | Media | Medio | Ejecutar la suite y `pint` localmente antes de cada PR; desplegar con los mismos scripts de `deploy/`. | ⏳ Abierto |
| **8** | No hay monitoreo externo de disponibilidad en `/up` (DEF-22). | Media | Medio | Revisión manual de `/up` y de los registros; se planea un monitor externo gratuito. | ⏳ Abierto |
| **8** | La refactorización (Form Requests y módulos JavaScript) cambia el comportamiento. | Media | Alto | Suite completa en verde antes y después, y pruebas nuevas del orden autorización → validación. | ✅ Mitigado |

### 30.5. Retrospectiva por Sprint
Resumen de las retrospectivas registradas en la bitácora de Notion (problemas encontrados, cómo se resolvieron y qué se cambió para el siguiente sprint):

| Sprint | Problemas | Soluciones | Acción para el siguiente sprint |
| :---: | :--- | :--- | :--- |
| **1** | Incertidumbre sobre resultados de la API en México (R-01); Figma sin publicar. | Prueba real con SerpApi y captura manual como alternativa; Figma publicado el 20 oct. | Validar cada integración externa con una prueba real antes de diseñar sobre ella. |
| **2** | Riesgo de que un rol entre a funciones ajenas; borrar clientes o vehículos rompía el historial. | Middleware de rol y de cuenta activa con pruebas; se eliminó el borrado. | Toda ruta nueva nace con su prueba de acceso por rol. |
| **3** | Resultados no automotrices (R-03), cuota de SerpApi y 9 defectos. | Clasificador de relevancia, caché de 360 min, comando de uso; defectos registrados como SEIBI-11 a 19. | Registrar cada defecto como tarjeta ligada a su prueba. |
| **4** | Falta de evidencia de avance; URL e imagen mezcladas; ediciones simultáneas (R-04). | Tarjetas ligadas a pruebas, campos separados, campo `revision` e importes en centésimas (PR #1). | Integrar a `main` mediante PR al cerrar cada sprint. |
| **5** | Dominio sin SPF/DKIM; URL del túnel cambiante; error MySQL 1059; barra de progreso. | `MailDeliveryGuard`, actualización de `APP_URL`, índice renombrado y *build* de npm (PR #2). | Documentar la configuración local en el README. |
| **6** | Error 1264 en kilometraje; ramas con cambios mezclados; 404 en pruebas; R-06. | Tope de 2,000,000 km, una rama por tema, estado `assignedTo()` y diseño en la Sección 26 (PR #4). | Priorizar MFA, recuperación y multisesiones. |
| **7** | Desfase de 6 h (UTC); borradores duplicados; fotos de más de 2 MB; sesiones abiertas tras recuperar; caída del VPS; falta de `opcache`. | Sesión MySQL en UTC; reutilizar el borrador vacío; reducción de fotos en el navegador; cierre de sesiones al cambiar la contraseña; versiones atómicas con reversión. | Mejorar calidad interna y mensajes de error antes de entregar. |
| **8** | Validaciones repetidas en controladores; mensajes en inglés; JavaScript en línea en las vistas; política de contraseñas distinta entre consola y panel. | Form Requests, traducción `lang/es`, páginas de error propias, módulos `resources/js` con `requestJson` y `Password::defaults()` único. | Activar monitor externo de `/up`, respaldos de Hetzner y reactivar GitHub Actions. |

---

## 31. Guía Técnica de Instalación, Ejecución y Despliegue

### 31.1. Requisitos
| Herramienta | Versión |
| :--- | :--- |
| PHP | 8.3 o superior (desarrollado con 8.4) |
| Composer | 2.x |
| Node.js y npm | 20.19 o superior, o 22.12 o superior (requisito de Vite) |
| MySQL | 8.x |
| Laravel | 13.x (se instala con Composer) |

### 31.2. Instalación
```bash
git clone https://github.com/Abramcito-A/seibi_taller_mecanico.git
cd seibi_taller_mecanico
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configura la base de datos MySQL en `.env` (el ejemplo trae `sqlite`; cámbialo):

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=seibi_db
DB_USERNAME=root
DB_PASSWORD=
```

Crea las tablas, los roles y la primera cuenta:

```bash
php artisan migrate
php artisan db:seed --class=RoleSeeder
php artisan seibi:user:create
npm run build
```

### 31.3. Variables de Entorno
| Variable | Uso |
| :--- | :--- |
| `APP_URL` | URL pública con la que se construyen los enlaces del correo. |
| `DB_*` | Conexión a MySQL. |
| `SERPAPI_API_KEY` | Clave del buscador de autopartes (solo en el servidor). |
| `SERPAPI_LOCATION`, `SERPAPI_SEARCH_CACHE_MINUTES`, `SERPAPI_DETAILS_CACHE_MINUTES` | Ubicación de búsqueda y minutos de caché. |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` | Envío de correo (Brevo SMTP). Con `MAIL_MAILER=log` los correos solo se escriben en el log. |
| `SEIBI_WORKSHOP_NAME` | Nombre del taller en el portal y en el correo. |
| `SEIBI_QUOTATION_LINK_TTL_DAYS` | Días de vigencia del enlace para decidir (7). |
| `SEIBI_TRACKING_LINK_DAYS_AFTER_CLOSE` | Días de consulta del seguimiento tras cerrar la orden (30). |
| `SEIBI_MAIL_REPLY_TO`, `SEIBI_MAIL_DOMAIN_VERIFIED` | Respuesta del correo y constancia de SPF y DKIM verificados. |
| `SEIBI_ALLOW_UNVERIFIED_SENDER_FOR_LOCAL`, `SEIBI_TEST_RECIPIENT` | Modo de prueba local: envío real solo a un destinatario de prueba. |
| `SESSION_SECURE_COOKIE` | `true` en producción con HTTPS. |
| `SESSION_ENCRYPT` | `true` en producción: cifra el contenido de las sesiones. |
| `SEIBI_MFA_ENABLED` | Verificación en dos pasos al iniciar sesión (`true` por defecto). |
| `SEIBI_SMS_DRIVER`, `BREVO_API_KEY`, `BREVO_SMS_SENDER` | SMS del MFA y de la recuperación: `log` (simulado) o `brevo` (real, requiere créditos). |
| `SEIBI_VOICE_DRIVER`, `TWILIO_ACCOUNT_SID`, `TWILIO_AUTH_TOKEN`, `TWILIO_FROM` | Llamada de recuperación: `log` (simulada) o `twilio` (real, con un número de Twilio con voz). |

> [!CAUTION]
> El archivo `.env` nunca se sube al repositorio; `.env.example` solo contiene valores de ejemplo.

### 31.4. Ejecución Local y Pruebas en Celular
```bash
composer run dev      # servidor de Laravel, cola y Vite en paralelo (php artisan dev)
# o, por separado:
php artisan serve
npm run dev
```

Para abrir el sistema y el enlace del cliente desde un celular, se usa un túnel HTTPS temporal:

```bash
cloudflared tunnel --url http://localhost:8000
```

Copia la URL `https://...trycloudflare.com` que muestra el comando en `APP_URL` y ejecuta `php artisan config:clear`. La URL cambia cada vez que se reinicia el túnel.

### 31.5. Pruebas Automatizadas
Las pruebas usan Pest y una base de datos MySQL separada (`seibi_db_test`, definida en `phpunit.xml`). Créala una sola vez antes de la primera ejecución; las migraciones se aplican solas en cada prueba (`RefreshDatabase`):

```sql
CREATE DATABASE seibi_db_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

> [!NOTE]
> `phpunit.xml` fija el usuario `root` y la base `seibi_db_test`; la contraseña la toma de `DB_PASSWORD` en tu `.env` (vacía en XAMPP o Laragon). Si tu MySQL usa otro usuario, exporta `DB_USERNAME` antes de ejecutar las pruebas: las variables ya definidas en el entorno tienen prioridad sobre las de `phpunit.xml`.

```bash
php artisan test --compact               # suite completa
php artisan test --compact tests/Unit    # solo unitarias (sin base de datos)
```

**Pruebas unitarias** (`tests/Unit`), reglas de negocio aisladas y sin base de datos:

| Archivo | Cubre |
| :--- | :--- |
| `Models/DetalleCotizacionTest` | Importes en centavos con redondeo *half-up*, URLs seguras y saneamiento de datos del proveedor. |
| `Models/CotizacionTest` | Estados de la cotización, decisión del cliente, vencimiento y zona horaria. |
| `Models/TrabajoReparacionTest` | Transiciones permitidas entre estados de un trabajo de reparación. |
| `Models/AccesoClienteTest` | Formato, hash y vencimiento del token del enlace privado. |
| `Models/OrdenServicioTest` / `Models/ActualizacionReparacionTest` | Estados de la orden, mecánico asignado y publicación de avances. |
| `Services/PartSearch/*` | Clasificación automotriz, compatibilidad vehicular y normalización de ofertas de SerpApi. |
| `Services/Mail/MailDeliveryGuardTest` | Modos de envío de correo (real, simulado, prueba local y bloqueado). |

**Pruebas de funcionalidad** (`tests/Feature`), flujos completos por HTTP:

| Archivo | Cubre |
| :--- | :--- |
| `AuthenticationTest` | Inicio y cierre de sesión, cuentas inactivas y límite de intentos. |
| `TwoFactorAuthenticationTest` | Verificación en dos pasos: código por correo y SMS, intentos, vencimiento y cuenta desactivada a mitad del proceso. |
| `PasswordRecoveryTest` | Recuperación por correo, SMS, llamada y pregunta secreta; respuestas genéricas, límites y proveedores Brevo y Twilio. |
| `UserManagementTest` | Alta de usuarios con celular, primer acceso con pregunta secreta y reactivación por el administrador. |
| `UserSessionTest` | Mis sesiones, cierre remoto y cierre automático al cambiar la contraseña o desactivar la cuenta. |
| `SecurityHeadersTest` | Cabeceras de seguridad del panel y del portal, y HSTS en producción. |
| `FlujoCompletoTest` | Caso de uso principal de punta a punta: recepción, diagnóstico, cotización, autorización del cliente en el portal, reparación y vehículo listo. |
| `SecurityInjectionTest` | XSS guardado en el panel y en el portal, inyección SQL en buscadores, login y rutas, y CSRF. |
| `PublicRouteKeysTest` | URLs con ULID, 404 para el número anterior y para ULID inexistentes, y búsqueda de clientes sin exponer el número. |
| `ErrorResponsesTest` | Mensajes de validación en español, respuestas JSON 401 y 404 sin detalles internos y páginas de error propias. |
| `HealthCheckTest` | `/up` responde 200 con la base de datos disponible y 500, sin mostrar el error, cuando no responde. |
| `SecurityAuditLogTest` | Bitácora de seguridad: contraseñas rechazadas, accesos completados y códigos rechazados, sin datos sensibles. |
| `RoleAccessTest` | Permisos por rol y navegación. |
| `ClienteTest` / `VehiculoTest` | Registro, búsqueda, validaciones y kilometraje máximo. |
| `OrdenServicioTest` | Recepción, fotos descritas, mecánico asignado, visibilidad del mecánico y diagnóstico. |
| `CotizacionTest` | Cálculo, conceptos por tipo, diagnóstico previo y edición de borradores. |
| `PartSearchTest` | Buscador, normalización de ofertas y agregado a la cotización. |
| `FallaComunTest` | Catálogo de fallas comunes. |

**Estado actual:** 498 pruebas (187 unitarias y 311 de funcionalidad) y 1,696 verificaciones, todas aprobadas. El detalle de cada archivo, las convenciones y los pendientes están en [`PRUEBAS.md`](PRUEBAS.md). El manual de operación por rol está en [`MANUAL_USUARIO.md`](MANUAL_USUARIO.md).

### 31.6. Comandos de Mantenimiento y Tareas Programadas
| Comando | Función |
| :--- | :--- |
| `php artisan seibi:user:create [--inactive]` | Crea una cuenta interna. |
| `php artisan seibi:cotizaciones:vencer` | Vence las cotizaciones sin respuesta; se programa cada hora. |
| `php artisan seibi:cotizaciones:recuperar-enlaces` | Recupera enlaces directos de compra cuando coinciden comercio y precio. |
| `php artisan seibi:serpapi:uso [--dias=7]` | Muestra el consumo de SerpApi. |

En el servidor, el programador de tareas requiere una entrada de cron:

```bash
* * * * * cd /var/www/seibi/current && php artisan schedule:run >> /dev/null 2>&1
```

### 31.7. Despliegue a Producción (VPS Hetzner)

**Infraestructura:** un VPS de Hetzner Cloud en Hillsboro, EE. UU. (3 vCPU, 4 GB de RAM y 75 GB de disco, con Ubuntu 26.04) que contiene Nginx, PHP 8.5-FPM, MySQL 8.4 y HTTPS con Let's Encrypt. La CI prueba en PHP 8.4 (desarrollo local) y 8.5 (servidor). Todo lo del servidor está versionado en `deploy/`:

| Archivo | Función |
| :--- | :--- |
| `deploy/provision.sh` | Aprovisionamiento inicial (una vez, como root): paquetes, swap, usuario `deploy`, MySQL, `.env` con secretos aleatorios, PHP-FPM, Nginx, firewall, fail2ban, HTTPS, SSH solo con llave y cron. |
| `deploy/nginx/seibi.conf` | Sitio de Nginx: raíz en la versión activa, caché de `/build`, bloqueo de archivos ocultos y de PHP fuera de `index.php`. |
| `deploy/php/99-seibi.ini`, `deploy/php/seibi-pool.conf` | Límites de subida, OPcache y pool de PHP-FPM que corre como `deploy`. |
| `deploy/env.production.example` | Plantilla del `.env` de producción (`APP_DEBUG=false`, sesión cifrada y segura, MFA activo, registros diarios). |
| `deploy/scripts/activate-release.sh` | Activa una versión: enlaza `.env` y `storage`, migra, genera cachés, cambia de versión de forma atómica, recarga PHP-FPM y comprueba `/up`; si falla, regresa a la anterior. |
| `deploy/scripts/rollback.sh` | Regresa manualmente a la versión anterior o a una concreta. |

**Estructura en el servidor:**
```text
/var/www/seibi/
├── current -> releases/20261130120000-v1.0.0   (versión activa; Nginx apunta aquí)
├── releases/                                    (últimas 5 versiones)
└── shared/
    ├── .env                                     (secretos; nunca en el repositorio)
    └── storage/                                 (fotos, registros y sesiones; se conservan entre versiones)
```

**Aprovisionamiento (una vez):**
```bash
# Desde la PC, con la llave SSH registrada en Hetzner al crear el VPS:
scp -r deploy root@IP_DEL_VPS:/root/seibi-deploy
ssh root@IP_DEL_VPS 'DOMAIN=seibi.ejemplo.com CERTBOT_EMAIL=admin@ejemplo.com \
    DEPLOY_PUBLIC_KEY="ssh-ed25519 AAAA... github-actions" bash /root/seibi-deploy/provision.sh'
```
Después se completan en `/var/www/seibi/shared/.env` los datos de correo (Brevo), SerpApi y, si se usan, SMS y llamadas. Sin dominio propio se puede usar `IP-CON-GUIONES.sslip.io` como `DOMAIN` (por ejemplo `5-75-1-20.sslip.io`).

### 31.8. Integración y Despliegue Continuos (GitHub Actions)
```mermaid
flowchart LR
    PR[Pull Request] --> CI[CI: Pint + build + 498 pruebas en MySQL]
    CI -->|aprobado y combinado| MAIN[main]
    MAIN --> TAG[Tag vX.Y.Z]
    TAG --> CI2[CI completa]
    CI2 --> PKG[Paquete: vendor sin dev + build de Vite]
    PKG -->|SSH como deploy| ACT[activate-release.sh]
    ACT -->|/up responde| OK[Versión activa]
    ACT -->|/up falla| RB[Regresa a la versión anterior]
```

| Workflow | Cuándo corre | Qué hace |
| :--- | :--- | :--- |
| `.github/workflows/ci.yml` | Cada Pull Request y cada cambio a `main`. | Instala dependencias, revisa el formato con Pint, compila el frontend y ejecuta todas las pruebas contra MySQL 8.4. |
| `.github/workflows/deploy.yml` | Al publicar un tag `vX.Y.Z` o manualmente desde *Actions*. | Corre la CI; si pasa, arma el paquete, lo sube por SSH y lo activa en el VPS. |

**Pipeline local equivalente:** `composer ci` ejecuta los mismos pasos que `ci.yml` (Pint en modo verificación, compilación de Vite y la suite completa contra MySQL). Sirve para validar un PR cuando GitHub Actions no está disponible; la salida termina con el resumen `"result":"passed"` y el número de pruebas.

**Configuración en GitHub** (*Settings → Environments → production*): secretos `DEPLOY_HOST`, `DEPLOY_SSH_KEY` (llave privada exclusiva de despliegue; su pública va en `DEPLOY_PUBLIC_KEY` del aprovisionamiento) y `DEPLOY_KNOWN_HOSTS` (`ssh-keyscan -t ed25519 IP_DEL_VPS`), y la variable `APP_URL`. En *Branches* se exige que la CI pase antes de combinar a `main`.

### 31.9. Proceso de Liberación (Release)
**Versionado:** semántico (`MAYOR.MENOR.PARCHE`), con los cambios de cada versión en [`CHANGELOG.md`](CHANGELOG.md).

**Checklist de release:**
1. Todos los PR de la versión están combinados en `main` y la CI está en verde.
2. Mover lo de «Sin publicar» del `CHANGELOG.md` a la versión nueva con su fecha (PR `docs: preparar vX.Y.Z`).
3. Revisar si hay migraciones y confirmar que son compatibles con la versión anterior (solo agregan columnas o tablas).
4. Si cambió la configuración, actualizar `/var/www/seibi/shared/.env` **antes** de publicar.
5. Crear y subir el tag: `git tag -a vX.Y.Z -m "SEIBI vX.Y.Z" && git push origin vX.Y.Z`.
6. Seguir el workflow *Deploy* en GitHub Actions y, al terminar, crear el *Release* en GitHub con las notas del `CHANGELOG.md`.
7. Verificación manual: iniciar sesión con MFA, abrir una orden y consultar un enlace del portal.

**Despliegue manual (si GitHub Actions no está disponible):** son los mismos pasos de `deploy.yml`, ejecutados desde una terminal con la llave de despliegue:

```bash
git checkout vX.Y.Z
composer install --no-dev --optimize-autoloader && npm ci && npm run build
RELEASE="$(date -u +%Y%m%d%H%M%S)-vX.Y.Z"
tar --exclude=./.git --exclude=./.github --exclude=./node_modules --exclude=./tests     --exclude=./storage --exclude=./.env --exclude='./*.xlsx' -czf "/tmp/$RELEASE.tgz" .
scp "/tmp/$RELEASE.tgz" deploy@IP_DEL_VPS:/var/www/seibi/releases/
ssh deploy@IP_DEL_VPS "cd /var/www/seibi/releases && mkdir $RELEASE && tar -xzf $RELEASE.tgz -C $RELEASE && rm $RELEASE.tgz     && bash $RELEASE/deploy/scripts/activate-release.sh /var/www/seibi/releases/$RELEASE"
composer install   # restaura las dependencias de desarrollo en el equipo local
```

**Estrategia de despliegue:** versiones inmutables en `releases/` y cambio atómico del enlace `current`, sin interrupción del servicio. Las migraciones corren antes del cambio y deben ser compatibles hacia atrás.

**Plan de rollback:**
- **Automático:** si `/up` no responde tras activar la versión, `activate-release.sh` regresa a la anterior y el workflow falla.
- **Manual:** `ssh deploy@IP_DEL_VPS 'bash /var/www/seibi/current/deploy/scripts/rollback.sh'` (o con el nombre de una versión concreta).
- **Con migración incompatible:** primero `php artisan migrate:rollback --step=1` desde la versión nueva y después `rollback.sh`.
- **Datos:** activar los respaldos automáticos de Hetzner (+20 % del costo del VPS) y, antes de una versión con migraciones, ejecutar `mysqldump seibi > ~/respaldo-vX.Y.Z.sql`.

### 31.10. Monitoreo y Registros
| Fuente | Ubicación | Contenido |
| :--- | :--- | :--- |
| Registro de la aplicación | `shared/storage/logs/laravel-AAAA-MM-DD.log` (14 días) | Errores, excepciones y fallos de envío de correo, SMS o llamadas. |
| Bitácora de seguridad | `shared/storage/logs/security-AAAA-MM-DD.log` (90 días) | Inicios de sesión, contraseñas rechazadas, bloqueos, códigos de verificación rechazados, recuperaciones y cierres de sesión, con IP y navegador. Nunca contraseñas, códigos ni tokens. |
| Accesos web | `/var/log/nginx/seibi.access.log` y `seibi.error.log` | Peticiones HTTP, tiempos y errores del servidor web. |
| Salud | `https://DOMINIO/up` | Responde 200 si la aplicación arranca **y la base de datos responde** (*listener* de `DiagnosingHealth`); si no, 500 sin mostrar el error. Lo usan el despliegue (para regresar a la versión anterior) y el monitor externo. |
| Disponibilidad | Monitor externo gratuito (UptimeRobot o Better Stack) sobre `https://seibi.sbs/up` cada 5 minutos, con palabra clave «Application up» | Aviso por correo si el sistema o la base de datos dejan de responder. Alta: crear un monitor *Keyword* con esa URL y esa palabra. |
| Métricas del servidor | Consola de Hetzner Cloud | CPU, disco y red del VPS. |

Consulta rápida en el servidor: `tail -f /var/www/seibi/shared/storage/logs/security-$(date +%F).log`.

---

## 32. Estado de Cumplimiento y Pendientes

| Criterio | Estado | Sección |
| :--- | :---: | :---: |
| Alineación con alcance y MVP | ✅ Implementado y documentado | 20 |
| Fidelidad UI/UX | ✅ Pantallas implementadas según los wireframes (22.1); las pantallas nuevas y su justificación están en 22.2 | 22 |
| Frontend, Backend e Integración | ✅ Implementado y documentado | 23 |
| Base de datos | ✅ Implementado y documentado | 25 |
| Control de versiones | ✅ Documentado; *Squash and merge* desde esta entrega | 29 |
| Políticas de Pull Request | ✅ Plantilla en `.github/pull_request_template.md`, checklist de revisión, reglas de protección de `main` (29.5) y resolución de conflictos (29.6) | 29 |
| Patrones de diseño | ✅ Implementado y documentado | 24 |
| Autenticación de usuario | ✅ Correo + contraseña + sesión + MFA (código por correo o SMS) | 26 |
| Manejo de multisesiones | ✅ Mis sesiones, cierre remoto y control del administrador | 26 |
| Recuperación de contraseñas | ✅ Correo + SMS + llamada telefónica + pregunta secreta | 26 |
| Rutas seguras | ✅ Implementado y documentado | 27 |
| Seguridad y buenas prácticas | ✅ OWASP Top 10, cabeceras de seguridad y límites de intentos | 28 |
| Metodología y riesgos por sprint | ✅ 8 sprints con roles, ceremonias, DoD, riesgos y retrospectivas; tablero Kanban y bitácora en Notion | 30 |
| Repositorio y README técnico | ✅ Documentado | 31 |

La evidencia de cada criterio y cómo comprobarla están en [RUBRICAS.md](RUBRICAS.md).

El estado de la Rúbrica 4 está en la [Sección 36](#36-estado-de-cumplimiento-de-la-rúbrica-4).

---

<a id="rubrica-4"></a>
# Rúbrica 4

> [!NOTE]
> **Pruebas, liberación y producción.** SEIBI está en producción en **https://seibi.sbs**. Esta sección reúne la evidencia de cada criterio de la Unidad 4; el detalle está en los documentos enlazados.

## 33. Pruebas: Plan, Casos, Seguridad y Defectos

| Documento | Contenido |
| :--- | :--- |
| [`PRUEBAS.md`](PRUEBAS.md) | **Plan de pruebas:** objetivos, alcance, estrategia, ambientes, herramientas, responsables, criterios de entrada, aceptación y salida, pruebas unitarias, de integración, E2E y de seguridad, y verificación de las pruebas. |
| [`PRUEBAS_UNITARIAS.md`](PRUEBAS_UNITARIAS.md) | **Pruebas unitarias:** resultados por archivo (187 pruebas, 219 verificaciones), 70 comportamientos con ID, datos probados y resultado esperado, verificación por mutación y cobertura. |
| [`CASOS_DE_PRUEBA.md`](CASOS_DE_PRUEBA.md) | **37 casos de prueba** con ID, descripción, precondiciones, pasos, resultado esperado, resultado obtenido, estado y prueba automatizada relacionada. |
| [`REGISTRO_DE_DEFECTOS.md`](REGISTRO_DE_DEFECTOS.md) | **31 defectos** con severidad, pasos para reproducir, causa, estado y resolución (27 corregidos o resueltos y 4 mejoras abiertas, ninguna de severidad Alta). |

| Tipo de prueba | Evidencia |
| :--- | :--- |
| **Unitarias** | 187 pruebas en `tests/Unit` (modelos y servicios, sin base de datos). Cobertura medida con PCOV en la CI: artefacto «reporte-de-cobertura». |
| **Integración** | 311 pruebas en `tests/Feature` que atraviesan rutas, middleware, validación, servicios y MySQL real. |
| **Funcionales / E2E** | `FlujoCompletoTest` (caso de uso principal completo, tres roles y portal del cliente) y la simulación manual en navegador real, en escritorio y celular ([PRUEBAS.md §10](PRUEBAS.md#10-pruebas-de-integración-y-funcionales-e2e)). |
| **Seguridad** | Matriz OWASP en [PRUEBAS.md §11](PRUEBAS.md#11-pruebas-de-seguridad): autenticación, MFA, recuperación, autorización, sesiones, ULID, XSS, inyección SQL, CSRF, tokens, cabeceras y bitácora. |

## 34. Producción, Liberación y Monitoreo

| Criterio | Implementación | Sección |
| :--- | :--- | :---: |
| **Despliegue en producción** | VPS de Hetzner (Ubuntu 26.04, PHP 8.5, MySQL 8.4) en **https://seibi.sbs**, con certificado de Let's Encrypt para el dominio y `www`, firewall, fail2ban, SSH solo con llave y respaldo diario de la base. | [31.7](#317-despliegue-a-producción-vps-hetzner) |
| **CI/CD** | GitHub Actions: CI (Pint, build y pruebas en PHP 8.4 y 8.5, con cobertura) en cada PR; despliegue por SSH al publicar un tag, con cambio atómico de versión, comprobación de `/up` y regreso automático si falla. | [31.8](#318-integración-y-despliegue-continuos-github-actions) |
| **Proceso de liberación** | Versionado semántico, [`CHANGELOG.md`](CHANGELOG.md), checklist de release, estrategia de despliegue y plan de rollback (automático y manual). | [31.9](#319-proceso-de-liberación-release) |
| **Monitoreo y logging** | Registro de la aplicación (14 días), bitácora de seguridad (90 días), registros de Nginx, salud en `/up` (incluye la base de datos), monitor externo de disponibilidad y métricas de Hetzner. | [31.10](#3110-monitoreo-y-registros) |

## 35. Manual de Usuario

[`MANUAL_USUARIO.md`](MANUAL_USUARIO.md) explica el uso por rol (recepcionista, mecánico, cliente y administrador): inicio de sesión con código de verificación, primer acceso con pregunta secreta, recuperación de contraseña por los cuatro métodos, Mis sesiones, fotos con la cámara, el flujo completo de una orden, los estados del sistema y las preguntas frecuentes. Las credenciales de prueba se entregan por un medio privado ([§11 del manual](MANUAL_USUARIO.md#11-credenciales-de-prueba)).

## 36. Estado de Cumplimiento de la Rúbrica 4

| Criterio | Estado | Evidencia |
| :--- | :---: | :--- |
| Plan de pruebas | ✅ | `PRUEBAS.md` (objetivos, alcance, tipos, criterios, herramientas y responsables) |
| Pruebas unitarias | ✅ | 187 pruebas documentadas en `PRUEBAS_UNITARIAS.md`; reporte de cobertura en la CI |
| Pruebas de integración | ✅ | 311 pruebas con MySQL real |
| Pruebas funcionales / E2E | ✅ | `FlujoCompletoTest`, autenticación, recuperación y rutas seguras, y simulación en navegador |
| Pruebas de seguridad | ✅ | Matriz OWASP ([PRUEBAS.md §11](PRUEBAS.md#11-pruebas-de-seguridad)), `SecurityInjectionTest` y verificación por mutación (§12) |
| Documentación de casos de prueba | ✅ | `CASOS_DE_PRUEBA.md` (37 casos) |
| Registro de defectos | ✅ | `REGISTRO_DE_DEFECTOS.md` (31 defectos, ninguno de severidad Alta abierto) |
| CI/CD | ✅ | Workflows `ci.yml` (Pint, build y pruebas en PHP 8.4 y 8.5 con cobertura) y `deploy.yml` (despliegue por tag con rollback automático); automatización local equivalente con `composer ci` (Pint, build y 498 pruebas). La ejecución en GitHub Actions requiere la cuenta sin bloqueo de facturación |
| Proceso de liberación | ✅ | Versionado semántico con tags (`v1.0.0`), `CHANGELOG.md`, checklist de release, estrategia de despliegue atómico, despliegue manual y plan de rollback (Sección 31.9) |
| Despliegue en producción | ✅ | https://seibi.sbs con HTTPS, HSTS, variables de entorno de producción y `/up` |
| Monitoreo y logging | ✅ | Registro de errores (14 días), bitácora de seguridad (90 días), accesos de Nginx, `/up` con revisión de la base de datos y métricas de Hetzner (Sección 31.10) |
| Manual de usuario | ✅ | `MANUAL_USUARIO.md` |

La evidencia de cada criterio y cómo comprobarla están en [RUBRICAS.md](RUBRICAS.md).
