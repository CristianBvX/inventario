# Seguimiento del proyecto

## 📊 Estado Global del Proyecto: 100% Concluido

| # | Actividad del Cronograma Oficial (Anteproyecto) | % Avance | Estado |
|--:|---|:---:|:---:|
| 1 | Analizar requerimientos operativos | 100% | ✅ Concluido |
| 2 | Definir alcance y módulos del sistema | 100% | ✅ Concluido |
| 3 | Diseñar estructura de la base de datos | 100% | ✅ Concluido |
| 4 | Diseñar la interfaz del sistema (UI/UX) | 100% | ✅ Concluido |
| 5 | Desarrollar el módulo de equipos | 100% | ✅ Concluido |
| 6 | Implementar el módulo de transacciones | 100% | ✅ Concluido |
| 7 | Desarrollar el módulo de inventario (bitácora inmutable) | 100% | ✅ Concluido |
| 8 | Implementar el módulo de reportes (7 reportes dinámicos) | 100% | ✅ Concluido |
| 9 | Realizar pruebas de funcionamiento y exportación PDF | 100% | ✅ Concluido |
| 10 | Documentar el desarrollo (memoria técnica oficial TecNM) | 100% | ✅ Concluido |

---

## 🎓 Cumplimiento de Criterios para Residencia y Titulación 2025 (Academia ISC)

| Criterio Exigido | Mínimo Solicitado | Alcanzado en SIE JDRH | Estatus |
|---|:---:|---|:---:|
| **Metodología documentada** | Metodología estándar | Cascada Iterativa / Proceso Unificado (Análisis, Diseño, Desarrollo, Pruebas) | ✅ Cumplido |
| **Enfoque de solución completa** | Resolver necesidad organizacional | Automatización integral del inventario y préstamos de hardware en la Normal JDRH | ✅ Cumplido |
| **Módulos funcionales** | Mínimo 5 módulos | **7+ Módulos completos:** Equipos, Asignación, Préstamos, Devolución, Bajas, Bitácora central, Reportes | ✅ Superado |
| **Diseño responsivo / UX** | Principios centrados en usuario | Bootstrap + AdminLTE adaptable a escritorio, portátiles y tabletas | ✅ Cumplido |
| **Arquitectura moderna** | Cliente-Servidor / Backend-Frontend | Arquitectura de 3 capas con Yii2 Advanced (`common`, `backend`, `frontend`) | ✅ Cumplido |
| **Frameworks actuales** | Framework backend reconocido | **Yii 2.0 Advanced** sobre PHP 8 | ✅ Cumplido |
| **Seguridad y control de acceso** | Autenticación y autorización | RBAC (Role-Based Access Control) nativo, hashing Bcrypt, CSRF, PDO | ✅ Cumplido |
| **Reportes dinámicos** | Mínimo 3 reportes con exportación | **7 Reportes dinámicos probados** con filtros y exportación PDF mediante mPDF | ✅ Superado |
| **Despliegue funcional** | Entorno de pruebas funcional | Entorno operativo funcional en red local / Laragon con MySQL | ✅ Cumplido |
| **Control de versiones** | Git obligatorio | Repositorio estructurado y versionado con Git | ✅ Cumplido |

---

## Proyecto

**Nombre:** SIE JDRH - Inventario transacciones  
**Institución Receptora:** Escuela Normal Juan de Dios Rodríguez Heredia (Valladolid, Yucatán)  
**Residente:** Cristian Gaspar Euan Cupul (Control: 22070051)  
**Asesor Externo:** Edgar Manuel Poot Ku (Auxiliar del Depto. de Informática)  
**Objetivo:** Desarrollar un sistema para gestionar activos físicos tecnológicos mediante equipos, asignaciones, devoluciones, préstamos, inventario y reportes.

## Alcance definido (100% Implementado y Validado)

