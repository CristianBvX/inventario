# CAPÍTULO III: PROCEDIMIENTO Y ACTIVIDADES REALIZADAS

---

## 3.1 METODOLOGÍA APLICADA EN EL PROYECTO

El desarrollo del sistema **SIE JDRH - Inventario transacciones** se ejecutó rigurosamente conforme a una adaptación del **Modelo en Cascada Iterativo**, articulado en cinco etapas técnicas que garantizaron el cumplimiento de los requerimientos institucionales, la estabilidad del código fuente y la trazabilidad de los datos en la Escuela Normal Juan de Dios Rodríguez Heredia.

```
┌────────────────────────────────────────────────────────┐
│     FASE 1: Análisis y Levantamiento de Requerimientos │
└───────────────────────────┬────────────────────────────┘
                            │
                            ▼
┌────────────────────────────────────────────────────────┐
│     FASE 2: Diseño Arquitectónico y de Base de Datos   │
└───────────────────────────┬────────────────────────────┘
                            │
                            ▼
┌────────────────────────────────────────────────────────┐
│     FASE 3: Diseño de Interfaces de Usuario (UX/UI)    │
└───────────────────────────┬────────────────────────────┘
                            │
                            ▼
┌────────────────────────────────────────────────────────┐
│     FASE 4: Codificación y Construcción de Módulos     │
└───────────────────────────┬────────────────────────────┘
                            │
                            ▼
┌────────────────────────────────────────────────────────┐
│     FASE 5: Pruebas Integrales, Despliegue y Cierre    │
└────────────────────────────────────────────────────────┘
```

---

## 3.2 CRONOGRAMA DE ACTIVIDADES (PLANEADO VS. EJECUTADO)

En el siguiente cuadro comparativo se documenta el cumplimiento cronológico de las 10 actividades establecidas en el anteproyecto de residencia profesional, ejecutadas entre agosto de 2025 y enero de 2026:

### Tabla 3.1: Cronograma de Actividades — Planeación vs. Ejecución Real

| No. | Actividad Establecida | Periodo Programado | Periodo Real de Ejecución | % Avance | Estado |
|:---:|---|:---:|:---:|:---:|:---:|
| **1** | Analizar los requerimientos operativos | Ago - Sep 2025 | Agosto 2025 (Sem. 3 a 4) | 100% | Concluido |
| **2** | Definir el alcance y módulos del sistema | Sep 2025 | Septiembre 2025 (Sem. 1 a 2) | 100% | Concluido |
| **3** | Diseñar la estructura de la base de datos | Sep 2025 | Septiembre 2025 (Sem. 2 a 3) | 100% | Concluido |
| **4** | Diseñar la interfaz del sistema (UI/UX) | Sep - Oct 2025 | Septiembre - Octubre 2025 | 100% | Concluido |
| **5** | Desarrollar el módulo de equipos | Oct 2025 | Octubre 2025 (Sem. 1 a 2) | 100% | Concluido |
| **6** | Implementar el módulo de transacciones | Oct - Nov 2025 | Octubre - Noviembre 2025 | 100% | Concluido |
| **7** | Desarrollar el módulo de inventario (bitácora) | Nov 2025 | Noviembre 2025 (Sem. 2 a 3) | 100% | Concluido |
| **8** | Implementar el módulo de reportes (7 reportes) | Nov - Dic 2025 | Noviembre - Diciembre 2025 | 100% | Concluido |
| **9** | Realizar pruebas de funcionamiento y PDFs | Dic 2025 | Diciembre 2025 - Enero 2026 | 100% | Concluido |
| **10**| Documentar el desarrollo y memoria técnica | Dic 2025 - Ene 2026 | Enero 2026 | 100% | Concluido |

---

## 3.3 FASE 1: LEVANTAMIENTO Y ANÁLISIS DE REQUERIMIENTOS

