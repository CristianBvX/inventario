# Respuestas para la integración de módulos

Este documento resume qué funcionalidades existen en este módulo y cuáles son
necesarias o no necesarias para integrarlo con el módulo del compañero.

| Tema | Situación actual | Acuerdo o estado |
|---|---|---|
| **Exportación a Excel** | No se ha agregado ninguna librería para Excel. Actualmente solo se utiliza `kartik-v/yii2-mpdf v1.0.6` para PDF, con `mpdf/mpdf v8.2.7`. | Si este módulo necesita Excel, se propone `phpoffice/phpspreadsheet:^1.29`. Si no genera Excel, es **no necesario para este módulo**. |
| **Instalación de Excel** | `phpoffice/phpspreadsheet` todavía no está instalada. | Si ambos módulos la necesitan, una sola persona debe instalarla con Composer para evitar conflictos. |
| **composer.json** | Sí tiene cambios en esta rama, pero no relacionados con Excel. PHPUnit cambió de `~9.5.0` a `~9.6`. | Revisar y combinar una sola versión final antes de unir las ramas. |
| **composer.lock** | Sí tiene cambios derivados de la actualización de PHPUnit. PHPUnit quedó bloqueado en `9.6.34`. | No ejecutar actualizaciones independientes en ambas ramas. |
| **Formato PDF SIGE** | Se agregó un perfil específico para los siete reportes de inventario: inventario, equipos por departamento, equipos prestados, computadoras, impresoras, reguladores y cañones. | Aplicado únicamente a los reportes de inventario de este módulo. |
| **Orientación del PDF** | Los reportes de inventario usan hoja carta horizontal. | Aplicado. |
| **Encabezado repetido** | Las tablas utilizan encabezados HTML repetibles (`thead`) para las páginas siguientes. | Aplicado mediante mPDF y el perfil de inventario. |
| **Número de página** | El pie muestra `Página X de Y`. | Aplicado. |
| **Helper reutilizable** | Existe `backend/services/reportes/ReportExportService.php` con el perfil `PERFIL_INVENTARIO_SIGE`. | Puede reutilizarse para otros reportes de inventario y servir como base para Excel. |
| **Estilos del PDF** | Existe `backend/views/reportes/pdf/css/inventario-sige.css`, con bordes, filas alternadas, encabezados y formato horizontal. | Aplicado solo al perfil SIGE. |
| **Coincidencia exacta con la hoja SIGE** | Ya se implementó la estructura general, pero falta comparar una salida contra la hoja original para confirmar logotipo, texto institucional, tamaño definitivo y columnas. | Requiere revisión visual final. |
| **Reportes académicos** | Los reportes de tutores, salud, riesgo, becas y estudiantes foráneos mantienen su formato A4 vertical. | El formato SIGE es **no necesario** para esos reportes porque pertenecen a otro apartado. |
| **API REST** | No existe API REST, ruta `/api`, controlador REST ni autenticación Bearer. | Es **no necesaria para este módulo** mientras se utilice únicamente el backend web. |
| **Ruta API** | No hay una ruta definida. | **No necesaria por ahora**. Si en el futuro ambos módulos deben comunicarse, se puede acordar `/api/v1/<modulo>`. |
| **Autenticación API** | No hay autenticación API implementada. | **No necesaria por ahora**. Si se crea una API, se debe acordar previamente el mecanismo. |
| **Índices únicos de catálogos** | Las migraciones de este módulo no insertan repetidamente descripciones de marcas, modelos, tipos o departamentos. | En principio son compatibles con la migración de índices únicos. |
| **Estado `Baja`** | La migración `m261012_000004_add_baja_estado_equipo.php` comprueba si `Baja` ya existe antes de insertarlo. | No debería generar duplicados. |
| **Duplicados históricos** | La base de datos podría contener duplicados creados antes de aplicar los índices únicos. | Revisar los datos existentes antes de ejecutar la migración compartida. |
| **Estado físico y estado real** | `equipos` solo tiene `estado_equipo_id`. No existen `estado_fisico_id` y `estado_real_id` separados. | La separación es **no necesaria para la implementación actual**, salvo que la hoja SIGE la exija formalmente. |
| **Equipo y departamento** | `asignacion.departamentos_id` relaciona el equipo con un departamento. | Sí existe y se utiliza para el reporte de equipos por departamento. |
| **Usuario y departamento** | `asignacion` no tiene `user_id` ni `usuario_id`; no existe relación directa entre usuario y departamento. | **No necesario para este módulo actual**. |
| **Responsable de préstamo** | Los préstamos tienen un responsable relacionado con `perfil`. | Sí es necesario para identificar quién tiene un equipo prestado, pero no representa una relación permanente usuario-departamento. |

## Archivos relacionados

- `composer.json`
- `composer.lock`
- `backend/services/reportes/ReportExportService.php`
- `backend/controllers/ReportesController.php`
- `backend/views/reportes/pdf/css/inventario-sige.css`
- `common/models/Equipos.php`
- `common/models/Asignacion.php`

## Resumen breve para acordar la unión

1. No hay librería de Excel instalada.
2. Si se necesita Excel, una sola persona debe instalar `phpoffice/phpspreadsheet:^1.29`.
3. `composer.json` y `composer.lock` ya tienen cambios por PHPUnit, no por Excel.
4. El formato SIGE ya está aplicado únicamente a los siete reportes de inventario.
5. El helper PDF reutilizable ya existe.
6. La API REST no es necesaria para este módulo actualmente.
7. Las migraciones propias no insertan catálogos repetidos intencionalmente.
8. `equipos` no separa estado físico y estado real.
9. `asignacion` relaciona equipos con departamentos, pero no usuarios con departamentos.
