# CAPÍTULO IV: RESULTADOS

---

## 4.1 PANTALLAS E INTERFACES FINALES DEL SISTEMA OPERATIVO

El desarrollo del sistema **SIE JDRH - Inventario transacciones** culminó en una suite de software completamente operativa, alojada bajo la plantilla avanzada de Yii 2.0 y accesible a través del entorno administrativo (`backend/web/index.php`). A continuación se detallan las interfaces resultantes y su comportamiento técnico:

### 4.1.1 Panel de Control Principal (Dashboard)
* **Ruta de acceso:** `index.php?r=site/index`
* **Descripción funcional:** Constituye la pantalla de bienvenida del entorno administrativo. Proporciona una visión ejecutiva del estado general del inventario, accesos directos a las operaciones frecuentes y métricas consolidadas de hardware disponible, préstamos activos y movimientos recientes. Incorpora la barra superior con información del usuario autenticado, botón de cierre de sesión seguro y el componente global de navegación asistida ("Regresar").

### 4.1.2 Catálogo Maestro de Equipos y Hardware
* **Ruta de acceso:** `index.php?r=equipos/index`
* **Vistas asociadas:** `backend/views/equipos/index.php`, `_form.php`, `view.php`.
* **Características de la interfaz:**
  * **Listado interactivo (GridView):** Presenta el padrón completo de hardware con paginación y ordenamiento por número de inventario, número de serie, tipo de equipo, marca, modelo y estado del equipo (`Funciona`, `Dañado`, `Baja`).
  * **Formulario asistido:** Al seleccionar una marca comercial, una petición AJAX actualiza de forma reactiva el selector de modelos compatibles, impidiendo asociaciones inconsistentes.
  * **Manejo de fotografías:** Permite la carga de archivos de imagen JPG/PNG con almacenamiento en el directorio público del servidor web y previsualización en miniatura dentro del detalle del activo.
  * **Control de zona horaria:** Las marcas de tiempo de alta y actualización se normalizan bajo el formato estándar ISO `YYYY-MM-DD HH:MM:SS` para la zona horaria de México/Mérida.

### 4.1.3 Módulo de Asignaciones Departamentales
* **Ruta de acceso:** `index.php?r=asignacion/index`
* **Vistas asociadas:** `backend/views/asignacion/index.php`, `_form.php`, `view.php`.
* **Características de la interfaz:**
  * **Sustitución de identificadores numéricos:** Se eliminaron las cajas de texto de captura manual de IDs, implementando selectores desplegables de búsqueda rápida por número de inventario legible y nombre oficial del departamento.
  * **Validación de asignación única:** El formulario incluye una validación que bloquea el registro si el equipo seleccionado ya cuenta con una asignación activa en otra área, notificando al usuario mediante un mensaje de advertencia.

### 4.1.4 Módulo Transaccional de Préstamos y Devolución Inmediata
* **Ruta de acceso:** `index.php?r=prestamos/index`
* **Vistas asociadas:** `backend/views/prestamos/index.php`, `_form.php`, `view.php`.
* **Características de la interfaz:**
  * **Captura de préstamo con fecha programada mandatoria:** El formulario exige seleccionar el equipo disponible, el responsable y la fecha y hora estimada de retorno (`fecha_devolucion_programada`). Si se intenta omitir la fecha, el validador cliente/servidor detiene la sumisión con un mensaje de alerta.
  * **Bloqueo de equipo prestado:** Solo se despliegan en la lista aquellos activos cuyo estado operativo sea `Funciona` y que no se encuentren actualmente en estatus `Prestado`.
  * **Acción Operativa "Registrar Devolución":** Tanto en la columna de acciones del listado como en la vista de detalle de cualquier préstamo activo, se muestra de manera prominente el botón verde **"Registrar Devolución"**. Al ser presionado por el operador:
    1. Se ejecuta una petición `POST` segura hacia `prestamos/devolver`.
    2. El sistema estampa automáticamente la fecha y hora local del retorno.
    3. El estado del préstamo cambia a `Devuelto`.
    4. El equipo queda liberado de inmediato en el catálogo para futuros préstamos o asignaciones.
    5. Se genera de forma desatendida el registro correspondiente en la bitácora histórica.
    6. El botón de devolución desaparece automáticamente para dicho registro.