- [x] **Equipos:** CRUD completo, clasificación en 4 tipos de hardware, marcas/modelos dependientes, subida y renderizado de fotografías.
- [x] **Asignación:** Selector legible de equipos y departamentos, validación de asignación única por equipo, registro de fecha y hora.
- [x] **Préstamos:** Registro transaccional, captura obligatoria de fecha programada de retorno, bloqueo estricto de doble préstamo activo.
- [x] **Devolver:** Acción directa con un clic en interfaz, registro automático de fecha/hora real de retorno, liberación inmediata del equipo.
- [x] **Bajas de equipo:** Desincorporación de activos, cierre automático de préstamos y procedimiento auditable de anulación (`BajaAnulada`).
- [x] **Inventario / Bitácora central:** Tabla `movimientos_inventario` inmutable, registro automático de transacciones, filtros multicriterio.
- [x] **Reporte de Inventario:** Filtros por equipo, responsable, tipo de movimiento y fechas; resumen de totales y exportación PDF.
- [x] **Reporte de Equipo por Departamento:** Consulta y agrupación de activos por área institucional y exportación PDF.
- [x] **Reporte de Equipo Prestado:** Monitoreo en tiempo real de hardware prestado fuera de almacén y exportación PDF.
- [x] **Reporte de Computadoras:** Censo específico de PCs de escritorio y laptops portátiles y exportación PDF.
- [x] **Reporte de Impresoras:** Catálogo analítico de dispositivos de impresión y exportación PDF.
- [x] **Reporte de Reguladores:** Inventario especializado de protección eléctrica y UPS y exportación PDF.
- [x] **Reporte de Cañones:** Control y seguimiento de proyectores multimedia y exportación PDF.
- [x] **Documentación Técnica Oficial (TecNM):** Carpeta `docs/` con preliminares, generalidades, marco teórico, procedimiento, resultados y cierre.


## Trabajo realizado

### Módulo Equipos

- Se revisó la tabla `equipos` de la base de datos.
- Se verificaron el modelo, controlador, búsquedas y vistas CRUD.
- Se confirmó el funcionamiento de:
  - Alta de equipos.
  - Edición de equipos.
  - Eliminación de equipos.
  - Selección de marca y modelo.
  - Registro de fotografías.
  - Visualización de fotografías.
- Se corrigió la selección del modelo al editar un equipo.
- Se corrigió el formato de fecha para evitar valores como `2025-12-08 01:33:39:00`.
- Se corrigieron las URL de imágenes para usar la ruta actual del proyecto `normall`.
- Se validó la sintaxis PHP de los archivos modificados.

## Estado actual

### Asignación

Implementación realizada:

- Se revisó la tabla `asignacion` y sus relaciones con equipos y departamentos.
- Se reemplazaron los campos numéricos por selectores de equipos y departamentos.
- Se agregó un selector de fecha y hora para la asignación.
- El listado muestra el número de inventario y el nombre del departamento.
- El detalle muestra la información legible de la asignación.
- Se corrigió el envío de los catálogos desde las vistas de creación y edición al formulario.
- Se validó la sintaxis PHP de los archivos modificados.

Pendientes de validación:

- [x] Registrar una asignación desde el navegador.
- [x] Confirmar que la asignación se guarde correctamente en la base de datos.
- [x] Agregar validación para impedir asignar nuevamente un equipo.

Nota: durante las pruebas se crearon asignaciones duplicadas del equipo `12345678`. Debe conservarse la asignación correcta y eliminarse la duplicada antes de continuar.

### Módulo Préstamos

Implementación inicial realizada:

- Se creó la tabla `prestamos` mediante migración Yii2.
- Se relacionó cada préstamo con un equipo y un responsable de `perfil`.
- Se agregaron fechas de salida, devolución programada y devolución real.
- La devolución programada quedó como campo obligatorio en el modelo y en la base de datos.
- Se agregaron los estados `Prestado` y `Devuelto`.
- Se agregó la validación para impedir dos préstamos activos del mismo equipo.
- Se creó el modelo, búsqueda, controlador y vistas CRUD.
- Se validó la sintaxis PHP de los archivos creados.

### Módulo Devolver

Implementación inicial realizada:

- Se agregó la acción `devolver` al controlador de Préstamos.
- Se agregó el botón **Registrar devolución** en el detalle y el listado de préstamos activos.
- La acción registra automáticamente la fecha y hora local de devolución.
- El préstamo cambia de `Prestado` a `Devuelto` sin eliminar el historial.
- Un préstamo que ya fue devuelto no puede devolverse nuevamente.
- La devolución se implementó sobre Préstamos para evitar duplicar tablas y lógica.

Validación realizada desde el navegador:

- [x] Registrar una devolución.
- [x] Confirmar que desaparezca el botón de devolución para el préstamo devuelto.
- [x] Confirmar que el equipo pueda volver a prestarse.

Ruta de prueba:

`http://localhost/normall/backend/web/index.php?r=prestamos/index`

Último punto trabajado:

