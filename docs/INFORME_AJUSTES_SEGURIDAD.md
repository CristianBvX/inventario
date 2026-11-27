# Informe de ajustes de seguridad

## Alcance

Se revisaron los riesgos señalados durante la integración con la rama del compañero.
Los ajustes se aplicaron únicamente en los controladores relacionados con equipos,
bajas y reportes.

No se ejecutaron migraciones ni se modificaron datos de la base compartida.
También se dejó intacto `backend/views/layouts/partials/sidebar.php` para evitar
conflictos con la entrada que agregó el compañero.

## Cambios realizados

| Riesgo identificado | Ajuste aplicado | Resultado |
|---|---|---|
| `EquiposController` no verificaba roles | Se agregó `AccessControl` con permisos por rol y estado activo del usuario. | Los usuarios deben tener los permisos mínimos definidos para consultar, crear, editar o eliminar. |
| Creación y edición de equipos usaban `save(false)` | Se sustituyeron por guardados normalizados con validación de Yii. | Los datos se validan antes de almacenarse. |
| Eliminación directa de equipos | Se agregó una validación antes de eliminar. | El equipo no puede eliminarse si tiene asignaciones, préstamos, bajas, traslados o movimientos registrados. |
| `BajaEquipoController` no verificaba roles | Se agregó `AccessControl` con permisos por rol y estado activo del usuario. | Solo usuarios autorizados pueden consultar, registrar, editar o anular bajas. |
| `AsignacionController`, `PrestamosController`, `HistorialTrasladoController` y `MovimientosInventarioController` no tenían control de acceso consistente | Se agregaron controles `Admin`/`SuperUsuario` con el patrón RBAC existente. | Las rutas de estos módulos también redirigen a login sin sesión. |
| Anulación de baja sin transacción | Se agruparon los cambios de la baja, el equipo y la bitácora en una transacción de base de datos. | Si alguna operación falla, los cambios realizados durante la anulación se revierten. |
| Cambios de equipo y préstamos con `save(false)` | Se reemplazaron por guardados validados. | Los estados relacionados se guardan solo si cumplen sus reglas. |
| `ReportesController` permitía acceso a cualquier usuario autenticado | Se agregó la obligación de tener rol mínimo `Admin` y estado `Activo`. | Solo usuarios administrativos activos pueden consultar los reportes. |

## Archivos modificados

- `backend/controllers/EquiposController.php`
- `backend/controllers/BajaEquipoController.php`
- `backend/controllers/ReportesController.php`
- `backend/controllers/AsignacionController.php`
- `backend/controllers/PrestamosController.php`
- `backend/controllers/HistorialTrasladoController.php`
- `backend/controllers/MovimientosInventarioController.php`
- `SEGUIMIENTO_PROYECTO.md`
- `backend/views/site/login.php`
- `backend/tests/_data/login_data.php`
- `backend/tests/functional/LoginCest.php`
- `backend/tests/functional/InventorySecurityCest.php`
- `backend/config/test.php`
- `backend/tests/functional/InventorySecurityCest.php`

## Criterios de autorización aplicados

Los controles utilizan las clases existentes en el proyecto:

- `yii\filters\AccessControl`
- `common\models\PermisosHelpers`
- `PermisosHelpers::requerirMinimoRol(...)`
- `PermisosHelpers::requerirEstado(...)`

### Equipos

| Acción | Restricción aplicada |
|---|---|
| Consultar | Usuario autenticado, rol mínimo `Admin`, estado `Activo` |
| Crear | Usuario autenticado, rol mínimo `Admin`, estado `Activo` |
| Editar | Usuario autenticado, rol mínimo `SuperUsuario`, estado `Activo` |
| Eliminar | Usuario autenticado, rol mínimo `SuperUsuario`, estado `Activo` |

### Bajas

| Acción | Restricción aplicada |
|---|---|
| Consultar | Usuario autenticado, rol mínimo `Admin`, estado `Activo` |
| Crear | Usuario autenticado, rol mínimo `Admin`, estado `Activo` |
| Editar | Usuario autenticado, rol mínimo `SuperUsuario`, estado `Activo` |
| Anular | Usuario autenticado, rol mínimo `SuperUsuario`, estado `Activo` |

### Reportes

| Acción | Restricción aplicada |
|---|---|
| Consultar reportes | Usuario autenticado, rol mínimo `Admin`, estado `Activo` |

### Asignaciones, préstamos y traslados

| Acción | Restricción aplicada |
|---|---|
| Consultar | Usuario autenticado, rol mínimo `Admin`, estado `Activo` |
| Crear | Usuario autenticado, rol mínimo `Admin`, estado `Activo` |
| Editar | Usuario autenticado, rol mínimo `SuperUsuario`, estado `Activo` |
| Eliminar | Usuario autenticado, rol mínimo `SuperUsuario`, estado `Activo` |
| Devolver préstamo | Usuario autenticado, rol mínimo `Admin`, estado `Activo` |

### Movimientos de inventario

| Acción | Restricción aplicada |
|---|---|
| Consultar movimientos | Usuario autenticado, rol mínimo `Admin`, estado `Activo` |
| Ver detalle | Usuario autenticado, rol mínimo `Admin`, estado `Activo` |

## Validaciones técnicas realizadas

Se ejecutaron las validaciones de sintaxis sobre los tres controladores modificados:

- `backend/controllers/EquiposController.php`: sin errores.
- `backend/controllers/BajaEquipoController.php`: sin errores.
- `backend/controllers/ReportesController.php`: sin errores.