### 4.1.5 Módulo de Bajas de Equipo
* **Ruta de acceso:** `index.php?r=baja-equipo/index`
* **Vistas asociadas:** `backend/views/baja-equipo/index.php`, `_form.php`.
* **Características de la interfaz:**
  * **Registro controlado:** Permite registrar la desincorporación de hardware por obsolescencia, daño irreparable o extravío. El estado del activo conmuta a `Baja` y se cancelan los préstamos que tuviera asociados.
  * **Anulación auditable:** Al pulsar la opción de eliminar una baja, el sistema no borra el registro de la base de datos; conmuta su estado a `Anulada`, devuelve el equipo al estado `Funciona` y asienta el evento `BajaAnulada` en la bitácora con fines de auditoría.

### 4.1.6 Módulo de Bitácora Central de Movimientos (`movimientos_inventario`)
* **Ruta de acceso:** `index.php?r=movimientos-inventario/index`
* **Vistas asociadas:** `backend/views/movimientos-inventario/index.php`, `view.php`.
* **Características de la interfaz:**
  * **Inmutabilidad absoluta:** Interfaz de solo lectura protegida sin botones de edición o borrado.
  * **Trazabilidad cronológica:** Listado tabular con filtros de búsqueda rápida por número de inventario del equipo, tipo de transacción (`Alta`, `Asignacion`, `Prestamo`, `Devolucion`, `Baja`, `BajaAnulada`, `Traslado`), departamento origen/destino, responsable institucional y rango de fechas.

---

## 4.2 VERIFICACIÓN Y SALIDAS DE LOS 7 REPORTES DINÁMICOS

Para satisfacer plenamente los criterios de titulación 2025 de la Academia de Sistemas Computacionales (que demandan un mínimo de 3 reportes dinámicos con análisis y exportación imprimible), el sistema SIE JDRH cuenta con **7 reportes dinámicos especializados** probados y certificados:

### Tabla 4.1: Catálogo de Reportes Dinámicos Desarrollados y Validados

| # | Nombre del Reporte | Ruta Web | Filtros Disponibles | Salida PDF | Resultado de Prueba |
|:---:|---|---|---|:---:|:---:|
| **1** | **Reporte de Inventario Global** | `r=reportes/inventario` | Equipo, Tipo de Movimiento, Responsable, Fechas (Desde / Hasta) | ✅ Sí | 15 movimientos verificados, exportación PDF conforme. |
| **2** | **Equipos por Departamento** | `r=reportes/equipos-departamento` | Departamento, Tipo de equipo | ✅ Sí | Cuantifica y agrupa activos por área institucional. |
| **3** | **Equipos Prestados** | `r=reportes/equipos-prestados` | Responsable, Tipo de equipo | ✅ Sí | Monitorea activos fuera de almacén y préstamos activos. |
| **4** | **Reporte de Computadoras** | `r=reportes/computadoras` | Departamento, Estado del equipo | ✅ Sí | Filtra computadoras de escritorio y laptops. |
| **5** | **Reporte de Impresoras** | `r=reportes/impresoras` | Departamento, Estado del equipo | ✅ Sí | Censo de dispositivos de impresión. |
| **6** | **Reporte de Reguladores** | `r=reportes/reguladores` | Departamento, Estado del equipo | ✅ Sí | Dispositivos de protección eléctrica. |
| **7** | **Reporte de Cañones (Proyectores)** | `r=reportes/canones` | Departamento, Estado del equipo | ✅ Sí | Proyectores multimedia. |

### 4.2.1 Proceso de Generación y Calidad del Documento PDF
Al presionar el botón **"Exportar PDF"** ubicado en la cabecera de cada reporte:
1. El controlador `ReportesController` detecta el parámetro `format=pdf`.
2. Se inyecta la variable global `$tituloReporte`, los parámetros de búsqueda y los datos procesados.
3. El motor **mPDF** compila la vista especializada (`backend/views/reportes/pdf/`) aplicando estilos tipográficos formales, tablas de ancho completo (`100%`), fecha y hora de emisión, resumen estadístico de totales y pie de página con foliado. En los siete reportes de inventario se aplica además el perfil horizontal `PERFIL_INVENTARIO_SIGE`; el logotipo institucional y la comparación visual con la hoja original quedan pendientes de validación.

