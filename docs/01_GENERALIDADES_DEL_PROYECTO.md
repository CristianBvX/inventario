# CAPÍTULO I: GENERALIDADES DEL PROYECTO

---

## 1.1 INTRODUCCIÓN

En la era contemporánea de la transformación digital, las instituciones de educación superior enfrentan el desafío permanente de administrar de manera rigurosa, eficiente y transparente su infraestructura de tecnologías de la información y comunicaciones (TIC). Los recursos tecnológicos —tales como equipos de cómputo de escritorio, computadoras portátiles, impresoras multifuncionales, dispositivos de protección eléctrica (reguladores y UPS) y proyectores multimedia (cañones)— constituyen activos indispensables para el desarrollo de las actividades docentes, administrativas, de investigación y de extensión pedagógica.

No obstante, en numerosas instituciones educativas del sector público, la gestión y el control de dichos activos físicos se ha venido realizando tradicionalmente mediante mecanismos analógicos, tales como registros manuales en papel, libretas de firmas y hojas de cálculo independientes desarticuladas. Este esquema tradicional resulta vulnerable a la pérdida de información, errores humanos de captura, descontrol en las salidas temporales de equipos, duplicidad de asignaciones y demoras críticas al momento de atender auditorías internas de inventario o deslindar responsabilidades patrimoniales.

Frente a esta problemática, el presente proyecto de Residencia Profesional, titulado **"SIE JDRH - INVENTARIO TRANSACCIONES"**, consiste en el diseño, desarrollo, pruebas e implantación de un sistema integral de información basado en la web, desarrollado bajo el patrón de arquitectura Modelo-Vista-Controlador (MVC) utilizando la plantilla avanzada del framework **Yii 2.0** en **PHP 8** y persistencia en una base de datos relacional **MySQL**. La plataforma centraliza el padrón de activos tecnológicos de la **Escuela Normal Juan de Dios Rodríguez Heredia**, automatiza las transacciones de asignación definitiva, control riguroso de préstamos temporales con fecha de retorno obligatoria, recepción de devoluciones inmediatas, registro histórico inmutable de movimientos en bitácora y una batería de siete reportes dinámicos de nivel gerencial con capacidad de exportación a documentos oficiales en formato PDF.

---

## 1.2 DESCRIPCIÓN DE LA EMPRESA U ORGANIZACIÓN

### 1.2.1 Giro y Actividad Principal
La **Escuela Normal Juan de Dios Rodríguez Heredia** es una institución pública de educación superior dedicada a la formación inicial y continua de profesionales de la educación. Su actividad preponderante es la formación de Licenciados en Educación Primaria Intercultural Bilingüe, con sólidos valores cívicos, pedagógicos, lingüísticos y humanistas, capaces de responder a las demandas educativas y culturales de la región y del país.

### 1.2.2 Ubicación Geográfica y Medios de Contacto
* **Domicilio institucional:** Calle 49 x 14 y 16 #103, Colonia San Francisco, C.P. 97780, Valladolid, Yucatán, México.
* **Teléfono de contacto:** +52 985 856 3799
* **Sitio web oficial:** `normaljuandediosrh.com`
* **Redes sociales institucionales:**
  * Facebook: `EscuelaNormalValladolid`
  * Instagram: `escuelanormalvalladolid`
* **Horario de atención operativa:** Lunes a viernes de 7:00 a.m. a 3:00 p.m. (Sábados y domingos: Cerrado).

### 1.2.3 Misión, Visión y Valores Institucionales
* **Misión:** Somos una institución educativa formadora de licenciados en educación primaria intercultural bilingüe, con un alto sentido de responsabilidad social, ética y compromiso pedagógico, dotados de competencias científicas y didácticas para transformar positivamente el entorno escolar e impulsar la preservación y enriquecimiento de las identidades culturales y lingüísticas originarias.
* **Visión:** Consolidarse como una escuela normal de excelencia académica y liderazgo pedagógico en el sureste mexicano, reconocida por la calidad de sus egresados, la constante actualización de sus procesos académicos, el aprovechamiento integral de las tecnologías de la información y su contribución al fortalecimiento de la educación intercultural.
* **Valores:** Excelencia, Compromiso Social, Respeto a la Diversidad Lingüística y Cultural, Transparencia, Disciplina, Ética Profesional y Trabajo Colaborativo.