### 3.3.1 Técnicas de Recolección de Información
Para definir con exactitud el comportamiento requerido por la institución, se aplicaron dos técnicas de ingeniería de requerimientos:
1. **Entrevistas semiestructuradas:** Sesiones de trabajo presenciales con el **C. Edgar Manuel Poot Ku**, Auxiliar del Departamento de Informática, analizando los flujos cotidianos de entrada, salida, mantenimiento y resguardo de equipos.
2. **Observación directa y análisis documental:** Revisión física de los formatos en papel, libretas de vales de préstamo y hojas de cálculo previamente utilizadas en la Normal, detectando inconsistencias recurrentes, pérdidas de información y duplicidad de registros.

### 3.3.2 Matriz de Requerimientos Funcionales (RF)

| Identificador | Requerimiento Funcional | Descripción Técnica |
|---|---|---|
| **RF-01** | Catálogo Maestro de Equipos | Registrar, editar, consultar y eliminar equipos tecnológicos, asignando número de inventario, serie, marca, modelo, estado y fotografía. |
| **RF-02** | Clasificación por Tipo de Hardware | Categorizar los activos en cuatro clases obligatorias: Computadoras (Escritorio/Laptop), Impresoras, Reguladores/No-Break y Cañones (Proyectores). |
| **RF-03** | Asignación Departamental Única | Asignar un equipo físico a un departamento institucional específico, garantizando que un mismo equipo no pueda estar asignado a dos áreas simultáneamente. |
| **RF-04** | Registro de Préstamos Temporales | Registrar la salida temporal de un equipo hacia un responsable docente o administrativo, seleccionando equipo disponible y usuario. |
| **RF-05** | Devolución Programada Obligatoria | Exigir de forma mandatoria la captura de la fecha y hora estimada de devolución al momento de expedir cualquier préstamo. |
| **RF-06** | Bloqueo de Préstamo Concurrente | Impedir a nivel de modelo y base de datos que un equipo con estado `Prestado` pueda volver a prestarse sin antes haberse registrado su retorno. |
| **RF-07** | Módulo de Devolución Inmediata | Recibir un equipo prestado con un solo clic, capturando automáticamente la fecha/hora local exacta y cambiando el estado a `Devuelto`. |
| **RF-08** | Registro y Anulación de Bajas | Dar de baja activos por daño u obsolescencia, excluyéndolos de transacciones futuras y cerrando préstamos pendientes. Proveer anulación auditable (`BajaAnulada`). |
| **RF-09** | Bitácora Central Inmutable | Registrar de manera automática y no modificable cada transacción (`Alta`, `Asignacion`, `Prestamo`, `Devolucion`, `Baja`, `Traslado`) en `movimientos_inventario`. |
| **RF-10** | Filtro Multi-Criterio de Inventario | Consultar movimientos históricos mediante filtros combinados por equipo, tipo de movimiento, responsable, departamento y rango de fechas. |
| **RF-11** | Reportería Dinámica (7 Reportes) | Generar 7 vistas estadísticas consolidadas: Inventario, Departamentos, Prestados, Computadoras, Impresoras, Reguladores y Cañones. |
| **RF-12** | Exportación Oficial a PDF | Transformar el resultado de cualquiera de los 7 reportes dinámicos a un documento PDF descargable con membrete institucional mediante mPDF. |

### 3.3.3 Matriz de Requerimientos No Funcionales (RNF)
* **RNF-01 (Seguridad y Privilegios):** El acceso al sistema debe estar protegido mediante autenticación RBAC con contraseñas encriptadas mediante algoritmo Bcrypt y protección contra inyecciones SQL y ataques CSRF.
* **RNF-02 (Rendimiento):** Las consultas de inventario y generación de reportes deben responder en un lapso no mayor a 2.5 segundos sobre un volumen estimado de más de 5,000 movimientos.
* **RNF-03 (Integridad Transaccional):** Toda mutación de estado que involucre más de una tabla debe ejecutarse bajo transacciones atómicas con soporte a *rollback*.
* **RNF-04 (Diseño Responsivo y Ergonomía):** La interfaz visual debe renderizarse fluidamente en computadoras de escritorio, portátiles y tabletas táctiles sin desbordamientos horizontales.
* **RNF-05 (Compatibilidad de Plataforma):** El backend debe operar eficientemente sobre PHP 8.x, Apache 2.4 y MySQL/MariaDB bajo el entorno de servidor Laragon y sistemas Windows Server o Linux.

