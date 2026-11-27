# INFORME TÉCNICO DE RESIDENCIA PROFESIONAL

---

## PORTADA OFICIAL

```
                    SECRETARÍA DE EDUCACIÓN PÚBLICA
                     TECNOLÓGICO NACIONAL DE MÉXICO
               INSTITUTO TECNOLÓGICO SUPERIOR DE VALLADOLID
                 DEPARTAMENTO DE INGENIERÍA EN SISTEMAS
                  DIVISIÓN DE ESTUDIOS PROFESIONALES

                  INFORME TÉCNICO DE RESIDENCIA PROFESIONAL
                             OPCIÓN TITULACIÓN INTEGRAL

                      "SIE JDRH - INVENTARIO TRANSACCIONES"

            SISTEMA INTEGRAL DE CONTROL DE INVENTARIO, ASIGNACIONES,
               PRÉSTAMOS Y GENERACIÓN DINÁMICA DE REPORTES TÉCNICOS

                               PRESENTA:
                       CRISTIAN GASPAR EUAN CUPUL
                       NÚMERO DE CONTROL: 22070051

                       CARRERA:
                       INGENIERÍA EN SISTEMAS COMPUTACIONALES

                       EMPRESA RECEPTORA:
               ESCUELA NORMAL JUAN DE DIOS RODRÍGUEZ HEREDIA

                       ASESOR EXTERNO:
                       C. EDGAR MANUEL POOT KU
                       AUXILIAR DEL DEPARTAMENTO DE INFORMÁTICA

                       ASESOR INTERNO:
                       [NOMBRE DEL ASESOR INTERNO ASIGNADO POR EL ITSVA]

                       VALLADOLID, YUCATÁN, MÉXICO
                                 AÑO 2026
```

---

## PORTADILLA

**INSTITUTO TECNOLÓGICO SUPERIOR DE VALLADOLID**  
**DEPARTAMENTO DE SERVICIO SOCIAL, RESIDENCIA PROFESIONAL, TITULACIÓN Y SEGUIMIENTO DE EGRESADOS**  

* **Título del Proyecto:** SIE JDRH - Inventario transacciones
* **Nombre del Residente:** Cristian Gaspar Euan Cupul  
* **Número de Control:** 22070051  
* **Carrera:** Ingeniería en Sistemas Computacionales  
* **Periodo de Realización:** Agosto 2025 – Diciembre 2025 / Enero 2026  
* **Empresa / Dependencia:** Escuela Normal Juan de Dios Rodríguez Heredia  
* **Área de Desarrollo:** Departamento de Cómputo e Informática  
* **Asesor Externo:** Edgar Manuel Poot Ku (Auxiliar del Departamento de Informática)  
* **Asesor Interno:** [Docente Asesor del ITSVA]  
* **Revisores:** [Docente Revisor 1] / [Docente Revisor 2]  

---

## HOJA DE FIRMAS Y DICTAMEN DE APROBACIÓN

Los suscritos, miembros de la Academia de Ingeniería en Sistemas Computacionales y del Comité Revisor del Instituto Tecnológico Superior de Valladolid, hacen constar que el presente Informe Técnico de Residencia Profesional titulado:

> **"SIE JDRH - INVENTARIO TRANSACCIONES"**

Presentado por el alumno **CRISTIAN GASPAR EUAN CUPUL**, con número de control **22070051**, cumple con la totalidad de los requisitos académicos, técnicos y normativos vigentes establecidos por el Tecnológico Nacional de México (TecNM) y los Criterios para Residencia y Titulación 2025 de la Academia de Sistemas Computacionales. Por lo anterior, se emite el presente dictamen en sentido:

**APROBADO**

Para los efectos legales y administrativos conducentes para la obtención del título profesional de **Ingeniero en Sistemas Computacionales**.

Valladolid, Yucatán, a _____ de ____________________ de 2026.

<br><br>

________________________________________  
**C. Edgar Manuel Poot Ku**  
Asesor Externo  
Auxiliar del Departamento de Informática  
Escuela Normal Juan de Dios Rodríguez Heredia  

<br><br>

