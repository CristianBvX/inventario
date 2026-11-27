# CAPÍTULO II: MARCO TEÓRICO

---

## 2.1 METODOLOGÍAS DE DESARROLLO DE SOFTWARE

El desarrollo de software profesional exige la aplicación disciplinada de modelos de ciclo de vida que garanticen la calidad del producto, la previsibilidad en los tiempos de entrega y el cumplimiento riguroso de los requerimientos de la organización cliente. 

### 2.1.1 Modelo en Cascada Iterativo (Iterative Waterfall)
Para el desarrollo del sistema **SIE JDRH**, se adoptó una adaptación del **Modelo en Cascada Iterativo**, complementado con prácticas del **Proceso Unificado de Desarrollo de Software**. A diferencia de la cascada clásica lineal y estricta propuesta originalmente por Royce (1970) —la cual no admite retrocesos entre fases—, el enfoque iterativo permite descomponer el proyecto en fases secuenciales de alto nivel (Análisis, Diseño, Implementación, Pruebas y Despliegue), admitiendo ciclos de retroalimentación controlados entre etapas inmediatas.

Este enfoque metodológico resultó idóneo para la residencia profesional en la Escuela Normal Juan de Dios Rodríguez Heredia debido a que:
1. Los requerimientos operativos y el alcance estaban claramente delimitados desde el anteproyecto institucional.
2. Permitía consolidar y validar la arquitectura base (catálogo de equipos y base de datos) antes de programar las operaciones transaccionales más complejas (préstamos, devoluciones y bitácora).
3. Cada ciclo de implementación culminaba con pruebas unitarias y de integración inmediatas, evitando el arrastre de inconsistencias lógicas a las etapas posteriores de reportes y exportación PDF.

---

## 2.2 PATRÓN ARQUITECTÓNICO MODELO-VISTA-CONTROLADOR (MVC)

El patrón arquitectónico **Modelo-Vista-Controlador (MVC)**, formulado originalmente por Trygve Reenskaug en 1979 para el entorno Smalltalk y posteriormente adaptado a las aplicaciones web modernas, establece una estricta separación de responsabilidades entre la lógica de negocio, la presentación visual y el control del flujo de la aplicación.

```
       [ Petición HTTP / Usuario ]
                   │
                   ▼
       ┌────────────────────────┐
       │      CONTROLADOR       │ ◄─── Recibe la solicitud, valida la acción,
       └───────────┬────────────┘      coordina modelos y servicios
                   │
         ┌─────────┴─────────┐
         ▼                   ▼
┌──────────────────┐   ┌──────────────────┐
│      MODELO      │   │      VISTA       │
│  (ActiveRecord   │   │  (HTML, PHP,     │
│   Lógica y BD)   │   │   Bootstrap,     │
└──────────────────┘   │   mPDF render)   │
                       └─────────┬────────┘
                                 │
                                 ▼
                     [ Respuesta HTTP / PDF ]
```

### 2.2.1 El Modelo (Model)
El Modelo representa los datos de la aplicación y encapsula toda la lógica de negocio, reglas de validación, relaciones entre entidades e interacciones con el motor de base de datos. En el sistema SIE JDRH, los modelos (como `Equipos`, `Prestamos`, `MovimientosInventario` y `Asignacion`) implementan el patrón *Active Record*, asegurando que los objetos en memoria mapeen directamente a registros de la base de datos MySQL, validando automáticamente la obligatoriedad de campos, tipos de datos y restricciones de negocio antes de persistir cualquier registro.

### 2.2.2 La Vista (View)
La Vista es responsable de generar la representación visual de los datos para el usuario final. En la arquitectura web, las vistas se componen de plantillas en lenguaje PHP combinadas con marcado semántico HTML5, estilos CSS3 estructurados con Bootstrap y widgets interactivos. Las vistas son pasivas: no ejecutan consultas directas a la base de datos ni procesan lógica de decisión; simplemente reciben la información procesada por el controlador y la presentan de forma ordenada y accesible.