### 1.2.4 Estructura Organizacional y Área de Trabajo
El proyecto de desarrollo de software se llevó a cabo físicamente en las instalaciones de la institución, asignado específicamente al **Área de Cómputo y Departamento de Informática**, bajo la asesoría externa del **C. Edgar Manuel Poot Ku**, Auxiliar del Departamento de Informática.

El área de informática es el órgano responsable de brindar soporte técnico, administrar las telecomunicaciones institucionales, supervisar los centros de cómputo para los estudiantes normalistas, mantener la infraestructura de red y custodiar el inventario de hardware y software asignado a todas las direcciones, coordinaciones docentes y departamentos administrativos.

### 1.2.5 Población Objetivo y Beneficiarios
* **Usuarios Administradores y Operadores de Inventario:** Personal técnico del Departamento de Sistemas e Informática y responsables administrativos de recursos materiales, quienes gestionan de manera directa las altas de activos, bajas, asignaciones departamentales y préstamos diarios.
* **Usuarios Internos (Docentes y Jefes de Departamento):** Personal académico y administrativo que solicita equipos para labores de clase, conferencias o eventos académicos, beneficiándose de una entrega ágil y formalmente documentada.
* **Dirección Escolar y Órganos Fiscalizadores:** Autoridades educativas que disponen de información consolidada, transparente y verificable en tiempo real para la toma de decisiones y auditorías de bienes muebles.

---

## 1.3 PROBLEMAS A RESOLVER

### 1.3.1 Diagnóstico de la Situación Actual
A través del análisis operativo realizado en el Departamento de Informática de la Escuela Normal Juan de Dios Rodríguez Heredia, se detectaron deficiencias inherentes al esquema tradicional de gestión de activos:

1. **Descentralización y dispersión de datos:** La información referente a la existencia, ubicación y estado físico de los equipos se encontraba fragmentada en libretas manuales y archivos de Excel individuales, sin sincronización centralizada ni mecanismos de respaldo automático.
2. **Pérdida de trazabilidad en préstamos temporales:** Los préstamos diarios de cañones proyectores, laptops y extensiones a docentes se anotaban en hojas volantes. Frecuentemente no se registraba con precisión la fecha estimada de retorno ni la firma de devolución, propiciando que los equipos permanecieran retenidos sin que el personal de informática conociera su paradero exacto.
3. **Riesgo de extravío y falta de deslinde de responsabilidades:** La ausencia de una bitácora digital e inmutable impedía determinar con certeza quién fue el último usuario responsable de un equipo en caso de daño, deterioro o pérdida.
4. **Vulnerabilidad a asignaciones duplicadas:** Al no existir validaciones de integridad en hojas de cálculo, era posible registrar un mismo equipo como asignado a dos departamentos distintos de manera simultánea.
5. **Inversión excesiva de tiempo en auditorías:** Elaborar reportes de bienes por departamento o filtrar el hardware por tipo (reguladores, impresoras, computadoras) requería jornadas de trabajo manual de varios días para consolidar y cotejar datos físicos contra listas desactualizadas.

### 1.3.2 Priorización de Necesidades Detectadas

| Nivel de Prioridad | Necesidad Operativa Detectada | Solución Implementada en SIE JDRH |
|:---:|---|---|
| **Crítica (1)** | Control transaccional de préstamos y devoluciones con fecha de entrega obligatoria | Módulo de Préstamos y Devolución con candado de un solo préstamo activo por equipo y fecha programada mandatoria. |
| **Crítica (2)** | Trazabilidad histórica auditable e inmutable | Tabla central `movimientos_inventario` que registra automáticamente altas, asignaciones, préstamos, devoluciones, traslados y bajas con estampilla de tiempo y usuario responsable. |
| **Alta (3)** | Catálogo clasificado de hardware con evidencia visual | Módulo de Equipos con clasificación estricta (Computadoras, Impresoras, Reguladores, Cañones), marca, modelo, número de serie y captura de fotografías. |
| **Alta (4)** | Generación inmediata de reportes ejecutivos | Motor dinámico de 7 reportes con filtros y exportación formal a PDF mediante mPDF. |
| **Media (5)** | Seguridad de acceso y control de privilegios | Autenticación de usuarios con cifrado seguro y arquitectura RBAC para restringir operaciones críticas. |