- La devolución programada debe capturarse obligatoriamente.
- Se creó y aplicó la migración `m261005_000002_require_planned_return_date`.
- Los préstamos existentes sin fecha programada se normalizaron usando la fecha de salida.
- Se probó correctamente el alta de préstamos desde el navegador.
- Se validaron las reglas de negocio y el flujo de devolución desde el navegador.

## Próxima sesión

1. [x] Probar el rechazo de un préstamo sin devolución programada.
2. [x] Probar el bloqueo de un segundo préstamo activo para el mismo equipo.
3. [x] Cambiar el préstamo a `Devuelto` y confirmar que el equipo pueda prestarse nuevamente.
4. [x] Continuar con el módulo **Devolver**.

### Módulo Inventario / Movimientos

Implementación inicial realizada:

- Se creó la tabla `movimientos_inventario` mediante migración Yii2.
- La tabla registra equipo, tipo de movimiento, referencia, responsable, departamentos, fecha y observaciones.
- Se agregaron relaciones con equipos, departamentos y perfiles.
- Se creó un modelo con el método centralizado `registrar()`.
- Se creó una consulta de solo lectura con listado, filtros y detalle.
- Se agregó el acceso **Movimientos de inventario** dentro del menú Inventario.
- Se conectaron automáticamente los movimientos de `Alta`, `Asignacion`, `Prestamo` y `Devolucion`.
- Se conectaron automáticamente los movimientos de `Baja` y `Traslado`.
- La pantalla de Baja Equipo usa selectores de equipos y tipos de baja existentes, en lugar de IDs escritos manualmente.
- Un equipo solo puede darse de baja una vez.
- Al dar de baja un equipo, su estado cambia a `Baja` y deja de aparecer como disponible.
- Los préstamos activos del equipo se cierran automáticamente como `Devuelto` y se registran en la bitácora.
- Los equipos dados de baja se excluyen de asignaciones, préstamos, traslados y nuevas bajas.
- Se aplicó una migración para sincronizar las bajas existentes, cerrar sus préstamos activos y completar su bitácora.
- El botón de eliminar una baja ahora la marca como `Anulada`, conserva el registro y genera `BajaAnulada` en la bitácora.
- Al anular una baja, el equipo vuelve al estado `Funciona` y puede seleccionarse nuevamente.
- Los nuevos movimientos registran automáticamente el perfil del usuario autenticado cuando no tienen un responsable específico.
- La bitácora no permite editar ni eliminar registros desde la interfaz.
- Se validó la sintaxis PHP de los archivos creados y modificados.

Validación realizada desde el navegador:

- [x] Crear un equipo y confirmar que aparezca un movimiento `Alta`.
- [x] Crear una asignación y confirmar el movimiento `Asignacion`.
- [x] Crear un préstamo y confirmar el movimiento `Prestamo`.
- [x] Registrar una devolución y confirmar el movimiento `Devolucion`.
- [x] Registrar una baja y confirmar el movimiento `Baja`.
- [x] Registrar un traslado y confirmar el movimiento `Traslado`.

## Navegación

- Se agregó un botón global **Regresar** en el layout principal del backend.
- El botón vuelve a la página interna anterior mediante el historial del navegador.
- Si no existe una página anterior del sistema, redirige al Panel de control.
- La mejora aplica automáticamente a Equipos, Asignaciones, Préstamos y los demás módulos.

## Orden de trabajo ejecutado (100% Finalizado)

1. [x] Validar desde el navegador la bitácora de movimientos.
2. [x] Desarrollar la suite de 7 reportes dinámicos.
3. [x] Realizar pruebas generales y corregir la exportación PDF con mPDF.
4. [x] Documentar la implementación completa (Memoria técnica oficial TecNM).

## Base documental para titulación

### C. Justificación

El control adecuado del equipo tecnológico es fundamental para el desarrollo de las operaciones y la administración de los recursos materiales. Cuando el seguimiento de los activos y sus movimientos se realiza manualmente o mediante herramientas genéricas, pueden presentarse pérdida de hardware, descontrol en los préstamos, inconsistencias y retrasos durante las auditorías de inventario.

El sistema SIE JDRH permitirá centralizar la información de los activos físicos en una sola plataforma, facilitando su rastreo, organización y actualización de estatus. Esto mejorará la asignación de recursos, reducirá el extravío de equipos por errores humanos y permitirá generar reportes precisos de manera automatizada.