### 2.2.3 El Controlador (Controller)
El Controlador actúa como intermediario y orquestador entre el Modelo y la Vista. Recibe las peticiones HTTP enviadas por los usuarios (a través de métodos `GET` o `POST`), extrae y desinfecta los parámetros recibidos, invoca los métodos pertinentes de los modelos o servicios auxiliares y, finalmente, selecciona y renderiza la vista correspondiente (o canaliza la respuesta hacia el servicio de exportación de documentos PDF).

---

## 2.3 FRAMEWORK DE DESARROLLO WEB YII 2.0 (PLANTILLA AVANZADA)

**Yii** (cuyo significado acrónimo proviene de *"Yes It Is!"*) es un framework de código abierto de alto rendimiento para el lenguaje PHP, diseñado específicamente para el desarrollo rápido y estructurado de aplicaciones web empresariales. 

### 2.3.1 Arquitectura de Tres Niveles de Yii2 Advanced Template
Para el proyecto SIE JDRH se seleccionó la **plantilla avanzada de Yii2** (`yii2-advanced-app`), la cual organiza el proyecto en tres entornos claramente diferenciados:

1. **`common/` (Capa Común):** Contiene los modelos base (`ActiveRecord`), clases de soporte, configuraciones globales y componentes compartidos que son utilizados simultáneamente tanto por el backend como por el frontend o por comandos de consola CLI.
2. **`backend/` (Capa Administrativa):** Contiene los controladores, vistas, modelos de búsqueda (`SearchModels`) y servicios de reporte destinados a los administradores y operadores del sistema de inventario. En esta capa se concentran las pantallas de captura de hardware, transacciones de préstamo, devoluciones y los 7 módulos de reportería oficial.
3. **`frontend/` (Capa Pública / Institucional):** Aloja la interfaz orientada a usuarios generales o módulos de consulta pública, garantizando que el entorno administrativo no exponga rutas críticas de manera innecesaria.
4. **`console/` (Capa de Consola):** Proporciona utilerías de línea de comandos para la ejecución de migraciones automáticas (`yii migrate`), tareas programadas y rutinas de mantenimiento del sistema.

### 2.3.2 El Patrón Active Record en Yii2
El framework implementa una de las realizaciones más robustas del patrón **Active Record** de Martin Fowler. En este patrón, cada tabla de la base de datos se asocia a una clase PHP que extiende de `yii\db\ActiveRecord`. Una instancia de dicha clase representa una fila específica de la tabla.

Entre las principales ventajas implementadas en SIE JDRH se destacan:
* **Método `rules()`:** Define de forma declarativa las reglas de validación (campos requeridos, tipos numéricos, rangos de fechas, validadores personalizados y filtros de unicidad).
* **Manejo de Relaciones Relacionales:** Métodos `hasOne()` y `hasMany()` que posibilitan consultas optimizadas con carga ansiosa (*eager loading*) mediante `with()`, evitando el problema de rendimiento conocido como $N+1$ consultas.
* **Transacciones de Base de Datos:** Capacidad de agrupar múltiples operaciones de inserción y actualización bajo un bloque transaccional atómico:
  ```php
  $transaction = Yii::$app->db->beginTransaction();
  try {
      // 1. Guardar o actualizar préstamo
      // 2. Registrar en bitácora movimientos_inventario
      $transaction->commit();
  } catch (\Exception $e) {
      $transaction->rollBack();
      throw $e;
  }
  ```

### 2.3.3 Sistema de Migraciones de Base de Datos
Yii2 incorpora un sistema nativo de migraciones que funciona como un control de versiones estructurado para la base de datos. Cada cambio en el esquema (creación de tablas, adición de columnas, claves foráneas e índices) se codifica en una clase con métodos `safeUp()` y `safeDown()`.

En el desarrollo de SIE JDRH, este mecanismo garantizó que la estructura de la base de datos fuera completamente reproducible y versionable en Git, destacando migraciones fundamentales tales como:
* `m261005_000001_create_prestamos_table`: Creación estructurada de la entidad de préstamos.
* `m261005_000002_require_planned_return_date`: Parametrización obligatoria de la fecha de devolución programada.
* `m261012_000003_create_movimientos_inventario_table`: Estructuración de la bitácora histórica inmutable.
* `m261012_000004_add_baja_estado_equipo`: Incorporación del estado operativo `Baja` en el catálogo de hardware.