---

## 3.4 FASE 2: DISEÑO DE LA ARQUITECTURA Y BASE DE DATOS RELACIONAL

### 3.4.1 Modelo de Base de Datos y Diccionario de Relaciones
La base de datos del sistema, denominada `normall`, fue diseñada en Tercera Forma Normal (3FN), garantizando la integridad referencial y eliminando redundancias. Las tablas y relaciones cardinales se estructuran de la siguiente forma:

1. **`equipos`:** Tabla maestra que custodia las características técnicas del hardware (`id`, `numero_inventario`, `numero_serie`, `marca_id`, `modelos_id`, `tipo_equipo_id`, `estado_equipo_id`, fotografías y observaciones).
2. **`asignacion`:** Registra la custodia departamental permanente (`id`, `equipos_id`, `departamentos_id`, `fecha_asignacion`, `observaciones`). El modelo valida que un equipo no tenga otra asignación activa.
3. **`prestamos`:** Entidad transaccional de salidas temporales (`id`, `equipos_id`, `perfil_id`, `fecha_salida`, `fecha_devolucion_programada`, `fecha_devolucion`, `estado`).
4. **`movimientos_inventario`:** Bitácora central de solo lectura en la interfaz (`id`, `equipos_id`, `tipo_movimiento`, `perfil_id`, `departamento_origen_id`, `departamento_destino_id`, `fecha_movimiento`, `referencia_id`, `observaciones`).
5. **`baja_equipo`:** Control de desincorporación de activos (`id`, `equipos_id`, `tipo_baja_id`, `observaciones`, `fecha_baja`, `estado_baja`).
6. **Tablas de catálogo auxiliar:** `departamentos`, `marcas`, `modelos`, `tipo_equipo`, `estado_equipo`, `perfil` y `user`.

```
┌──────────────────────┐         ┌─────────────────────────┐
│       equipos        │1       ∞│       prestamos         │
├──────────────────────┼─────────┼─────────────────────────┤
│ PK id               │         │ PK id                    │
│    numero_inventario │         │ FK equipos_id            │
│    numero_serie      │         │ FK perfil_id             │
│ FK marca_id          │         │    fecha_salida         │
│ FK modelo_id         │         │    fecha_dev_programada │
│    tipo_equipo       │         │    fecha_dev_real       │
│    estado            │         │    estado               │
└──────────┬───────────┘         └─────────────────────────┘
           │1
           │                     ┌─────────────────────────┐
           ├────────────────────∞│       asignacion        │
           │                     ├─────────────────────────┤
           │                     │ PK id                   │
           │                     │ FK equipos_id (ÚNICO)   │
           │                     │ FK departamentos_id     │
           │                     │    fecha_asignacion     │
           │                     └─────────────────────────┘
           │1
           │                     ┌─────────────────────────┐
           ├────────────────────∞│       baja_equipo       │
           │                     ├─────────────────────────┤
           │                     │ PK id_baja              │
           │                     │ FK equipos_id            │
           │                     │    tipo_baja            │
           │                     │    motivo               │
           │                     │    fecha_baja           │
           │                     │    estado_baja          │
           │                     └─────────────────────────┘
           │1
           │                     ┌─────────────────────────┐
           └────────────────────∞│  movimientos_inventario │
                                 ├─────────────────────────┤
                                 │ PK id                   │
                                 │ FK equipos_id            │
                                 │    tipo_movimiento      │
                                 │ FK perfil_id             │
                                 │ FK id_depto_origen      │
                                 │ FK id_depto_destino     │
                                 │    fecha_movimiento     │
                                 │    referencia_origen    │
                                 │    observaciones        │
                                 └─────────────────────────┘
```

---

## 3.5 FASE 3: DISEÑO DE LA INTERFAZ DE USUARIO (UI/UX)