---

## 1.4 OBJETIVOS

### 1.4.1 Objetivo General
Desarrollar el sistema de inventario que permitirá gestionar de manera eficiente la información de los activos físicos mediante el desarrollo de los siguientes módulos: equipos, asignación, devolver, inventario (tabla de movimientos), préstamos, reporte de inventario, reporte de equipo por departamento, reporte de equipo prestado, reporte de computadoras, reporte de impresoras, reporte de reguladores y reporte de cañones; con el fin de optimizar los procesos operativos y mejorar la administración de los recursos tecnológicos en la Escuela Normal Juan de Dios Rodríguez Heredia.

### 1.4.2 Objetivos Específicos
1. **Analizar los requerimientos operativos necesarios** de la totalidad de los módulos del sistema (Equipos, Asignación, Devolver, Inventario, Préstamos y Reportes).
2. **Diseñar la estructura de la base de datos relacional** normalizada para el almacenamiento persistente e íntegro de los módulos operativos, garantizando la trazabilidad histórica mediante una bitácora central de movimientos.
3. **Diseñar las interfaces gráficas y de usuario (pantallas)** limpias, intuitivas y responsivas, tanto operativas como de consulta, para facilitar la interacción de los usuarios sin una curva de aprendizaje compleja.
4. **Desarrollar y programar el catálogo principal** correspondiente al módulo de Equipos, permitiendo altas, bajas, modificaciones, consultas y almacenamiento de fotografías clasificadas por tipo de hardware.
5. **Implementar el motor lógico para gestionar y registrar las operaciones** de los módulos transaccionales: asignación definitiva a departamentos, préstamos temporales, retornos mediante devolución inmediata y registro automático e inmutable en la bitácora de inventario.
6. **Desarrollar la lógica de extracción de datos** para automatizar los siete módulos de salida de información (Reporte de Inventario, Equipos por Departamento, Equipos Prestados, Computadoras, Impresoras, Reguladores y Cañones).
7. **Realizar pruebas integrales de funcionamiento** en un entorno controlado para verificar la exactitud transaccional, validar reglas de negocio (impedir duplicidad de préstamos o asignaciones) y comprobar que los reportes arrojen cifras exactas y exportaciones PDF sin errores.
8. **Documentar el desarrollo e implementación** del sistema de inventario, elaborando la memoria técnica de residencia profesional, el diccionario de datos, manuales y evidencias conforme a los lineamientos del TecNM.

---

## 1.5 JUSTIFICACIÓN

### 1.5.1 Justificación Técnica
Desde la perspectiva de la ingeniería de software, la implementación de **SIE JDRH** representa una evolución tecnológica significativa respecto a herramientas genéricas. La elección de la **plantilla avanzada de Yii 2.0** (`Yii2 Advanced Template`) sobre **PHP 8** provee una sólida arquitectura de capas (`backend`, `frontend`, `common`), asegurando un desacoplamiento claro entre la lógica de negocio y la capa de presentación. 

El uso del patrón **Active Record** y el sistema de migraciones nativo de Yii2 asegura que la base de datos evolucione de manera controlada y versionable, manteniendo la integridad referencial y facilitando la ejecución de transacciones seguras bajo principios ACID (Atomicidad, Consistencia, Aislamiento y Durabilidad). Asimismo, la incorporación de **mPDF** a través de servicios dedicados garantiza la producción estandarizada de documentos digitales listos para impresión oficial, mientras que el diseño responsivo basado en **Bootstrap y AdminLTE** garantiza compatibilidad plena con dispositivos de escritorio y tabletas electrónicas.