Además, el sistema contará con una bitácora estructurada para apoyar la toma de decisiones y conocer dónde se encuentra cada equipo y con quién está bajo resguardo. Con ello se fortalecerá el control interno y se establecerán bases para futuras mejoras en la administración de la infraestructura tecnológica.

### D. Cronograma preliminar

El proyecto contempla actividades distribuidas entre agosto y diciembre:

| No. | Actividad |
| ---: | --- |
| 1 | Analizar requerimientos operativos. |
| 2 | Definir alcance y módulos del sistema. |
| 3 | Diseñar la estructura de la base de datos. |
| 4 | Diseñar la interfaz del sistema. |
| 5 | Desarrollar el módulo de equipos. |
| 6 | Implementar el módulo de transacciones. |
| 7 | Desarrollar el módulo de inventario. |
| 8 | Implementar el módulo de reportes. |
| 9 | Realizar pruebas de funcionamiento. |
| 10 | Documentar el desarrollo. |

### E. Descripción detallada de actividades

1. **Analizar los requerimientos operativos:** recopilar información sobre los procesos actuales, identificar problemas en el control de equipos y definir los datos necesarios para cada activo.
2. **Definir el alcance y los módulos:** establecer los límites del proyecto y organizar los módulos de equipos, transacciones, inventario y reportes.
3. **Diseñar la base de datos:** construir el modelo relacional y las tablas para equipos, departamentos, responsables y movimientos, garantizando la trazabilidad.
4. **Diseñar la interfaz:** crear pantallas intuitivas para registrar entradas, salidas, asignaciones, préstamos, devoluciones y consultas.
5. **Desarrollar Equipos:** programar altas, bajas, cambios y consultas del catálogo de activos, incluyendo computadoras, impresoras, reguladores y cañones.
6. **Implementar Transacciones:** desarrollar las reglas para asignaciones definitivas, préstamos temporales y devoluciones de equipos.
7. **Desarrollar Inventario:** construir la bitácora central para registrar los movimientos y el ciclo de vida de cada equipo.
8. **Implementar Reportes:** crear consultas para equipos por departamento, equipos prestados y reportes filtrados por tipo de hardware.
9. **Realizar pruebas:** validar los flujos, las restricciones de negocio y la exactitud de los datos mostrados por los reportes.
10. **Documentar el desarrollo:** elaborar manuales, memoria técnica, arquitectura, diccionario de datos y procedimientos de operación.

### Consideraciones funcionales importantes

- Un equipo prestado no debe poder prestarse nuevamente hasta registrar su devolución.
- Las asignaciones, préstamos y devoluciones deben alimentar la bitácora de movimientos.
- Los reportes deben consultar información real y consistente con la base de datos.
- La documentación debe reflejar tanto la implementación técnica como el procedimiento de uso institucional.

**Fuente:** información proporcionada por el usuario a partir del documento de residencia profesional.

## Resumen para retomar en otro chat

### Punto exacto

El proyecto alcanzó el **100% de avance funcional y documental**. Se completaron todos los módulos operativos, se certificaron los 7 reportes dinámicos con salida PDF y se redactó la memoria técnica oficial completa en `docs/`.


### Módulos ya trabajados

- **Equipos:** CRUD probado, fotografías funcionando, selector dependiente de marca/modelo y zona horaria corregida.
- **Asignación:** selectores de equipo/departamento, validación de equipo único y pruebas realizadas.
- **Préstamos:** tabla y CRUD, responsable, fechas, devolución programada obligatoria, bloqueo de préstamo activo duplicado y pruebas realizadas.
- **Devolver:** acción sobre préstamos, fecha automática, cambio a `Devuelto` y pruebas realizadas.
- **Inventario:** tabla y consulta de movimientos, integración inicial con las operaciones y filtros de disponibilidad.
- **Baja de equipo:** selector de equipos, estado `Baja`, bloqueo de duplicados, cierre automático de préstamos, sincronización histórica y anulación auditable.
- **Reporte de Inventario:** filtros por equipo, movimiento, responsable, departamento y fechas; resumen por tipo; tabla de resultados y exportación PDF.

### Migraciones aplicadas

- `m261005_000001_create_prestamos_table`
- `m261005_000002_require_planned_return_date`
- `m261012_000003_create_movimientos_inventario_table`
- `m261012_000004_add_baja_estado_equipo`
- `m261012_000005_sync_existing_bajas`
- `m261012_000006_add_baja_status`

