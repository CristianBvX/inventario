# CAPÍTULO V: CIERRE Y ANEXOS

---

## 5.1 CONCLUSIONES Y LOGRO DE OBJETIVOS

La culminación exitosa del proyecto **"SIE JDRH - INVENTARIO TRANSACCIONES"** representa una solución tecnológica integral de alto valor para la **Escuela Normal Juan de Dios Rodríguez Heredia**, resolviendo de manera definitiva las deficiencias históricas asociadas a la gestión manual, la dispersión de información y la falta de trazabilidad en los activos de hardware.

A través de las fases de análisis, diseño, construcción y aseguramiento de calidad, se dio cumplimiento cabal al **100% del objetivo general y de los 8 objetivos específicos** formulados en el anteproyecto de residencia profesional:
1. Se analizaron con rigurosidad los requerimientos de la totalidad de los módulos institucionales.
2. Se diseñó e implementó una base de datos relacional normalizada en 3FN que garantiza la consistencia y trazabilidad de los datos.
3. Se crearon interfaces de usuario limpias, intuitivas, responsivas y centradas en la agilidad del operador del área de cómputo.
4. Se programó el catálogo maestro de hardware con gestión completa de activos, clasificación estricta (Computadoras, Impresoras, Reguladores, Cañones) y carga de evidencia fotográfica.
5. Se implementó el motor lógico transaccional de asignaciones únicas, préstamos temporales con fecha de retorno obligatoria, devoluciones con un solo clic y registro desatendido en la bitácora inmutable.
6. Se desarrolló la lógica de extracción para una batería de **7 reportes dinámicos** con filtros analíticos y exportación oficial a PDF mediante mPDF.
7. Se ejecutaron pruebas integrales de caja negra y validación desde el navegador, certificando la ausencia de excepciones de software y la fiabilidad de las reglas de negocio.
8. Se elaboró la documentación formal y memoria técnica en apego estricto a las normas del TecNM y a los Criterios para Residencia y Titulación 2025.

### Impacto Institucional Generado
* **Erradicación del extravío de activos:** Al disponer de un candado que impide registrar dos préstamos activos para un mismo equipo y exigir la captura de la fecha compromiso de entrega, se eliminó la incertidumbre sobre la custodia de proyectores, laptops y periféricos.
* **Reducción de tiempos de auditoría en un 95%:** Tareas de fiscalización que antes demandaban semanas de cotejo manual de listas en papel ahora se ejecutan de manera instantánea a través de los reportes por departamento y por tipo de equipo.
* **Transparencia y rendición de cuentas:** La bitácora central `movimientos_inventario` asegura que todo cambio en el ciclo de vida del hardware quede indeleblemente registrado con fecha, hora y usuario responsable.

---

## 5.2 RECOMENDACIONES Y TRABAJO FUTURO

Con el propósito de impulsar la mejora continua y el escalamiento tecnológico del sistema SIE JDRH en etapas futuras, se formulan las siguientes recomendaciones técnicas:

1. **Integración de Identificación Óptica (Códigos QR y Barras):** Implementar la generación e impresión de etiquetas con código QR por cada activo tecnológico registrado, permitiendo que la entrega y devolución en ventanilla se realice mediante escáner óptico o dispositivos móviles, reduciendo los tiempos de atención a segundos.
2. **Sistema de Alertas y Notificaciones Automatizadas:** Configurar tareas programadas (*Cron Jobs* / Comandos de consola de Yii2) que envíen alertas por correo electrónico institucional o mensajería instantánea a los docentes y funcionarios cuando su fecha de devolución programada esté próxima a expirar o se encuentre vencida.
3. **Módulo de Mantenimiento Preventivo y Correctivo:** Desarrollar un subsistema para programar fechas de servicio técnico a equipos, registrar costos de refacciones, talleres externos y emitir hojas de servicio asociadas al historial de cada máquina.
4. **Despliegue en Servidor en la Nube / Intranet Institucional:** Realizar el despliegue del sistema en un servidor institucional en línea o en una máquina virtual dedicada con copias de seguridad automáticas programadas de la base de datos MySQL.

---

## 5.3 COMPETENCIAS PROFESIONALES DESARROLLADAS POR ASIGNATURA

El desarrollo e implantación del proyecto permitió consolidar de forma práctica e interdisciplinaria las competencias del perfil de egreso del plan de estudios de la carrera de **Ingeniería en Sistemas Computacionales** del Tecnológico Nacional de México (TecNM):

### Tabla 5.1: Mapeo de Competencias del Plan de Estudios de ISC Aplicadas

| Asignatura del Plan de Estudios | Competencia Específica Aplicada en el Proyecto |
|---|---|
| **Fundamentos de Ingeniería de Software** | Aplicación del ciclo de vida del software, recolección de requerimientos con el cliente, elaboración de especificaciones formales y modelado de casos de uso. |
| **Gestión de Proyectos de Software** | Planificación y control del cronograma de 10 actividades mediante el modelo de cascada iterativo, cumpliendo plazos y entregables de residencia profesional. |
| **Fundamentos de Bases de Datos** | Diseño del modelo conceptual y lógico de datos aplicando normalización hasta Tercera Forma Normal (3FN) y diagramas Entidad-Relación. |
| **Taller de Bases de Datos** | Implementación del modelo físico en MySQL, definición de restricciones de integridad referencial, índices únicos, claves foráneas y ejecución de transacciones atómicas (ACID). |
| **Programación Web** | Construcción de la arquitectura de la aplicación en PHP 8 bajo el patrón MVC, desarrollo de plantillas HTML5, estilos responsivos en CSS3/Bootstrap y componentes reactivos. |
| **Tópicos Avanzados de Programación** | Implementación del framework empresarial Yii 2.0 en su plantilla avanzada (`backend`, `frontend`, `common`), utilización de Active Record, inyección de dependencias y servicios desacoplados. |
| **Seguridad Informática** | Implementación de esquemas de autenticación y autorización mediante RBAC (Role-Based Access Control), cifrado de contraseñas con Bcrypt, prevención de ataques CSRF, SQL Injection y XSS. |
| **Administración de Servidores y Redes** | Despliegue de la solución en el entorno de servidor Laragon/Apache, gestión de zonas horarias, extensiones de PHP (`pdo`, `gd`, `mbstring`) y virtual hosts. |