### 1.5.2 Justificación Operativa y Administrativa
En el ámbito operativo, el sistema erradica las inconsistencias derivadas del registro manual. Al parametrizar reglas de negocio estrictas —como la prohibición de registrar dos préstamos activos para un mismo equipo, la captura obligatoria de la fecha de devolución programada y la exclusión de equipos dados de baja de cualquier transacción posterior— se eliminan los errores humanos y se garantiza la certidumbre sobre el estado y la disponibilidad real de cada activo.

El tiempo invertido por el personal del Departamento de Informática para la elaboración de inventarios periódicos se reduce drásticamente de varios días a solo segundos, permitiendo obtener estados consolidados con un solo clic.

### 1.5.3 Justificación Institucional y Social
La Escuela Normal Juan de Dios Rodríguez Heredia administra bienes públicos destinados a la formación de docentes indígenas e interculturales. La salvaguarda de estos recursos tecnológicos repercute de forma directa en la calidad educativa que reciben los futuros maestros. El sistema **SIE JDRH** aporta transparencia, rendición de cuentas y disciplina administrativa, garantizando que el equipo informático esté siempre disponible y en óptimas condiciones para las actividades académicas.

---

## 1.6 DELIMITACIÓN Y ALCANCE DEL PROYECTO

### 1.6.1 Delimitación Espacial y Temporal
* **Espacial:** El sistema fue desarrollado e implantado para su uso exclusivo en la Escuela Normal Juan de Dios Rodríguez Heredia, en Valladolid, Yucatán, operando en el entorno de red institucional y servidores locales bajo Laragon/Apache.
* **Temporal:** El desarrollo comprendió el periodo de residencia profesional correspondiente a los meses de agosto a diciembre de 2025, extendiéndose a la fase de pruebas finales y validación en enero de 2026.

### 1.6.2 Alcance Funcional del Sistema
El sistema comprende de manera integral los siguientes componentes:
1. **Módulo de Autenticación y Control de Acceso (RBAC):** Inicio de sesión seguro, control de sesiones y restricción por roles de usuario.
2. **Módulo Catálogo de Equipos:** Gestión completa (CRUD), asociación por marca y modelo, carga y renderizado de fotografías, y clasificación en cuatro categorías: Computadoras, Impresoras, Reguladores y Cañones.
3. **Módulo de Asignaciones Departamentales:** Registro de entrega de equipos a áreas o departamentos con validación estricta de asignación única por equipo.
4. **Módulo de Préstamos:** Salida temporal de activos a personas responsables (docentes, administrativos), con captura mandatoria de fecha estimada de retorno y bloqueo de préstamos múltiples.
5. **Módulo de Devoluciones:** Proceso operativo para recibir equipos prestados, registrando fecha y hora en tiempo real, reintegrando el equipo a disponibilidad y cerrando el ciclo transaccional.
6. **Módulo de Bajas de Equipo:** Registro formal de activos dañados, obsoletos o desincorporados, cerrando automáticamente préstamos pendientes y con opción de anulación auditable.
7. **Módulo de Bitácora Central (`movimientos_inventario`):** Repositorio histórico inmutable que audita cronológicamente todas las operaciones (`Alta`, `Asignacion`, `Prestamo`, `Devolucion`, `Baja`, `BajaAnulada`, `Traslado`).
8. **Módulo de Reportes Dinámicos (7 Reportes):**
   * *Reporte de Inventario Global:* Bitácora filtrable por equipo, movimiento, responsable y rangos de fechas.
   * *Reporte de Equipos por Departamento:* Listado y cuantificación de activos radicados en cada área.
   * *Reporte de Equipos Prestados:* Monitoreo activo de hardware fuera de almacén y préstamos pendientes.
   * *Reporte de Computadoras:* Catálogo analítico de PCs de escritorio y laptops.
   * *Reporte de Impresoras:* Listado especializado de dispositivos de impresión.
   * *Reporte de Reguladores:* Censo de equipos de protección y respaldo eléctrico.
   * *Reporte de Cañones:* Control de proyectores multimedia.
   * *Exportación PDF:* Generación y descarga de documentos membretados para cada uno de los 7 reportes.