---

## 4.3 DICCIONARIO DE DATOS Y MODELO FÍSICO FINAL

A continuación se documenta la estructura física de las principales tablas del sistema implementadas en la base de datos `normall`:

### Tabla 4.2: Diccionario de Datos — Tabla `equipos`
* **Propósito:** Almacena el padrón maestro de activos físicos de hardware tecnológico.

| Campo | Tipo | Nulo | Clave | Valor por Defecto | Descripción |
|---|---|:---:|:---:|:---:|---|
| `id` | INT(11) | NO | PK | Auto_increment | Identificador único del equipo. |
| `numero_inventario` | VARCHAR(50) | NO | - | NULL | Código patrimonial o número de inventario interno. |
| `numero_serie` | VARCHAR(100) | SÍ | - | NULL | Número de serie asignado por el fabricante. |
| `marca_id` | INT(11) | NO | FK | NULL | Clave foránea referenciando a tabla `marca`. |
| `modelo_id` | INT(11) | NO | FK | NULL | Clave foránea referenciando a tabla `modelo`. |
| `tipo_equipo` | ENUM | NO | - | 'Computadora' | Categoría: `Computadora`, `Impresora`, `Regulador`, `Canon`. |
| `estado` | ENUM | NO | - | 'Funciona' | Estado operativo: `Funciona`, `Dañado`, `Baja`. |
| `foto` | VARCHAR(255) | SÍ | - | NULL | Ruta relativa de la fotografía digital del equipo. |
| `created_at` | DATETIME | SÍ | - | CURRENT_TIMESTAMP | Fecha y hora de alta en el sistema. |
| `updated_at` | DATETIME | SÍ | - | NULL | Fecha y hora de la última modificación. |

### Tabla 4.3: Diccionario de Datos — Tabla `prestamos`
* **Propósito:** Registra las transacciones de salida y retorno temporal de activos.

| Campo | Tipo | Nulo | Clave | Valor por Defecto | Descripción |
|---|---|:---:|:---:|:---:|---|
| `id_prestamo` | INT(11) | NO | PK | Auto_increment | Identificador único del préstamo. |
| `equipos_id` | INT(11) | NO | FK | NULL | Clave foránea referenciando a `equipos(id)`. |
| `perfil_id` | INT(11) | NO | FK | NULL | Clave foránea referenciando a `perfil(id)`. |
| `fecha_salida` | DATETIME | NO | - | CURRENT_TIMESTAMP | Fecha y hora en que el equipo sale en préstamo. |
| `fecha_devolucion_programada` | DATETIME | NO | - | NULL | Fecha y hora compromiso obligatoria de devolución. |
| `fecha_devolucion_real` | DATETIME | SÍ | - | NULL | Fecha y hora exacta en que se registró el retorno. |
| `estado` | ENUM | NO | - | 'Prestado' | Estado transaccional: `Prestado`, `Devuelto`. |
| `observaciones` | TEXT | SÍ | - | NULL | Notas adicionales de entrega o recepción del equipo. |

### Tabla 4.4: Diccionario de Datos — Tabla `asignacion`
* **Propósito:** Asocia de forma permanente un equipo a un departamento institucional.

| Campo | Tipo | Nulo | Clave | Valor por Defecto | Descripción |
|---|---|:---:|:---:|:---:|---|
| `id` | INT(11) | NO | PK | Auto_increment | Identificador único de la asignación. |
| `equipos_id` | INT(11) | NO | UNI/FK | NULL | Clave foránea única a `equipos` (impide duplicidad activa). |
| `departamentos_id` | INT(11) | NO | FK | NULL | Clave foránea referenciando a `departamentos`. |
| `fecha_asignacion` | DATETIME | NO | - | CURRENT_TIMESTAMP | Fecha formal de entrega al área. |
| `observaciones` | TEXT | SÍ | - | NULL | Justificación u observaciones de la asignación. |

### Tabla 4.5: Diccionario de Datos — Tabla `movimientos_inventario`
* **Propósito:** Bitácora histórica inmutable que audita todos los eventos del ciclo de vida del hardware.