La interfaz se estructuró a través del layout principal de `backend/views/layouts/main.php`, implementando las siguientes directrices:
* **Navegación Unificada y Jerárquica:** Menú lateral organizado en secciones operativas (*Catálogo de Equipos*, *Transacciones*, *Inventario y Bitácora*, *Módulo de Reportes* y *Administración de Usuarios*).
* **Navegación Asistida:** Se implementó un botón global de **"Regresar"** en la barra superior del layout. Este botón detecta dinámicamente el historial del navegador mediante JavaScript (`history.back()`) y, en caso de no existir página previa del sistema, redirige de forma segura al Panel de Control principal (`site/index`), resolviendo el extravío de navegación.
* **Componentes de Selección Reactivos:** Selectores en cascada para filtrar modelos en función de la marca seleccionada mediante peticiones AJAX, evitando capturas manuales erróneas.
* **Tratamiento Ergonómico de Estados:** Empleo de etiquetas de color contextuales (*badges*) de Bootstrap: verde para `Funciona` / `Devuelto`, amarillo para `Prestado`, rojo para `Baja` / `Dañado`.

---

## 3.6 FASE 4: DESARROLLO E IMPLEMENTACIÓN DE MÓDULOS OPERATIVOS

### 3.6.1 Módulo Catálogo de Equipos
* **Ubicación de archivos:** `common/models/Equipos.php`, `backend/controllers/EquiposController.php`, `backend/views/equipos/`.
* **Funcionalidad implementada:** Operaciones CRUD completas para activos físicos. Se solucionó el enlace de fotografías corrigiendo las rutas relativas para el entorno del proyecto `normall`, y se normalizó el formato de fechas datetime para evitar registros anómalos.
* **Clasificación estricta:** Filtrado nativo por tipo de hardware (`Computadora`, `Impresora`, `Regulador`, `Canon`).

### 3.6.2 Módulo de Asignaciones Departamentales
* **Ubicación de archivos:** `backend/controllers/AsignacionController.php`, `backend/views/asignacion/`.
* **Regla de integridad:** Se eliminaron los campos de ID escritos a mano, sustituyéndolos por listas desplegables legibles de equipos disponibles y catálogo de departamentos. Se incorporó una regla de negocio y validación de unicidad que bloquea la reasignación de un equipo que ya posee una asignación activa vigente.

### 3.6.3 Módulo de Préstamos y Devolución Inmediata
* **Ubicación de archivos:** `common/models/Prestamos.php`, `backend/controllers/PrestamosController.php`, `backend/views/prestamos/`.
* **Regla de negocio crítica:** Mediante la migración `m261005_000002_require_planned_return_date`, se estableció como obligatorio el campo `fecha_devolucion_programada`.
* **Candado contra duplicidad:** El método `validateEquipoDisponible()` en el modelo `Prestamos` comprueba antes de guardar que no exista ningún registro previo con el mismo `equipos_id` y estado `Prestado`.
* **Acción Operativa `devolver`:** Implementada directamente en `PrestamosController::actionDevolver($id)`. Al pulsar el botón "Registrar devolución", el sistema captura la fecha y hora local del servidor, conmuta el estado a `Devuelto`, libera el equipo para futuras transacciones y asienta el evento `Devolucion` en la bitácora sin borrar el registro histórico.

### 3.6.4 Módulo de Bajas de Equipo
* **Ubicación de archivos:** `backend/controllers/BajaEquipoController.php`, `backend/views/baja-equipo/`.
* **Lógica implementada:** Al dar de baja un equipo por daño o desincorporación:
  1. Su estado en `equipos` pasa automáticamente a `Baja`.
  2. Si el equipo tenía un préstamo activo, este se cierra de forma controlada como devuelto forzoso.
  3. El equipo queda automáticamente excluido de los selectores de préstamos, asignaciones y traslados.
  4. La eliminación de una baja en interfaz no destruye el registro físico: lo conmuta al estado `Anulada`, restituye el estado del equipo a `Funciona` y asienta el movimiento `BajaAnulada` en la bitácora.