También se ejecutó `git diff --check` y no se encontraron errores de formato.

### Pruebas HTTP realizadas

Sin iniciar sesión, las rutas siguientes redirigieron correctamente a la pantalla de login:

- `/equipos/index`
- `/asignacion/index`
- `/prestamos/index`
- `/baja-equipo/index`
- `/historial-traslado/index`
- `/movimientos-inventario/index`
- `/reportes/index`

Las rutas protegidas dejaron de responder con contenido interno a visitantes sin sesión.

### Suites de Codeception

- Las pruebas unitarias backend no contienen casos ejecutables y reportaron `0 tests`.
- Se creó la base separada `yii2advanced_test`, se cargó el esquema completo y
  se aplicaron sus ocho migraciones.
- Se corrigieron los timestamps del fixture de login para usar valores `DATETIME`.
- Se ajustó el fixture para representar un usuario `Admin`, con estado `Activo`.
- Se corrigió el formulario de login para eliminar etiquetas `<form>` anidadas.
- La prueba funcional de login pasó correctamente: `1 test, 2 assertions`.
- Se agregó `InventorySecurityCest` para probar acceso de invitados y usuarios
  `Admin`, creación y edición de equipos, borrado protegido y bajas/anulación.
- La suite funcional completa pasó con `7 tests, 41 assertions`.

## Informe final de pruebas

### Configuración utilizada

La aplicación principal continúa usando su configuración local existente. El
entorno de pruebas usa una conexión separada a `yii2advanced_test`, evitando
modificar la base principal durante las pruebas.

Comandos utilizados:

```bash
php yii_test migrate/up 2 --interactive=0
php yii_test migrate --interactive=0
vendor\bin\codecept.bat run -c backend functional --no-colors
```

### Base de pruebas

- Nombre: `yii2advanced_test`
- Tipo: base separada de MySQL
- Esquema inicial: `db_jdrh_suite_yii2_advanced_2049.sql`
- Migraciones aplicadas: 8
- Tablas creadas: 119

Migraciones propias aplicadas:

- `m261005_000001_create_prestamos_table`
- `m261005_000002_require_planned_return_date`
- `m261012_000003_create_movimientos_inventario_table`
- `m261012_000004_add_baja_estado_equipo`
- `m261012_000005_sync_existing_bajas`
- `m261012_000006_add_baja_status`

### Correcciones necesarias para las pruebas

1. El fixture de usuario tenía timestamps Unix en campos `DATETIME`; se cambiaron
   a fechas compatibles.
2. El usuario de prueba quedó configurado como `Admin`, estado `Activo` y tipo
   `Gratuito`.
3. Se eliminó un `<form>` manual anidado dentro del formulario generado por Yii.
4. La prueba funcional fue ajustada para enviar el modelo `LoginForm` completo.

### Resultado de Codeception

Resultado final:

```text
Backend\tests.functional Tests (7)
+ InventorySecurityCest: Guest cannot open inventory routes
+ InventorySecurityCest: Admin can open inventory routes
+ InventorySecurityCest: Super user can create and update equipment
+ InventorySecurityCest: Super user can delete equipment without relations
+ InventorySecurityCest: Equipment with relations cannot be deleted
+ InventorySecurityCest: Admin can register baja and super user can annul it
+ LoginCest: Login user

OK (7 tests, 41 assertions)
```

La prueba comprobó que:

- El usuario `erau` puede iniciar sesión.
- Después del login aparece el nombre del usuario.
- La interfaz muestra la opción `Cerrar Sesión`.

### Resumen técnico

| Comprobación | Resultado |
|---|---|
| Backend HTTP | HTTP 200 |
| Sintaxis de controladores | Sin errores |
| Sintaxis de login y pruebas | Sin errores |
| Migraciones de pruebas | 8 aplicadas |
| Base de pruebas | Operativa |
| Prueba funcional de login | Aprobada |
| Pruebas de acceso por invitado y Admin | Aprobadas |
| Creación y edición de equipos | Aprobadas |
| Eliminación sin relaciones | Aprobada |
| Bloqueo de eliminación con relaciones | Aprobado |
| Registro y anulación de bajas | Aprobados |
| Suite funcional completa | 7 tests, 41 assertions |
| Pruebas unitarias | 0 tests definidos |
| `git diff --check` | Sin errores |

## Elementos que no se modificaron

Por seguridad y para evitar conflictos con la integración pendiente, no se modificó:

- Ninguna migración.
- Ninguna tabla o registro de la base de datos.
- `backend/views/layouts/partials/sidebar.php`.
- `composer.json` ni `composer.lock`.
- La zona horaria ya configurada como `America/Mexico_City`.
- Reglas de negocio ajenas a los riesgos señalados.

## Cobertura funcional ampliada

`backend/tests/functional/InventorySecurityCest.php` ahora incluye pruebas
automatizadas para:

1. Usuarios invitados bloqueados en los módulos de inventario.
2. Acceso de usuarios `Admin` activos a los módulos principales.
3. Creación y edición de equipos por un usuario `SuperUsuario`.
4. Eliminación de equipos sin relaciones.
5. Bloqueo de eliminación de equipos asignados a un departamento.
6. Registro de una baja por un usuario `Admin`.
7. Anulación de una baja por un usuario `SuperUsuario`.

Las pruebas crean sus propios catálogos y equipos cuando hacen falta y usan
datos aislados en `yii2advanced_test`. No deben ejecutarse contra la base principal.
