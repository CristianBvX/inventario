# Informe técnico de residencia profesional

## Sistema Integral de Inventario de la Escuela Normal Juan de Dios Rodríguez Heredia

> **Borrador de trabajo.** Este documento reúne información disponible del proyecto y sirve como base para integrar el informe. Antes de entregarlo, se deben confirmar los datos marcados como pendientes y revisar los lineamientos y la plantilla oficial del ITSVA.

## Datos preliminares

| Dato | Información |
|---|---|
| Institución | Instituto Tecnológico Superior de Valladolid (ITSVA) |
| Programa educativo | Ingeniería en Sistemas Computacionales |
| Residente | Cristian Gaspar Euan Cupul |
| Número de control | 22070051 |
| Proyecto | SIE JDRH - Inventario transacciones |
| Empresa receptora | Escuela Normal Juan de Dios Rodríguez Heredia |
| Área del proyecto | Cómputo e Informática |
| Asesor externo | C. Edgar Manuel Poot Ku |
| Asesor interno y revisores | Pendiente: confirmar nombres con el ITSVA |
| Periodo reportado en los documentos del proyecto | Agosto de 2025 a enero de 2026 |

La portada, portadilla, agradecimientos y resumen desarrollados se encuentran en [00_PRELIMINARES.md](./00_PRELIMINARES.md). Los nombres del asesor interno y revisores, las firmas y la fecha del dictamen deben completarse con información oficial.

## Resumen del proyecto

El proyecto consistió en desarrollar y mejorar un sistema web para administrar los activos tecnológicos de la Escuela Normal Juan de Dios Rodríguez Heredia. Antes de su implementación, el control de equipos se apoyaba en registros manuales y archivos separados, lo que dificultaba conocer su ubicación, responsable, estado y movimientos.

La solución organiza el catálogo de equipos y permite registrar asignaciones, préstamos, devoluciones, bajas y movimientos. También ofrece reportes para consultar el inventario general y los equipos por departamento, categoría o situación de préstamo. La aplicación está construida con Yii 2, PHP y MySQL/MariaDB, y genera documentos PDF mediante mPDF.

**Palabras clave:** inventario tecnológico, activos, préstamos, asignaciones, Yii 2, reportes PDF.

## 1. Generalidades del proyecto

### 1.1 Introducción

Los equipos de cómputo, impresoras, reguladores y proyectores son recursos necesarios para las actividades académicas y administrativas. Cuando sus datos se llevan en distintos archivos o formatos de papel, se vuelve más difícil mantener un inventario actualizado, localizar los equipos y dar seguimiento a sus préstamos.

Para atender esta necesidad, se trabajó en SIE JDRH, un sistema web que centraliza la información y registra las operaciones relacionadas con los equipos. El sistema busca facilitar las consultas cotidianas del área de Cómputo e Informática y conservar un historial que ayude a dar seguimiento a cada activo.

### 1.2 Descripción de la organización

La Escuela Normal Juan de Dios Rodríguez Heredia es una institución de educación superior dedicada a la formación de profesionales de la educación. El proyecto se realizó para apoyar las actividades de control de activos tecnológicos del área de Cómputo e Informática, con orientación del asesor externo C. Edgar Manuel Poot Ku.

La descripción institucional ampliada, incluyendo ubicación y contexto de trabajo, está en [01_GENERALIDADES_DEL_PROYECTO.md](./01_GENERALIDADES_DEL_PROYECTO.md). La misión, visión, estructura organizacional y datos de contacto deberán cotejarse con fuentes institucionales antes de la entrega.

### 1.3 Problema que se atiende

La dispersión de la información en hojas de cálculo y registros manuales puede provocar datos desactualizados, dificultad para identificar a la persona responsable de un equipo y demora al preparar consultas o reportes. En los préstamos, además, es importante registrar cuándo salió el equipo y cuándo se espera su devolución.

El proyecto prioriza:

- Concentrar los datos de los equipos en un catálogo.
- Registrar a qué departamento se asigna cada equipo.
- Controlar los préstamos y sus devoluciones.
- Conservar un historial de movimientos.
- Facilitar la consulta y generación de reportes.