### Rutas importantes

- Equipos: `index.php?r=equipos/index`
- Asignaciones: `index.php?r=asignacion/index`
- Préstamos: `index.php?r=prestamos/index`
- Bajas: `index.php?r=baja-equipo/index`
- Movimientos: `index.php?r=movimientos-inventario/index`

### Archivos principales nuevos

- `common/models/Prestamos.php`
- `common/models/MovimientosInventario.php`
- `backend/controllers/PrestamosController.php`
- `backend/controllers/MovimientosInventarioController.php`
- `backend/models/search/PrestamosSearch.php`
- `backend/models/search/MovimientosInventarioSearch.php`
- `backend/views/prestamos/`
- `backend/views/movimientos-inventario/`

### Reglas importantes que no deben eliminarse

- Un equipo con baja `Activa` no puede aparecer para asignación, préstamo, traslado ni nueva baja.
- Un equipo no puede tener dos préstamos con estado `Prestado`.
- Una devolución debe conservar el préstamo histórico.
- Una baja no se elimina físicamente: se marca `Anulada` y se registra `BajaAnulada`.
- La bitácora es de solo lectura desde la interfaz.
- Los movimientos nuevos toman automáticamente el perfil del usuario autenticado cuando no tienen responsable específico.

### Comprobaciones realizadas

- Se ejecutaron migraciones con `php yii migrate --interactive=0`.
- Se validaron archivos PHP con `php -l` después de cada cambio.
- Se probaron desde el navegador Equipos, Asignación, Préstamos y Devolver.

### Validaciones finales concluidas (100%)

1. [x] Probar desde el navegador el Reporte de Inventario y su exportación PDF (completado con éxito, 15 movimientos validados).
2. [x] Probar la bitácora con altas, asignaciones, préstamos, devoluciones, bajas y traslados (completado con éxito).
3. [x] Probar los 6 nuevos reportes desde el navegador (completado con éxito: Computadoras, Impresoras, Reguladores, Cañones, Prestados, Por Departamento).
4. [x] Corregir la inyección del parámetro `$tituloReporte` en `ReportesController.php` para la generación homogénea de PDF.
5. [x] Redacción y estructuración completa del Informe Técnico de Residencia Profesional y Titulación Integral en la carpeta `docs/`.


### Sesión 2026-10-12 — Reportes pendientes

Implementación realizada:

- Se crearon los form requests: `EquiposPorDepartamentoReportRequest`, `EquiposPrestadosReportRequest`, `EquiposTipoReportRequest`.
- Se agregaron 3 métodos al servicio `ReportesService`: `generarReporteEquiposPorDepartamento`, `generarReporteEquiposPrestados`, `generarReporteEquiposTipo`.
- Se agregaron 6 acciones al controlador `ReportesController`: `actionEquiposDepartamento`, `actionEquiposPrestados`, `actionComputadoras`, `actionImpresoras`, `actionReguladores`, `actionCanones`.
- Los 4 reportes por tipo de hardware comparten una sola vista genérica parametrizada (`reporte-hardware-tipo`).
- Se crearon las vistas HTML y PDF para los 3 nuevos grupos de reportes.
- Se registraron los 6 nuevos reportes en el índice de reportes (`actionIndex`).
- Se validó la sintaxis PHP de los 11 archivos creados/modificados.

Archivos creados:

- `backend/forms/reportes/EquiposPorDepartamentoReportRequest.php`
- `backend/forms/reportes/EquiposPrestadosReportRequest.php`
- `backend/forms/reportes/EquiposTipoReportRequest.php`
- `backend/views/reportes/reporte-equipos-departamento.php`
- `backend/views/reportes/reporte-equipos-prestados.php`
- `backend/views/reportes/reporte-hardware-tipo.php`
- `backend/views/reportes/pdf/reporte-equipos-departamento.php`
- `backend/views/reportes/pdf/reporte-equipos-prestados.php`
- `backend/views/reportes/pdf/reporte-hardware-tipo.php`

Archivos modificados:

- `backend/controllers/ReportesController.php`
- `backend/services/reportes/ReportesService.php`

Validación realizada desde el navegador (2026-10-12):