________________________________________  
**[Nombre del Asesor Interno]**  
Asesor Interno  
Docente de la Academia de Sistemas  
Instituto Tecnológico Superior de Valladolid  

<br><br>

________________________________________  
**[Nombre del Revisor 1]**  
Docente Revisor  

<br><br>

________________________________________  
**[Nombre del Revisor 2]**  
Docente Revisor  

---

## AGRADECIMIENTOS

A **Dios**, por brindarme la salud, perseverancia y sabiduría necesarias a lo largo de cada etapa de mi formación académica y personal.

A mis **padres y familiares**, por su respaldo incondicional, sus sacrificios diarios, su confianza inquebrantable y por constituir el pilar más sólido que me motivó a culminar con éxito este importante peldaño universitario.

A mi **alma máter**, el **Instituto Tecnológico Superior de Valladolid (ITSVA)** y al **Tecnológico Nacional de México (TecNM)**, por abrirme sus puertas y dotarme de las herramientas científicas, técnicas y humanas para desempeñarme con ética y excelencia profesional en el campo de la computación.

A los **docentes de la Academia de Ingeniería en Sistemas Computacionales**, por compartir generosamente su conocimiento, guiar mi pensamiento crítico y exigir siempre los más altos estándares de calidad en cada proyecto.

A la **Escuela Normal Juan de Dios Rodríguez Heredia**, por brindarme la oportunidad de desarrollar mi residencia profesional en sus instalaciones, y en especial a mi asesor externo, el **C. Edgar Manuel Poot Ku**, por su disponibilidad, orientación técnica, retroalimentación y confianza depositada para la implementación y despliegue del sistema SIE JDRH.

---

## RESUMEN

El presente informe técnico describe el análisis, diseño, desarrollo, pruebas e implantación del sistema web **SIE JDRH - Inventario transacciones**, concebido para resolver de manera definitiva las problemáticas asociadas a la administración, control físico, asignación y préstamo de activos de tecnologías de la información y comunicaciones en la **Escuela Normal Juan de Dios Rodríguez Heredia** en Valladolid, Yucatán.

Con anterioridad a este proyecto, el control de activos físicos (computadoras de escritorio, laptops, impresoras, proyectores multimedia y reguladores) se realizaba mediante bitácoras en papel y hojas de cálculo desarticuladas, provocando inconsistencias en inventarios, retrasos considerables durante auditorías institucionales y falta de trazabilidad en las salidas temporales de equipo. 

Para resolver esta deficiencia, se diseñó e implementó una solución integral basada en arquitectura cliente-servidor y el patrón de diseño Modelo-Vista-Controlador (MVC), empleando la plantilla avanzada del framework **Yii 2.0** en el lenguaje **PHP 8**, con persistencia en el gestor relacional **MySQL/MariaDB**. La plataforma cuenta con módulos independientes y robustos para la gestión del catálogo de equipos, asignaciones departamentales con validación de unicidad, control transaccional de préstamos con cálculo de retorno obligatorio, módulo de devoluciones inmediatas, bitácora histórica inmutable (`movimientos_inventario`) y un subsistema de generación y exportación dinámica de 7 tipos de reportes ejecutivos en formato digital y PDF imprimible. 

Las pruebas integrales de caja negra y de flujo funcional validaron la consistencia transaccional y la fiabilidad de los reportes sin errores lógicos ni de concurrencia, alcanzando una herramienta operativa que cumple satisfactoriamente con la totalidad de los criterios académicos para Residencia y Titulación Profesional 2025.

**Palabras clave:** Control de Inventario, Transacciones, Yii2 Advanced Framework, Arquitectura MVC, Activos Tecnológicos, Reportes Dinámicos, Bitácora Inmutable.

---

## ABSTRACT

This technical report describes the comprehensive analysis, architectural design, engineering development, testing, and deployment of the web-based software application **SIE JDRH - Inventory Transactions**. The system was engineered to definitively address the operational inefficiencies and logistical challenges regarding the physical management, departmental assignment, temporary loaning, and tracking of IT hardware assets at the **Escuela Normal Juan de Dios Rodríguez Heredia** located in Valladolid, Yucatan, Mexico.