### 1.4 Objetivos

**Objetivo general:** Desarrollar un sistema web para gestionar los equipos tecnológicos, sus asignaciones, préstamos, devoluciones, bajas y reportes, apoyando el control de los recursos de la Escuela Normal Juan de Dios Rodríguez Heredia.

**Objetivos específicos:**

1. Identificar las necesidades del área relacionadas con el control de equipos.
2. Organizar la información del inventario y sus catálogos en una base de datos.
3. Implementar funciones para registrar y consultar equipos.
4. Incorporar el registro de asignaciones, préstamos, devoluciones y bajas.
5. Mantener un historial de los movimientos realizados.
6. Generar reportes filtrables y permitir su exportación a PDF.
7. Probar los flujos principales y documentar el sistema.

### 1.5 Justificación

Centralizar la información permite consultar los datos del inventario desde una misma aplicación y reduce la dependencia de registros separados. El historial de movimientos ayuda a dar seguimiento a las operaciones; los controles de préstamo disminuyen la posibilidad de registrar salidas simultáneas del mismo equipo; y los reportes facilitan la preparación de información para revisión interna.

## 2. Marco teórico y tecnologías

El sistema se desarrolló siguiendo el patrón **Modelo-Vista-Controlador (MVC)**. En esta organización, los modelos representan y validan los datos, los controladores coordinan las solicitudes y las vistas presentan la información al usuario.

Las principales tecnologías y conceptos utilizados son:

- **Yii 2 Advanced:** framework PHP que estructura la aplicación en componentes como `backend`, `frontend` y `common`.
- **PHP:** lenguaje usado para implementar la lógica del servidor.
- **MySQL/MariaDB:** sistema relacional para almacenar equipos, usuarios, asignaciones, préstamos y movimientos.
- **Active Record y migraciones de Yii:** herramientas para interactuar con las tablas y versionar los cambios del esquema.
- **RBAC y control de acceso:** mecanismos para restringir acciones según el rol y estado de la cuenta.
- **mPDF:** biblioteca usada para generar reportes en formato PDF a partir de vistas.
- **Bootstrap y CSS:** recursos para estructurar y presentar las pantallas del sistema.

El desarrollo teórico ampliado está en [02_MARCO_TEORICO.md](./02_MARCO_TEORICO.md).

## 3. Procedimiento y actividades realizadas

Se trabajó mediante etapas de análisis, diseño, implementación, pruebas y documentación. La información del cronograma disponible en el proyecto ubica las actividades entre agosto de 2025 y enero de 2026; se debe confirmar el calendario real con la bitácora o el plan de trabajo aprobado.

| Etapa | Trabajo realizado |
|---|---|
| Análisis | Revisión de necesidades relacionadas con el registro, localización y préstamo de equipos. |
| Diseño | Organización de módulos, datos y relaciones entre equipos, catálogos, departamentos, préstamos y movimientos. |
| Implementación | Desarrollo de pantallas y operaciones para equipos, asignaciones, préstamos, devoluciones, bajas y consultas. |
| Reportes | Creación de siete reportes y su salida en PDF mediante mPDF. |
| Pruebas y documentación | Ejecución de pruebas funcionales y elaboración de documentación técnica y de usuario. |

Entre las reglas implementadas están la validación de datos antes de guardar, la restricción de acceso a módulos y la protección de equipos que tienen movimientos relacionados. Las bajas se pueden anular conservando su registro, y las operaciones que modifican datos relacionados se agrupan en transacciones cuando corresponde.

El detalle técnico de requerimientos, diseño y actividades está en [03_PROCEDIMIENTO_Y_ACTIVIDADES.md](./03_PROCEDIMIENTO_Y_ACTIVIDADES.md).

## 4. Resultados

### 4.1 Módulos del sistema

- **Equipos:** consulta y administración de activos, incluyendo su clasificación y datos técnicos.
- **Asignaciones:** relación de equipos con departamentos.
- **Préstamos y devoluciones:** registro de salidas temporales y recepción de equipos.
- **Bajas:** registro y anulación auditable de bajas.
- **Movimientos de inventario:** consulta histórica de eventos asociados a los equipos.
- **Reportes:** consultas filtrables y generación de PDF.