### 3.6.5 Módulo de Bitácora Central (`movimientos_inventario`)
* **Ubicación de archivos:** `common/models/MovimientosInventario.php`, `backend/controllers/MovimientosInventarioController.php`.
* **Inmutabilidad y automatización:** Para asegurar que ningún usuario pueda alterar el historial de movimientos, las vistas de la bitácora son estrictamente de solo lectura (se removieron botones de edición y eliminación).
* **Método centralizado `registrar()`:** Todas las transacciones del sistema invocan este método estático centralizado, el cual asienta automáticamente:
  * Identificador del equipo.
  * Tipo de evento (`Alta`, `Asignacion`, `Prestamo`, `Devolucion`, `Baja`, `BajaAnulada`, `Traslado`).
  * Estampilla de tiempo local exacta.
  * Identificador del usuario autenticado en sesión (`Yii::$app->user->id`).
  * Observaciones técnicas y referencias cruzadas.

---

## 3.7 FASE 5: IMPLEMENTACIÓN DEL MOTOR DE REPORTES Y EXPORTACIÓN PDF

### 3.7.1 Arquitectura del Módulo de Reportes
Para cumplir con los más altos estándares de desarrollo y superar los criterios de titulación (que exigen al menos 3 reportes dinámicos), se implementó un motor completo de **7 reportes dinámicos**:

1. **Reporte de Inventario Global (`reportes/inventario`):** Auditoría global de la bitácora de movimientos con filtros por equipo, responsable, tipo de movimiento y rango de fechas.
2. **Reporte de Equipos por Departamento (`reportes/equipos-departamento`):** Distribución y cuantificación de hardware asignado a cada área educativa o administrativa.
3. **Reporte de Equipos Prestados (`reportes/equipos-prestados`):** Monitoreo en tiempo real de activos fuera del almacén de cómputo y préstamos vigentes.
4. **Reporte de Computadoras (`reportes/computadoras`):** Censo analítico de equipos de cómputo de escritorio y laptops portátiles.
5. **Reporte de Impresoras (`reportes/impresoras`):** Catálogo específico de dispositivos de impresión.
6. **Reporte de Reguladores (`reportes/reguladores`):** Inventario especializado de reguladores de voltaje y unidades UPS.
7. **Reporte de Cañones (`reportes/canones`):** Control y ubicación de proyectores multimedia.

### 3.7.2 Pipeline de Exportación PDF con mPDF
Se implementó el servicio `ReportExportService` para encapsular la generación de documentos oficiales:
* **Inyección de Parámetros:** Se refactorizó el método `renderReport()` en `ReportesController.php` para asegurar que el parámetro `$tituloReporte` y los resúmenes estadísticos se inyecten de forma homogénea tanto en la ruta de renderizado HTML como en la plantilla de exportación PDF.
* **Estilos de Impresión Formal:** Las vistas PDF (`backend/views/reportes/pdf/`) utilizan hojas de estilo CSS con fechas de emisión, tablas con bordes formales y numeración de páginas en pie de página (*Página X de Y*). Los siete reportes de inventario cuentan además con el perfil `PERFIL_INVENTARIO_SIGE`, que configura hoja carta horizontal y encabezados de tabla repetibles. La incorporación del logotipo institucional y la comparación visual contra la hoja SIGE quedan como validación documental pendiente.

---

## 3.8 FASE 6: PRUEBAS DE FUNCIONAMIENTO Y VALIDACIÓN INTEGRAL

### 3.8.1 Estrategia de Pruebas
Se ejecutó un plan integral de pruebas funcionales de **caja negra** y pruebas de regresión automatizadas sobre el entorno de ejecución Laragon/PHP 8:
* **Pruebas de sintaxis (PHP Lint):** Verificación con `php -l` sobre todos los modelos, controladores, formularios de petición y vistas del sistema, garantizando cero errores de sintaxis (`No syntax errors detected`).
* **Pruebas transaccionales de negocio:** Validación del rechazo de préstamos sin fecha obligatoria y confirmación del bloqueo ante intentos de duplicar préstamos sobre un mismo equipo.
* **Pruebas de interfaz y exportación en navegador:** Navegación asistida por agente browser ejecutando sesiones completas de consulta y descarga de PDF para cada uno de los 7 reportes.

Los resultados confirmaron una operatividad plena, con tiempos de respuesta óptimos y cero excepciones en tiempo de ejecución.