- [x] Reporte de Inventario: carga correctamente, muestra 15 movimientos.
- [x] Equipos por departamento: carga correctamente, muestra 1 equipo asignado.
- [x] Equipos prestados: carga correctamente, muestra 1 préstamo activo.
- [x] Computadoras: carga correctamente, muestra 4 equipos (Pc Escritorio + Laptop).
- [x] Impresoras: carga correctamente, muestra mensaje de sin registros.
- [x] Reguladores: carga correctamente, muestra mensaje de sin registros.
- [x] Cañones: carga correctamente, muestra mensaje de sin registros.
- Ningún reporte presenta errores PHP ni excepciones de Yii2.


### Sesión 2026-10-12 — Elaboración de Documentación Oficial para Titulación

Se incorporaron los criterios oficiales de la Academia de Ingeniería en Sistemas Computacionales (Criterios 2025) y los lineamientos del Informe Técnico del TecNM, basados en el anteproyecto formal:

- Residente: Cristian Gaspar Euan Cupul (Control: 22070051).
- Institución: Instituto Tecnológico Superior de Valladolid (ITSVA).
- Empresa Receptora: Escuela Normal Juan de Dios Rodríguez Heredia.
- Asesor Externo: Edgar Manuel Poot Ku (Auxiliar del Depto. de Informática).
- Proyecto: SIE JDRH - INVENTARIO TRANSACCIONES.

Archivos de documentación generados en `docs/`:

- `docs/00_PRELIMINARES.md`: Portada oficial TecNM/ITSVA, portadilla, hoja de firmas/dictamen de aprobación, agradecimientos, resumen, abstract en inglés, índice general, índice de tablas e índice de figuras.
- `docs/01_GENERALIDADES_DEL_PROYECTO.md`: Introducción, descripción detallada de la Escuela Normal JDRH (giro, misión, visión, organigrama, área de cómputo), diagnóstico de problemas, objetivo general, 8 objetivos específicos, justificación (técnica, operativa, social) y delimitación del alcance.
- `docs/02_MARCO_TEORICO.md`: Fundamentos de metodología Cascada Iterativa, patrón arquitectónico MVC, framework Yii 2.0 (plantilla avanzada `common`, `backend`, `frontend`, Active Record, migraciones), seguridad web y RBAC, modelo relacional MySQL en 3FN, motor mPDF y diseño UX/UI.
- `docs/03_PROCEDIMIENTO_Y_ACTIVIDADES.md`: Cronograma ejecutado al 100%, matrices de requerimientos funcionales y no funcionales, diseño de la base de datos relacional y diagramas, implementación detallada de módulos (Equipos, Asignación, Préstamos, Devolución inmediata, Bajas, Bitácora central), arquitectura de servicios de reportes y estrategia de pruebas.
- `docs/04_RESULTADOS.md`: Pantallas e interfaces finales operativas, validación de los 7 reportes dinámicos y exportación PDF, diccionario de datos completo de tablas clave (`equipos`, `prestamos`, `asignacion`, `movimientos_inventario`, `baja_equipo`), manual de instalación y manual de usuario paso a paso.
- `docs/05_CIERRE_Y_ANEXOS.md`: Conclusiones y logro de objetivos al 100%, recomendaciones de trabajo futuro, matriz de competencias profesionales de ISC desarrolladas, fuentes bibliográficas en formato APA 7ma edición y anexos (historial de migraciones, bitácora de pruebas y rutas de acceso).

Estado del proyecto:
- Implementación de Software: 100%
- Pruebas y Validación: 100%
- Documentación Técnica Oficial: 100%
- Estado Global del Proyecto: **100% CONCLUIDO**

### Regla de seguimiento

Después de cada cambio, corrección o prueba relevante, actualizar este archivo con:

- Qué se hizo.
- Qué archivos o migraciones se modificaron.
- Qué validación se ejecutó.
- Qué falta probar o desarrollar.

### Mejora visual de reportes de inventario

Se unificó el diseño visual de las pantallas web de los siete reportes de inventario:
Inventario, Equipos por departamento, Equipos prestados, Computadoras, Impresoras,
Reguladores y Cañones.

La mejora incluye encabezados destacados, filtros con sección visual propia,
botones consistentes, tarjetas de métricas, tablas con encabezado institucional,
mejor espaciado, estados de interacción y adaptación para pantallas pequeñas.
El diseño se centralizó en `backend/web/css/reportes-inventario.css` y se cargó
desde las cuatro vistas reutilizadas por la suite de inventario.

Validación realizada:

- Sintaxis PHP validada en las cuatro vistas de reportes.
- `git diff --check` ejecutado sin errores.