Historically, hardware assets (desktop computers, laptops, network printers, multimedia projectors, and voltage regulators) were monitored through disparate spreadsheets and physical paper logs. This approach led to operational bottlenecks, data inconsistencies, untracked asset allocation, and critical delays during institutional audit cycles.

To overcome these challenges, an enterprise web application was engineered following client-server architecture and the Model-View-Controller (MVC) architectural pattern. The system leverages the **Yii 2.0 Advanced Application Template** on **PHP 8**, supported by a normalized **MySQL/MariaDB** relational database. The solution encompasses fully integrated functional modules: an IT assets catalog, single-device departmental assignment validation, transactional equipment loan management with mandatory expected return policies, instant asset recovery/return processing, an immutable audit log (`movimientos_inventario`), and a reporting engine capable of generating 7 distinct analytical reports with real-time PDF exportation via automated document generation pipelines.

Black-box and transactional integrity testing confirmed optimal performance, zero PHP runtime exceptions, and strict data consistency across all workflows, fulfilling all requirements specified by the 2025 Professional Residency and Degree Accreditation Standards of the Computer Systems Engineering Board.

**Keywords:** Inventory Control, Asset Management Transactions, Yii2 Advanced Framework, MVC Architecture, Dynamic Reporting, Immutable Audit Trail, Information Systems.

---

## ÍNDICE GENERAL

* **ELEMENTOS PRELIMINARES**
  * Portada Oficial
  * Portadilla
  * Hoja de Firmas y Dictamen de Aprobación
  * Agradecimientos
  * Resumen / Abstract
  * Índice General
  * Índice de Tablas
  * Índice de Figuras
* **CAPÍTULO I: GENERALIDADES DEL PROYECTO**
  * 1.1 Introducción
  * 1.2 Descripción de la Empresa u Organización
    * 1.2.1 Giro y Actividad Principal
    * 1.2.2 Misión, Visión y Objetivos Institucionales
    * 1.2.3 Ubicación Geográfica y Contacto
    * 1.2.4 Estructura Organizacional y Área de Trabajo
  * 1.3 Problemas a Resolver
    * 1.3.1 Diagnóstico de la Situación Actual
    * 1.3.2 Priorización de Necesidades Detectadas
  * 1.4 Objetivos
    * 1.4.1 Objetivo General
    * 1.4.2 Objetivos Específicos
  * 1.5 Justificación
    * 1.5.1 Justificación Técnica
    * 1.5.2 Justificación Operativa y Administrativa
    * 1.5.3 Justificación Institucional y Social
  * 1.6 Delimitación y Alcance del Proyecto
* **CAPÍTULO II: MARCO TEÓRICO**
  * 2.1 Metodologías de Desarrollo de Software
  * 2.2 Patrón Arquitectónico Modelo-Vista-Controlador (MVC)
  * 2.3 Framework de Desarrollo Yii 2.0 (Plantilla Avanzada)
  * 2.4 Control de Acceso Basado en Roles (RBAC) y Seguridad Web
  * 2.5 Sistemas de Gestión de Bases de Datos Relacionales (RDBMS) y Normalización
  * 2.6 Motor de Generación y Exportación de Documentos PDF
  * 2.7 Principios de Diseño Responsivo y Experiencia de Usuario (UX/UI)
  * 2.8 Control de Versiones con Git y Flujo en Repositorio
* **CAPÍTULO III: PROCEDIMIENTO Y ACTIVIDADES REALIZADAS**
  * 3.1 Metodología Aplicada en el Proyecto
  * 3.2 Cronograma de Actividades (Planeado vs. Ejecutado)
  * 3.3 Fase 1: Levantamiento y Análisis de Requerimientos del Sistema
  * 3.4 Fase 2: Diseño de la Arquitectura y Base de Datos Relacional
  * 3.5 Fase 3: Diseño de la Interfaz de Usuario (UI/UX)
  * 3.6 Fase 4: Desarrollo e Implementación de Módulos Operativos
    * 3.6.1 Módulo Catálogo de Equipos y Hardware
    * 3.6.2 Módulo de Asignaciones Departamentales
    * 3.6.3 Módulo de Préstamos y Control de Devoluciones
    * 3.6.4 Módulo de Bajas de Equipo y Control de Estado
    * 3.6.5 Módulo de Bitácora Central de Movimientos (`movimientos_inventario`)
  * 3.7 Fase 5: Implementación del Motor de Reportes y Exportación PDF
  * 3.8 Fase 6: Pruebas de Funcionamiento y Validación Integral