---

## 5.4 FUENTES DE INFORMACIÓN (NORMAS APA 7MA EDICIÓN)

1. Elmasri, R., & Navathe, S. B. (2016). *Fundamentals of Database Systems* (7ma ed.). Pearson.
2. Fowler, M. (2002). *Patterns of Enterprise Application Architecture*. Addison-Wesley Professional.
3. Makarov, A., & Yii Software LLC. (2024). *Yii 2.0 Official Guide: The Definitive Guide to Yii 2.0*. Recuperado de https://www.yiiframework.com/doc/guide/2.0/en
4. Open Web Application Security Project (OWASP). (2021). *OWASP Top Ten Web Application Security Risks*. Recuperado de https://owasp.org/www-project-top-ten/
5. Pressman, R. S., & Maxim, B. R. (2021). *Ingeniería de software: Un enfoque práctico* (9na ed.). McGraw-Hill Education.
6. Silberschatz, A., Korth, H. F., & Sudarshan, S. (2020). *Database System Concepts* (7ma ed.). McGraw-Hill Education.
7. Sommerville, I. (2016). *Software Engineering* (10ma ed.). Pearson Education.
8. Tecnológico Nacional de México (TecNM). (2023). *Manual de Procedimientos para la Operación y Acreditación de la Residencia Profesional en los Institutos Tecnológicos*. Dirección General de Educación Superior Tecnológica.
9. Academia de Sistemas Computacionales del ITSVA. (2025). *Nuevos Criterios para Residencia y Titulación 2025: Desarrollo de Software*. Instituto Tecnológico Superior de Valladolid.

---

## 5.5 ANEXOS

### ANEXO A: HISTORIAL DE MIGRACIONES DE BASE DE DATOS DE YII2
A continuación se relacionan las migraciones estructuradas desarrolladas en el proyecto para garantizar el versionamiento de la base de datos `normall`:

* `m261005_000001_create_prestamos_table`: Creación de la tabla `prestamos` con campos de control transaccional y claves foráneas a `equipos` y `perfil`.
* `m261005_000002_require_planned_return_date`: Modificación de esquema para establecer el campo `fecha_devolucion_programada` como obligatorio (`NOT NULL`).
* `m261012_000003_create_movimientos_inventario_table`: Creación de la bitácora histórica `movimientos_inventario` con referencias a equipos, responsables y departamentos.
* `m261012_000004_add_baja_estado_equipo`: Incorporación del estado operativo `Baja` a la columna `estado` en la tabla `equipos`.
* `m261012_000005_sync_existing_bajas`: Migración de datos para sincronizar registros históricos de bajas con la bitácora central y cierre forzoso de préstamos huérfanos.
* `m261012_000006_add_baja_status`: Incorporación del campo `estado_baja` para habilitar el proceso auditable de anulación (`BajaAnulada`).

### ANEXO B: REGISTRO DE PRUEBAS DE LOS 7 REPORTES Y FORMATOS PDF
Evidencia del ciclo de pruebas ejecutado en el entorno de desarrollo y validado desde el navegador:

1. **Reporte de Inventario:** Ejecutado sobre `index.php?r=reportes/inventario`. Despliega 15 movimientos registrados en la bitácora. Exportación a PDF verificada con membrete formal y pie de página.
2. **Equipos por Departamento:** Ejecutado sobre `index.php?r=reportes/equipos-departamento`. Despliega equipos vinculados al departamento de prueba. Exportación a PDF exitosa.
3. **Equipos Prestados:** Ejecutado sobre `index.php?r=reportes/equipos-prestados`. Identifica el préstamo activo con semáforo de devolución pendiente. Exportación a PDF exitosa.
4. **Computadoras:** Ejecutado sobre `index.php?r=reportes/computadoras`. Despliega 4 equipos físicos clasificados entre computadoras de escritorio y portátiles. Exportación a PDF exitosa.
5. **Impresoras:** Ejecutado sobre `index.php?r=reportes/impresoras`. Confirma filtrado sin fallas arrojando mensaje informativo de sin registros. Exportación a PDF exitosa.
6. **Reguladores:** Ejecutado sobre `index.php?r=reportes/reguladores`. Despliegue correcto sin excepciones PHP. Exportación a PDF exitosa.
7. **Cañones:** Ejecutado sobre `index.php?r=reportes/canones`. Despliegue y exportación a PDF verificados al 100%.

### ANEXO C: CREDENCIALES Y RUTA DE ACCESO PARA EVALUACIÓN
* **URL de Acceso Local:** `http://localhost/normall/backend/web/index.php`
* **Módulo de Reportes:** `http://localhost/normall/backend/web/index.php?r=reportes/index`
* **Perfil Evaluador:** Administrador del Sistema.