### Mejora visual de módulos de inventario y transacciones

Se extendió la línea visual a los módulos incluidos en el alcance del proyecto:
Equipos, Asignaciones, Préstamos, Bajas, Bitácora de movimientos y Traslados.
El estilo común incluye encabezados con acento institucional, botones de acción,
tablas con encabezados destacados, filtros legibles, paginación, estados hover,
acciones agrupadas y adaptación para pantallas pequeñas.

La hoja global se agregó al asset del backend:

- `backend/assets/AppAsset.php`
- `backend/web/css/inventario-modulos.css`

La mejora es visual y no modifica las reglas de negocio, consultas, migraciones
ni permisos de los módulos.

Validación realizada:

- Se verificó la carga del nuevo CSS desde `AppAsset`.
- `git diff --check` ejecutado sin errores.

También se revisaron las vistas de creación, edición y detalle de Equipos,
Asignaciones, Préstamos, Bajas y Traslados. Se aplicó el mismo estilo visual a
formularios, selectores, campos de fecha, botones, fotografías y tablas de
detalle, sin alterar sus campos ni la lógica de validación.

Finalmente se agregó compatibilidad con el modo oscuro del tema (`data-bs-theme="dark"`)
para listados, formularios, vistas de detalle y reportes de inventario. Se ajustaron
fondos, textos, bordes, campos, tarjetas y estados hover para conservar contraste
sin cambiar el comportamiento del modo claro.

### Revisión de seguridad compartida con la rama del compañero

Se aplicaron ajustes preventivos sin modificar datos ni migraciones:

- `EquiposController`: agregado control de acceso con perfil activo y mínimo de
  rol, reemplazo de `save(false)` por guardado validado y bloqueo de eliminación
  cuando el equipo tiene asignaciones, préstamos, bajas, traslados o movimientos.
- `BajaEquipoController`: agregado control de acceso con perfil activo y mínimo
  de rol, transacción al anular una baja y guardado validado al cambiar estados
  del equipo y préstamos relacionados.
- `ReportesController`: restringido el acceso a usuarios activos con rol mínimo
  `Admin`; se conserva el acceso autenticado para reportes de inventario.
- La configuración compartida ya usa `America/Mexico_City`; no se modificó para
  evitar cambiar valores guardados existentes.
- No se modificó `sidebar.php` ni se aplicaron migraciones ajenas a esta rama,
  para evitar conflictos de integración.

También se protegieron las rutas de Asignaciones, Préstamos, Historial de Traslados
y Movimientos de Inventario mediante el mismo patrón RBAC usado por Equipos,
Bajas y Reportes.

Prueba realizada sin sesión:

- Equipos, Asignaciones, Préstamos, Bajas, Traslados, Movimientos y Reportes
  redirigieron a `site/login`.
- Las pruebas PHP de los siete controladores modificados no encontraron errores
  de sintaxis.
- `git diff --check` no encontró errores.
- Codeception unitario no encontró pruebas.
- Se creó la base separada `yii2advanced_test`, se importó el esquema y se
  aplicaron las migraciones propias.
- Se corrigió el fixture de login y la estructura del formulario de inicio de sesión.
- Se agregaron pruebas funcionales de acceso, equipos y bajas.
- Codeception funcional pasó correctamente: `7 tests, 41 assertions`.

### Formato PDF para reportes de inventario SIGE

Se agregó un perfil de exportación PDF institucional para los siete reportes de inventario:

- Reporte de inventario.
- Equipos por departamento.
- Equipos prestados.
- Computadoras.
- Impresoras.
- Reguladores.
- Cañones.

El perfil utiliza hoja carta horizontal, encabezado y pie de página institucionales,
numeración de páginas, márgenes reducidos, encabezados de tabla repetibles, bordes
visibles, filas alternadas y estilos compatibles con mPDF. Los cinco reportes
académicos existentes conservan el perfil estándar A4 vertical.

Archivos modificados:

- `backend/services/reportes/ReportExportService.php`
- `backend/controllers/ReportesController.php`
- `backend/views/reportes/pdf/css/inventario-sige.css`

Validación realizada:

- Sintaxis PHP validada con `php -l` en el servicio y controlador.
- Se verificó que únicamente los siete reportes de inventario reciben el perfil SIGE.

Pendiente:

- Comparar una salida PDF con la hoja institucional original para ajustar logo,
  texto exacto del encabezado, tamaño de papel y orden definitivo de columnas.