### 4.2 Reportes

El sistema incluye reportes de inventario, equipos por departamento, equipos prestados, computadoras, impresoras, reguladores y cañones (proyectores). Los siete reportes cuentan con una salida PDF mediante mPDF. Para los reportes de inventario se preparó un perfil apaisado con encabezados de tabla repetidos; queda pendiente cotejar la presentación final con la hoja SIGE original y confirmar el logotipo y los textos institucionales.

### 4.3 Pruebas realizadas

La suite funcional de Codeception ejecutada en la base separada `yii2advanced_test` finalizó con **7 pruebas y 41 aserciones aprobadas**. Los casos cubren acceso de usuarios, operaciones de equipos, restricciones de eliminación y registro/anulación de bajas.

Este resultado corresponde a los casos automatizados incluidos en la suite; no significa que se hayan probado todas las combinaciones posibles de permisos, todos los navegadores ni el despliegue de producción. Las evidencias visuales y la validación comparativa de los PDF deben anexarse cuando estén disponibles.

Para más detalle sobre pantallas, datos y operación, consulta [04_RESULTADOS.md](./04_RESULTADOS.md). Los cambios de seguridad y las pruebas se describen en [INFORME_AJUSTES_SEGURIDAD.md](./INFORME_AJUSTES_SEGURIDAD.md).

## 5. Conclusiones, competencias y anexos

### 5.1 Conclusiones

El sistema reúne en una aplicación las principales operaciones de control del inventario tecnológico: registro de equipos, asignaciones, préstamos, devoluciones, bajas, seguimiento de movimientos y generación de reportes. Las validaciones y controles de acceso contribuyen a proteger estas operaciones y la suite funcional aprobada brinda evidencia sobre los escenarios automatizados.

Como siguiente paso, conviene completar la validación con usuarios del área, adjuntar capturas de las pantallas y los PDF, y confirmar el formato oficial requerido por la institución.

### 5.2 Recomendaciones

1. Completar la comparación visual de los PDF con el formato SIGE aprobado.
2. Adjuntar capturas fechadas de los flujos y reportes como evidencia.
3. Confirmar con el área responsable los datos institucionales, asesores, revisores y firmas.
4. Mantener respaldos y revisar los cambios de base de datos antes de aplicarlos en el entorno compartido.
5. Evaluar posteriormente funciones como etiquetas QR, alertas de devolución y mantenimiento preventivo.

### 5.3 Competencias desarrolladas

El proyecto permitió aplicar conocimientos de análisis de requerimientos, programación web, arquitectura MVC, modelado de datos, consultas relacionales, control de versiones, seguridad y pruebas de software. La correspondencia detallada con asignaturas del plan de estudios se encuentra en [05_CIERRE_Y_ANEXOS.md](./05_CIERRE_Y_ANEXOS.md) y debe validarse con el mapa curricular oficial.

### 5.4 Fuentes y anexos

Las referencias bibliográficas y los anexos técnicos disponibles —incluyendo información de migraciones y pruebas— están documentados en [05_CIERRE_Y_ANEXOS.md](./05_CIERRE_Y_ANEXOS.md). Para la versión final se recomienda anexar:

- Capturas de los módulos principales.
- Ejemplos de los siete reportes y sus archivos PDF.
- Evidencia de ejecución de las pruebas funcionales.
- Formatos institucionales y documentos de aprobación autorizados.

## Información por confirmar antes de entregar

- Nombre oficial del asesor interno y de los revisores.
- Fechas exactas de inicio y término de la residencia.
- Misión, visión y datos institucionales vigentes, con sus fuentes.
- Cifras de impacto o ahorro de tiempo: incluirlas solo si se cuenta con mediciones que las respalden.
- Aprobación del formato PDF, logotipo y contenido SIGE por parte de la institución.
- Evidencias visuales y documentos que solicite la plantilla oficial del ITSVA.