| Campo | Tipo | Nulo | Clave | Valor por Defecto | Descripción |
|---|---|:---:|:---:|:---:|---|
| `id` | INT(11) | NO | PK | Auto_increment | Identificador único del movimiento de bitácora. |
| `equipos_id` | INT(11) | NO | FK | NULL | Clave foránea del equipo involucrado. |
| `tipo_movimiento` | ENUM | NO | MUL | NULL | Evento: `Alta`, `Asignacion`, `Prestamo`, `Devolucion`, `Baja`, `BajaAnulada`, `Traslado`. |
| `perfil_id` | INT(11) | SÍ | FK | NULL | Perfil del usuario o responsable que ejecutó la acción. |
| `departamento_origen_id` | INT(11) | SÍ | FK | NULL | Departamento de procedencia (en traslados). |
| `departamento_destino_id` | INT(11) | SÍ | FK | NULL | Departamento receptor (en asignaciones y traslados). |
| `fecha_movimiento` | DATETIME | NO | - | CURRENT_TIMESTAMP | Estampilla de tiempo inmutable del evento. |
| `referencia_id` | INT(11) | SÍ | - | NULL | Identificador relacionado con el registro de origen. |
| `observaciones` | TEXT | SÍ | - | NULL | Detalle narrativo del movimiento generado. |

---

## 4.4 MANUALES ESENCIALES DEL SISTEMA

### 4.4.1 Manual de Instalación y Despliegue Técnico
1. **Requerimientos de Entorno:**
   * Servidor Web Apache 2.4 o Nginx.
   * Lenguaje PHP versión 8.0, 8.1 o superior con extensiones activas: `pdo_mysql`, `mbstring`, `gd`, `fileinfo`.
   * Gestor de Base de Datos MySQL 5.7+ o MariaDB 10.4+.
   * Gestor de paquetes Composer 2.x.
   * Entorno integrado Laragon (recomendado para despliegue en Windows).
2. **Puesta en Marcha:**
   * Clonar el repositorio del proyecto en la raíz web: `c:\laragon\www\normall`.
   * Configurar los parámetros de conexión de base de datos en `common/config/main-local.php`:
     ```php
     'db' => [
         'class' => 'yii\db\Connection',
         'dsn' => 'mysql:host=localhost;dbname=normall',
         'username' => 'root',
         'password' => '',
         'charset' => 'utf8',
     ],
     ```
   * Ejecutar la inicialización del entorno: `php init --env=Development --overwrite=n`.
   * Aplicar todas las migraciones estructuradas: `php yii migrate --interactive=0`.
   * Acceder al sistema en: `http://localhost/normall/backend/web/index.php`.

### 4.4.2 Manual de Usuario Operativo
* **Inicio de Sesión:** Ingrese sus credenciales autorizadas en la pantalla de acceso.
* **Alta de Equipo:** Diríjase a *Catálogo de Equipos* > *Crear Equipo*. Seleccione el tipo de hardware, marque la casilla de marca para cargar dinámicamente los modelos, capture el número de inventario, número de serie y adjunte una fotografía representativa. Al guardar, el sistema generará automáticamente un movimiento `Alta` en la bitácora.
* **Asignación Departamental:** Seleccione *Transacciones* > *Asignaciones* > *Nueva Asignación*. Escoja el equipo disponible y el departamento de destino. Si el equipo ya está asignado a otra área, el sistema rechazará la acción protegiendo la integridad.
* **Préstamo Temporal:** En *Transacciones* > *Préstamos* > *Crear Préstamo*, elija el hardware, el responsable y capture obligatoriamente la fecha programada de retorno. Al confirmar, el equipo queda en estado `Prestado` y bloqueado contra préstamos simultáneos.
* **Devolución de Hardware:** En la tabla de préstamos, localice el registro activo y presione el botón verde **"Registrar Devolución"**. El sistema actualizará el estatus a `Devuelto`, estampará la hora de retorno y liberará el activo en el inventario.
* **Consultas y Reportes Oficiales:** Diríjase a *Módulo de Reportes*. Escoja el reporte deseado (Inventario, Por Departamento, Prestados, Computadoras, etc.), aplique los filtros de búsqueda requeridos y presione el botón **"Exportar PDF"** para obtener el documento oficial descargable listo para firma y auditoría.