---

## 2.4 CONTROL DE ACCESO BASADO EN ROLES (RBAC) Y SEGURIDAD WEB

La seguridad de la información constituye un requisito de primer orden para salvaguardar la integridad de los activos tecnológicos institucionales.

### 2.4.1 Modelo de Control de Acceso RBAC (Role-Based Access Control)
Yii2 implementa el estándar NIST de Control de Acceso Basado en Roles mediante su componente `PhpManager` o `DbManager`. Bajo este modelo:
* **Usuarios:** Entidades individuales que se autentican en la plataforma con credenciales únicas.
* **Roles:** Agrupaciones lógicas de permisos (por ejemplo: *Administrador de TI*, *Operador de Inventario*, *Usuario de Consulta*).
* **Permisos:** Acciones granulares que pueden ejecutarse en el sistema (por ejemplo: `crearEquipo`, `registrarPrestamo`, `anularBaja`, `exportarReportePdf`).

El sistema utiliza las tablas estructuradas `auth_item`, `auth_item_child`, `auth_assignment` y `auth_rule` para verificar en tiempo de ejecución, mediante filtros `AccessControl` en cada controlador, que únicamente los usuarios autorizados tengan acceso a las acciones críticas.

### 2.4.2 Mecanismos de Cifrado y Mitigación de Vulnerabilidades
Para garantizar el cumplimiento de los estándares de la OWASP (Open Web Application Security Project), el sistema incorpora:
1. **Hashing Criptográfico de Contraseñas:** Se emplea el algoritmo **Bcrypt** con costo adaptativo mediante el componente `Yii::$app->security->generatePasswordHash()`, impidiendo el almacenamiento o descifrado de credenciales en texto plano.
2. **Protección contra CSRF (Cross-Site Request Forgery):** Todas las solicitudes de mutación de estado (`POST`, `PUT`, `DELETE`) exigen la validación de un token criptográfico efímero generado por sesión.
3. **Mitigación de Inyección SQL:** Todas las consultas a la base de datos se ejecutan a través de la capa PDO de Yii2 con sentencias preparadas y vinculación estricta de parámetros (*parameter binding*).
4. **Prevención de XSS (Cross-Site Scripting):** La salida de variables ingresadas por el usuario hacia las vistas se somete a codificación HTML mediante el helper `Html::encode()`.

---

## 2.5 SISTEMAS DE GESTIÓN DE BASES DE DATOS RELACIONALES (RDBMS) Y NORMALIZACIÓN

### 2.5.1 Principios ACID y Modelo Relacional
El sistema SIE JDRH utiliza el motor relacional **MySQL/MariaDB** configurado bajo el motor de almacenamiento transaccional **InnoDB**. Las operaciones críticas del inventario se rigen bajo los principios ACID:
* **Atomicidad:** Si una transacción (por ejemplo, registrar un préstamo y asentar su correspondiente registro en la bitácora) falla en alguno de sus pasos, se revierte por completo (*rollback*).
* **Consistencia:** Las reglas de integridad y restricciones de clave foránea se respetan en todo momento.
* **Aislamiento:** Las transacciones concurrentes no interfieren entre sí.
* **Durabilidad:** Una vez confirmada una transacción (*commit*), los datos permanecen registrados de forma permanente en almacenamiento no volátil.

### 2.5.2 Proceso de Normalización Aplicado
El esquema de la base de datos fue normalizado hasta la **Tercera Forma Normal (3FN)**:
* **Primera Forma Normal (1FN):** Eliminación de grupos repetitivos y aseguramiento de atomicidad en todos los atributos (números de serie, marcas, modelos, fechas y horas).
* **Segunda Forma Normal (2FN):** Eliminación de dependencias parciales; cada atributo no clave depende funcionalmente de la totalidad de la clave primaria.
* **Tercera Forma Normal (3FN):** Eliminación de dependencias transitivas; los atributos descriptivos de departamentos, marcas y usuarios se separaron en sus tablas maestras correspondientes (`departamentos`, `marca`, `modelo`, `perfil`), referenciándose mediante claves foráneas íntegras.