* **CAPÍTULO IV: RESULTADOS**
  * 4.1 Pantallas e Interfaces Finales del Sistema Operativo
  * 4.2 Verificación y Salidas de los 7 Reportes Dinámicos
  * 4.3 Diccionario de Datos y Modelo Físico Final
  * 4.4 Manuales Técnicos y de Usuario Esenciales
* **CAPÍTULO V: CIERRE Y ANEXOS**
  * 5.1 Conclusiones y Logro de Objetivos
  * 5.2 Recomendaciones y Trabajo Futuro
  * 5.3 Competencias Profesionales Desarrolladas por Asignatura
  * 5.4 Fuentes de Información (Normas APA 7ma Edición)
  * 5.5 Anexos (Migraciones, Bitácora de Pruebas y Evidencias)

---

## ÍNDICE DE TABLAS

* **Tabla 1.1:** Matriz de Cumplimiento de Criterios de Residencia y Titulación 2025.
* **Tabla 1.2:** Comparativa Situacional: Proceso Manual vs. Sistema SIE JDRH.
* **Tabla 3.1:** Cronograma de Actividades: Planeación vs. Ejecución Real.
* **Tabla 3.2:** Matriz de Requerimientos Funcionales y No Funcionales.
* **Tabla 3.3:** Catálogo de Entidades y Estructura de Tablas del Sistema.
* **Tabla 3.4:** Tipos de Movimientos Registrados en la Bitácora Central.
* **Tabla 3.5:** Catálogo de Reportes Dinámicos y Filtros Disponibles.
* **Tabla 4.1:** Matriz de Validación de Pruebas de Caja Negra y Resultados Obtenidos.
* **Tabla 4.2:** Diccionario de Datos: Tabla `equipos`.
* **Tabla 4.3:** Diccionario de Datos: Tabla `prestamos`.
* **Tabla 4.4:** Diccionario de Datos: Tabla `asignacion`.
* **Tabla 4.5:** Diccionario de Datos: Tabla `movimientos_inventario`.
* **Tabla 4.6:** Diccionario de Datos: Tabla `baja_equipo`.
* **Tabla 5.1:** Mapeo de Competencias del Plan de Estudios de ISC Aplicadas en el Proyecto.

---

## ÍNDICE DE FIGURAS

* **Figura 1.1:** Logotipo de la Escuela Normal Juan de Dios Rodríguez Heredia.
* **Figura 2.1:** Flujo de ejecución del patrón Modelo-Vista-Controlador en Yii2.
* **Figura 2.2:** Estructura de capas de la plantilla Yii2 Advanced (`frontend`, `backend`, `common`).
* **Figura 3.1:** Diagrama Entidad-Relación (DER) de la base de datos `normall`.
* **Figura 3.2:** Diagrama de Casos de Uso del Sistema SIE JDRH.
* **Figura 3.3:** Diagrama de Transición de Estados de un Activo Tecnológico.
* **Figura 4.1:** Interfaz del Panel de Control (Dashboard) del Backend.
* **Figura 4.2:** Catálogo y formulario de gestión de Equipos con carga de fotografías.
* **Figura 4.3:** Formulario de Asignación departamental con validación de unicidad.
* **Figura 4.4:** Interfaz de Préstamos y acción de Registrar Devolución.
* **Figura 4.5:** Pantalla de consulta de la Bitácora Central de Movimientos.
* **Figura 4.6:** Salida del Reporte Dinámico de Inventario con filtros ejecutivos.
* **Figura 4.7:** Muestra del documento PDF generado por el servicio de exportación mPDF.