---

## 2.6 MOTOR DE GENERACIÓN Y EXPORTACIÓN DE DOCUMENTOS PDF

En el contexto administrativo de la Escuela Normal, los reportes no solo deben visualizarse en pantalla, sino que deben imprimirse formalmente para ser firmados por los auditores y jefes de departamento.

### 2.6.1 Integración de mPDF y Capa de Abstracción de Servicios
Para la generación dinámica de documentos portables se utilizó la biblioteca **mPDF**, un paquete de PHP ampliamente reconocido por su capacidad para interpretar código HTML y hojas de estilo CSS avanzadas, transformándolas fielmente en documentos PDF conforme al estándar ISO 32000-1.

A nivel de arquitectura de software, se evitó acoplar la librería mPDF de forma rígida dentro de los controladores. En su lugar, se implementó el patrón de diseño de **Capa de Servicios** mediante la clase `ReportExportService` y `ReportesService`:
1. El controlador recibe los parámetros del filtro y valida la solicitud con un objeto de formulario (`ReportRequest`).
2. El servicio de reportes ejecuta la consulta optimizada y calcula los totales y resúmenes estadísticos.
3. Se renderiza una plantilla de vista especializada para PDF (`views/reportes/pdf/`).
4. El servicio `ReportExportService` recibe el HTML generado, aplica los encabezados institucionales, pie de página con paginación dinámica y número de serie del reporte, y emite el flujo binario con las cabeceras HTTP adecuadas (`Content-Type: application/pdf`).

---

## 2.7 PRINCIPIOS DE DISEÑO RESPONSIVO Y EXPERIENCIA DE USUARIO (UX/UI)

### 2.7.1 Diseño Centrado en el Usuario (User-Centered Design)
Las interfaces de SIE JDRH fueron concebidas bajo los principios de usabilidad, ergonomía visual y accesibilidad web. Considerando que los operadores del área de cómputo atienden solicitudes presenciales continuas, el diseño prioriza la reducción de pasos de captura, el uso de selectores predictivos con autocompletado y una navegación jerárquica clara.

### 2.7.2 Framework Bootstrap y Plantilla AdminLTE
La capa visual se apoya en el framework **Bootstrap** integrado con el tema administrativo **AdminLTE**, ofreciendo:
* **Sistema de rejilla flexible (Grid System):** Distribución fluida de elementos en 12 columnas que se adapta automáticamente a monitores de escritorio de alta resolución, equipos portátiles y tabletas.
* **Componentes de interfaz ricos:** Tablas de datos con paginación asíncrona, alertas contextuales (*flash messages* de éxito, advertencia y error), modales de confirmación para acciones destructivas y botones con iconografía FontAwesome que clarifican la acción a ejecutar.
* **Consistencia visual y navegación persistente:** Barra lateral de navegación con menús desplegables para módulos de catálogo, transacciones, inventario y reportes, complementada con un botón global de retorno rápido implementado para no perder el contexto de trabajo.

---

## 2.8 CONTROL DE VERSIONES CON GIT Y REPOSITORIOS EN LA NUBE

En estricto apego a los criterios de titulación 2025 de la Academia de Ingeniería en Sistemas Computacionales, el ciclo de vida del código fuente de SIE JDRH se gestionó obligatoriamente mediante el sistema de control de versiones distribuido **Git**.

El uso de Git aportó las siguientes ventajas esenciales:
1. **Trazabilidad histórica completa:** Cada modificación, refactorización o corrección de defectos se registró mediante *commits* descriptivos y atómicos, documentando la evolución cronológica del sistema.
2. **Aislamiento de funcionalidades:** Permitió el trabajo seguro en ramas específicas para el desarrollo de módulos complejos (como la bitácora y la integración de reportes PDF) sin desestabilizar la rama principal de producción.
3. **Respaldo y reproducibilidad:** El repositorio garantiza que el código, las migraciones de base de datos y la documentación técnica puedan desplegarse de manera idéntica en cualquier servidor de la organización.
