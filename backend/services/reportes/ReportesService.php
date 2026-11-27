<?php

namespace backend\services\reportes;

use backend\forms\reportes\AsignacionTutoresReportRequest;
use backend\forms\reportes\BecasApoyosReportRequest;
use backend\forms\reportes\ForaneosEstudiantesReportRequest;
use backend\forms\reportes\RiesgoCanalizacionReportRequest;
use backend\forms\reportes\SaludCondicionesReportRequest;
use backend\forms\reportes\EquiposPorDepartamentoReportRequest;
use backend\forms\reportes\EquiposPrestadosReportRequest;
use backend\forms\reportes\EquiposTipoReportRequest;
use backend\repositories\reportes\ReportesRepository;
use common\models\Alumnos;
use common\models\Asignacion;
use common\models\Equipos;
use common\models\MovimientosInventario;
use common\models\Prestamos;
use common\models\TipoEquipo;
use backend\forms\reportes\InventarioReportRequest;
use yii\data\Pagination;
use yii\db\Expression;

/**
 * Servicio coordinador de datos para los reportes oficiales.
 */
class ReportesService
{
    public function __construct(
        private ReportesRepository $repository,
        private ReportFormatter $formatter
    ) {
    }

    public function generarReporteInventario(InventarioReportRequest $request): array
    {
        $query = MovimientosInventario::find()->with([
            'equipo',
            'responsable',
            'departamentoOrigen',
            'departamentoDestino',
        ]);

        if ($request->equipo_id) {
            $query->andWhere(['equipos_id' => $request->equipo_id]);
        }
        if ($request->tipo_movimiento) {
            $query->andWhere(['tipo_movimiento' => $request->tipo_movimiento]);
        }
        if ($request->perfil_id) {
            $query->andWhere(['perfil_id' => $request->perfil_id]);
        }
        if ($request->departamento_destino_id) {
            $query->andWhere(['departamento_destino_id' => $request->departamento_destino_id]);
        }
        if ($request->fecha_desde) {
            $query->andWhere(['>=', 'fecha_movimiento', $request->fecha_desde . ' 00:00:00']);
        }
        if ($request->fecha_hasta) {
            $query->andWhere(['<=', 'fecha_movimiento', $request->fecha_hasta . ' 23:59:59']);
        }

        $movimientos = $query
            ->orderBy(['fecha_movimiento' => SORT_DESC, 'id' => SORT_DESC])
            ->all();

        $items = [];
        $porTipo = [];
        foreach ($movimientos as $movimiento) {
            $tipo = $movimiento->tipo_movimiento;
            $porTipo[$tipo] = ($porTipo[$tipo] ?? 0) + 1;
            $items[] = [
                'fecha' => $movimiento->fecha_movimiento,
                'equipo' => $movimiento->equipo ? $movimiento->equipo->numero_inventario : 'No definido',
                'movimiento' => $tipo,
                'responsable' => $movimiento->responsable ? $movimiento->responsable->nombreCompleto : 'No definido',
                'origen' => $movimiento->departamentoOrigen ? $movimiento->departamentoOrigen->descripcion : 'No definido',
                'destino' => $movimiento->departamentoDestino ? $movimiento->departamentoDestino->descripcion : 'No definido',
                'observaciones' => $movimiento->observaciones ?: 'Sin observaciones',
            ];
        }

        return [
            'items' => $items,
            'total' => count($items),
            'porTipo' => $porTipo,
            'filtros' => $request->obtenerFiltros(),
        ];
    }

    /**
     * Genera la tabla y totales para el reporte de asignacion.
     */
    public function obtenerAsignacion(AsignacionTutoresReportRequest $request): array
    {
        $query = $this->repository->crearAsignacionQuery();
        $request->applyToQuery($query);
        $gruposAsignados = $query->orderBy(['grupos_id' => SORT_ASC])->all();

        $tutoresActivos = [];
        $alumnoIds = [];
        $tabla = [];

        foreach ($gruposAsignados as $registro) {
            $tutor = $registro->asignacionesTutores ? $registro->asignacionesTutores->perfil : null;
            $nombreTutor = $this->formatter->obtenerNombreTutor($tutor);
            $nombreGrupo = $registro->grupos ? $registro->grupos->nombre : 'No registrado';
            $semestre = $registro->semestres ? $registro->semestres->nombre : 'No registrado';
            $alumnosLista = [];

            foreach ($registro->asignacionesAlumnosGrupos as $alumnoGrupo) {
                $inscripcion = $alumnoGrupo->alumInscripciones;
                $alumno = $inscripcion ? $inscripcion->alumnos : null;
                if ($alumno) {
                    $alumnoIds[] = $alumno->id;
                    $alumnosLista[] = $this->formatter->obtenerNombreAlumno($alumno);
                }
            }

            $tutoresActivos[$nombreTutor] = true;

            $tabla[] = [
                'tutor' => $nombreTutor,
                'grupo' => $nombreGrupo,
                'semestre' => $semestre,
                'alumnos' => $alumnosLista,
                'conteo' => count($alumnosLista),
            ];
        }

        $totales = [
            'tutores' => count($tutoresActivos),
            'grupos' => count($gruposAsignados),
            'alumnos' => count(array_unique($alumnoIds)),
        ];

        return [
            'tabla' => $tabla,
            'totales' => $totales,
            'filtros' => $request->getResumen(),
            'tieneFiltroCiclo' => (bool)$request->ciclo_escolar_id,
        ];
    }

    /**
     * Compone los datos del reporte de salud con paginacion y totales.
     */
    public function generarReporteSalud(SaludCondicionesReportRequest $request): array
    {
        $items = [];
        $paginas = null;
        $resumen = ['total' => 0, 'con_condicion' => 0];
        $alumno = null;
        $matricula = $request->matricula ? trim($request->matricula) : null;

        if ($matricula) {
            $alumno = $this->buscarAlumnoPorMatricula($matricula);
        } elseif ($request->alumno_id) {
            $alumno = $this->buscarAlumnoPorId($request->alumno_id);
        }

        $query = $this->repository->crearBaseAlumnoQuery(
            null,
            $request->grupo_id,
            [
                'perfil',
                'alumEstadoSaluds.problemasSaluds',
                'alumEnfermedadesCronicas.enfermedadesCronicas.catalogoEnfermCronicas',
                'alumAlergias.alergias.catalogoAlergias',
                'alumTratamientos.tratamientos.catalogoTratamientos',
                'alumServiciosSalud.serviciosSaluds.catalogoServiciosSalud',
            ]
        );

        $query->innerJoin('alum_estado_salud aes', 'aes.alumnos_id = a.id')
            ->innerJoin('perfil p', 'p.id = a.perfil_id')
            ->innerJoin('datos_personales dp', 'dp.perfil_id = p.id')
            ->innerJoin('lugares_nacimiento ln', 'ln.perfil_id = p.id')
            ->innerJoin('domicilios_actuales da', 'da.perfil_id = p.id')
            ->andWhere(array_merge(['or'], $this->crearExpedienteCompletoExpressions('a', 'aes')));

        if ($request->problema_id) {
            $query->leftJoin('problemas_salud ps', 'ps.alum_estado_salud_id = aes.id');
            $query->andWhere(['ps.catalogo_problemas_salud_id' => $request->problema_id]);
        }

        if ($request->cronica_id) {
            $query->innerJoin('alum_enfermedades_cronicas aec', 'aec.alumnos_id = a.id');
            $query->innerJoin('enfermedades_cronicas ec', 'ec.alum_enfermedades_cronicas_id = aec.id');
            $query->andWhere(['ec.catalogo_enferm_cronicas_id' => $request->cronica_id]);
        }

        if ($request->alergia_id) {
            $query->innerJoin('alum_alergia aal', 'aal.alumnos_id = a.id');
            $query->innerJoin('alergias al', 'al.alum_alergia_id = aal.id');
            $query->andWhere(['al.catalogo_alergias_id' => $request->alergia_id]);
        }

        if ($request->tratamiento_id) {
            $query->innerJoin('alum_tratamientos atr', 'atr.alumnos_id = a.id');
            $query->innerJoin('tratamientos tr', 'tr.alum_tratamientos_id = atr.id');
            $query->andWhere(['tr.catalogo_tratamientos_id' => $request->tratamiento_id]);
        }

        if ($matricula) {
            $query->andWhere(['a.matricula' => $matricula]);
        }

        $resumen['total'] = (int)(clone $query)->count('id');

        $condicionQuery = clone $query;
        $condicionQuery->andWhere(array_merge(['or'], $this->repository->crearCondicionExpressions('a', 'aes')));
        $resumen['con_condicion'] = (int)(clone $condicionQuery)->count('id');
        $condicionExpressions = $this->repository->crearCondicionExpressions('a', 'aes');
        $resumen['problemas_salud'] = $this->contarCondicionIndividual($query, $condicionExpressions[0]);
        $resumen['tratamientos'] = $this->contarCondicionIndividual($query, $condicionExpressions[2]);
        $resumen['alergias'] = $this->contarCondicionIndividual($query, $condicionExpressions[3]);
        $resumen['cronicas'] = $this->contarCondicionIndividual($query, $condicionExpressions[4]);

        $dataQuery = $request->solo_con_condicion ? $condicionQuery : $query;
        $totalCount = (int)(clone $dataQuery)->count('id');

        $paginas = new Pagination([
            'totalCount' => $totalCount,
            'defaultPageSize' => 20,
        ]);

        $alumnos = $dataQuery->orderBy('a.id')->offset($paginas->offset)->limit($paginas->limit)->all();

        foreach ($alumnos as $registro) {
            $items[] = [
                'nombre' => $this->formatter->obtenerNombreAlumno($registro),
                'matricula' => $registro->matricula,
                'salud' => $this->formatter->tieneSalud($registro),
                'cronicas' => $this->formatter->tieneCronicas($registro),
                'alergias' => $this->formatter->tieneAlergias($registro),
                'tratamientos' => $this->formatter->tieneTratamientos($registro),
                'servicios' => $this->formatter->tieneServiciosSalud($registro),
                'detalles' => $this->formatter->extraerDetalleSalud($registro),
                'detalles_salud' => $this->formatter->extraerDetalladoSalud($registro),
            ];
        }

        return [
            'alumno' => $alumno,
            'items' => $items,
            'paginas' => $paginas,
            'resumen' => $resumen,
            'filtros' => $request->obtenerFiltros(),
        ];
    }

    private function contarCondicionIndividual(\yii\db\ActiveQuery $query, Expression $condicion): int
    {
        return (int)(clone $query)->andWhere($condicion)->count('id');
    }

    private function crearConsultaDetalleAlumno(): \yii\db\ActiveQuery
    {
        return Alumnos::find()
            ->alias('a')
            ->with([
                'perfil',
                'alumEstadoSaluds.problemasSaluds',
                'alumEnfermedadesCronicas.enfermedadesCronicas',
                'alumAlergias.alergias',
                'alumTratamientos.tratamientos',
                'alumServiciosSalud.serviciosSaluds',
            ]);
    }

    private function buscarAlumnoPorMatricula(string $matricula): ?Alumnos
    {
        return $this->crearConsultaDetalleAlumno()
            ->where(['a.matricula' => $matricula])
            ->one();
    }

    private function buscarAlumnoPorId(int $id): ?Alumnos
    {
        return $this->crearConsultaDetalleAlumno()
            ->where(['a.id' => $id])
            ->one();
    }

    public function generarReporteRiesgo(RiesgoCanalizacionReportRequest $request): array
    {
        $query = $this->repository->crearBaseAlumnoQuery(
            $request->ciclo_escolar_id,
            $request->grupo_id,
            [
                'perfil',
                'alumInscripciones.asignacionesAlumnosGrupos.asignacionesGrupos.grupos',
                'alumHabitosConsumos',
            ]
        );

        $alumnos = $query->orderBy('a.id')->all();
        $items = [];
        $semaforo = ['verde' => 0, 'amarillo' => 0, 'rojo' => 0, 'sin_consumo' => 0];

        foreach ($alumnos as $registro) {
            $habito = $registro->alumHabitosConsumos[0] ?? null;
            if ($habito) {
                $riesgo = $this->formatter->clasificarRiesgoHabitos($habito);
            } else {
                $riesgo = [
                    'nivel' => 'sin_consumo',
                    'etiqueta' => 'Sin riesgo',
                    'motivos' => ['Sin consumo registrado'],
                    'peso' => 0,
                ];
            }
            if ($request->nivel_riesgo && $request->nivel_riesgo !== $riesgo['nivel']) {
                continue;
            }
            $items[] = array_merge($riesgo, [
                'nombre' => $this->formatter->obtenerNombreAlumno($registro),
                'grupo' => $this->formatter->extraerGrupoPrincipal($registro),
            ]);
            if (isset($semaforo[$riesgo['nivel']])) {
                $semaforo[$riesgo['nivel']]++;
            }
        }

        usort($items, function (array $a, array $b) {
            if ($a['peso'] === $b['peso']) {
                return strcmp($a['nombre'], $b['nombre']);
            }
            return $b['peso'] <=> $a['peso'];
        });

        $total = count($items);
        $paginas = new Pagination([
            'totalCount' => $total,
            'defaultPageSize' => 20,
        ]);

        $slice = array_slice($items, $paginas->offset, $paginas->limit);

        return [
            'items' => $slice,
            'paginas' => $paginas,
            'semaforo' => $semaforo,
            'filtros' => $request->obtenerFiltros(),
        ];
    }

    /**
     * Compila el reporte de becas por alumno.
     */
    public function generarReporteBecas(BecasApoyosReportRequest $request): array
    {
        $query = Alumnos::find()->alias('a')
            ->with(['perfil', 'alumInscripciones.ciclosEscolares', 'alumBecas.tiposBecas', 'generaciones'])
            ->leftJoin('alum_inscripciones ins', 'ins.alumnos_id = a.id')
            ->leftJoin('ciclos_semestres cs', 'cs.id = ins.ciclos_semestres_id')
            ->leftJoin('alum_becas ab', 'ab.alumnos_id = a.id');

        if ($request->generacion_id) {
            $query->andWhere(['a.generaciones_id' => $request->generacion_id]);
        }
        if ($request->tipo_beca_id) {
            $query->andWhere(['ab.tipos_becas_id' => $request->tipo_beca_id]);
        }
        if ($request->ciclo_escolar_id) {
            $query->andWhere(['cs.ciclos_escolares_id' => $request->ciclo_escolar_id]);
        }
        if ($request->solo_con_beca) {
            $query->andWhere(['ab.tiene_beca' => 1]);
        }

        $alumnos = $query->groupBy('a.id')->orderBy('a.id')->all();
        $datos = [];
        $totalesPorTipo = [];
        $sinBecaTotal = 0;

        foreach ($alumnos as $registro) {
            $beca = $registro->alumBecas[0] ?? null;
            $tipo = $beca && $beca->tiposBecas ? $beca->tiposBecas->nombre : 'Sin beca';
            $inscripcionActivo = $registro->alumInscripciones[0] ?? null;
            $periodo = $inscripcionActivo && $inscripcionActivo->ciclosEscolares
                ? $inscripcionActivo->ciclosEscolares->nombre
                : 'No definido';
            $estatus = $beca && (int)$beca->tiene_beca === 1 ? 'Vigente' : 'Sin beca';
            if ($beca && $beca->tiene_beca && $tipo !== 'Sin beca') {
                $totalesPorTipo[$tipo] = ($totalesPorTipo[$tipo] ?? 0) + 1;
            } else {
                $sinBecaTotal++;
            }

            $generacion = $registro->generaciones ? $registro->generaciones->nombre : 'Sin generacion';

            $datos[] = [
                'nombre' => $this->formatter->obtenerNombreAlumno($registro),
                'matricula' => $registro->matricula,
                'tipo' => $tipo,
                'periodo' => $periodo,
                'generacion' => $generacion,
                'estatus' => $estatus,
            ];
        }

        $totalesPorTipo['Sin beca'] = $sinBecaTotal;

        return [
            'datos' => $datos,
            'totalesPorTipo' => $totalesPorTipo,
            'sinBecaTotal' => $sinBecaTotal,
            'filtros' => $request->obtenerFiltros(),
        ];
    }

    /**
     * Arma los datos del reporte de estudiantes foraneos.
     */
    public function generarReporteForaneos(ForaneosEstudiantesReportRequest $request): array
    {
        $query = Alumnos::find()->alias('a')
            ->with([
                'perfil',
                'generaciones',
                'perfil.domiciliosActuales.municipios',
            ])
            ->innerJoin('perfil p', 'p.id = a.perfil_id')
            ->innerJoin('domicilios_actuales da', 'da.perfil_id = p.id')
            ->leftJoin('municipios m', 'm.id = da.municipios_id')
            ->andWhere(['<>', 'da.municipios_id', 2]);

        if ($request->generacion_id) {
            $query->andWhere(['a.generaciones_id' => $request->generacion_id]);
        }

        if ($request->entidad_federativa_id) {
            $query->andWhere(['da.entidades_federativas_id' => $request->entidad_federativa_id]);
        }

        if ($request->municipio_id) {
            $query->andWhere(['da.municipios_id' => $request->municipio_id]);
        }

        $query->groupBy('a.id');
        $alumnos = $query->orderBy('a.id')->all();

        $municipios = [];
        $generaciones = [];

        foreach ($alumnos as $alumno) {
            $municipio = 'Sin municipio';
            if ($alumno->perfil && $alumno->perfil->domiciliosActuales) {
                $dom = $alumno->perfil->domiciliosActuales[0] ?? null;
                if ($dom && $dom->municipios) {
                    $municipio = $dom->municipios->nombre;
                }
            }
            $municipios[$municipio] = ($municipios[$municipio] ?? 0) + 1;

            $generacion = $alumno->generaciones ? $alumno->generaciones->nombre : 'Sin generacion';
            $generaciones[$generacion] = ($generaciones[$generacion] ?? 0) + 1;
        }

        ksort($municipios);
        ksort($generaciones);

        return [
            'alumnos' => $alumnos,
            'municipios' => $municipios,
            'generaciones' => $generaciones,
            'filtros' => $request->obtenerFiltros(),
        ];
    }

    /**
     * Crea expresiones para asegurar que un expediente de salud contiene al menos un registro asociado.
     */
    private function crearExpedienteCompletoExpressions(string $alumnoAlias, string $estadoAlias): array
    {
        return [
            new Expression("EXISTS (SELECT 1 FROM problemas_salud ps WHERE ps.alum_estado_salud_id = {$estadoAlias}.id)"),
            new Expression("EXISTS (SELECT 1 FROM alum_servicios_salud ass WHERE ass.alumnos_id = {$alumnoAlias}.id)"),
            new Expression("EXISTS (SELECT 1 FROM alum_tratamientos atr WHERE atr.alumnos_id = {$alumnoAlias}.id)"),
            new Expression("EXISTS (SELECT 1 FROM alum_alergia aal WHERE aal.alumnos_id = {$alumnoAlias}.id)"),
            new Expression("EXISTS (SELECT 1 FROM alum_enfermedades_cronicas aec WHERE aec.alumnos_id = {$alumnoAlias}.id)"),
        ];
    }

    /**
     * Genera los datos para el reporte de equipos asignados por departamento.
     */
    public function generarReporteEquiposPorDepartamento(EquiposPorDepartamentoReportRequest $request): array
    {
        $query = Asignacion::find()
            ->alias('a')
            ->joinWith([
                'equipos e',
                'equipos.tipoEquipo te',
                'equipos.marca m',
                'equipos.modelo mo',
                'equipos.estadoEquipo ee',
                'departamentos d',
            ])
            ->andWhere(['<>', 'ee.descripcion', 'Baja']);

        if ($request->departamento_id) {
            $query->andWhere(['a.departamentos_id' => $request->departamento_id]);
        }
        if ($request->tipo_equipo_id) {
            $query->andWhere(['e.tipo_equipo_id' => $request->tipo_equipo_id]);
        }

        $asignaciones = $query->orderBy(['d.descripcion' => SORT_ASC, 'e.numero_inventario' => SORT_ASC])->all();

        $items = [];
        $porDepartamento = [];
        foreach ($asignaciones as $asignacion) {
            $dep = $asignacion->departamentos ? $asignacion->departamentos->descripcion : 'Sin departamento';
            $equipo = $asignacion->equipos;
            $porDepartamento[$dep] = ($porDepartamento[$dep] ?? 0) + 1;
            $items[] = [
                'departamento'   => $dep,
                'inventario'     => $equipo ? $equipo->numero_inventario : 'N/A',
                'tipo'           => $equipo && $equipo->tipoEquipo ? $equipo->tipoEquipo->descripcion : 'N/A',
                'marca'          => $equipo && $equipo->marca ? $equipo->marca->descripcion : 'N/A',
                'modelo'         => $equipo && $equipo->modelo ? $equipo->modelo->descripcion : 'N/A',
                'estado'         => $equipo && $equipo->estadoEquipo ? $equipo->estadoEquipo->descripcion : 'N/A',
                'fecha_asignacion' => $asignacion->fecha_asignacion,
            ];
        }

        return [
            'items'          => $items,
            'total'          => count($items),
            'porDepartamento' => $porDepartamento,
        ];
    }

    /**
     * Genera los datos para el reporte de equipos actualmente prestados.
     */
    public function generarReporteEquiposPrestados(EquiposPrestadosReportRequest $request): array
    {
        $query = Prestamos::find()
            ->with(['equipo.tipoEquipo', 'equipo.marca', 'equipo.modelo', 'responsable'])
            ->andWhere(['prestamos.estado' => 'Prestado']);

        if ($request->perfil_id) {
            $query->andWhere(['perfil_id' => $request->perfil_id]);
        }
        if ($request->tipo_equipo_id) {
            $query->joinWith(['equipo e2'])
                ->andWhere(['e2.tipo_equipo_id' => $request->tipo_equipo_id]);
        }

        $prestamos = $query->orderBy(['fecha_salida' => SORT_DESC])->all();

        $items = [];
        $porTipo = [];
        foreach ($prestamos as $prestamo) {
            $equipo = $prestamo->equipo;
            $tipo   = $equipo && $equipo->tipoEquipo ? $equipo->tipoEquipo->descripcion : 'N/A';
            $porTipo[$tipo] = ($porTipo[$tipo] ?? 0) + 1;
            $items[] = [
                'inventario'          => $equipo ? $equipo->numero_inventario : 'N/A',
                'tipo'                => $tipo,
                'marca'               => $equipo && $equipo->marca ? $equipo->marca->descripcion : 'N/A',
                'responsable'         => $prestamo->responsable ? $prestamo->responsable->nombreCompleto : 'N/A',
                'fecha_salida'        => $prestamo->fecha_salida,
                'fecha_prog'          => $prestamo->fecha_devolucion_programada,
                'observaciones'       => $prestamo->observaciones ?: '—',
            ];
        }

        return [
            'items'   => $items,
            'total'   => count($items),
            'porTipo' => $porTipo,
        ];
    }

    /**
     * Genera los datos para el reporte de equipos de uno o varios tipos de hardware.
     *
     * @param string|array $tipos  Descripción(es) exacta(s) del tipo en la tabla tipo_equipo.
     */
    public function generarReporteEquiposTipo(EquiposTipoReportRequest $request, string|array $tipos): array
    {
        $tipos = (array) $tipos;
        $tipoDescripcion = implode(' / ', $tipos);

        $query = Equipos::find()
            ->alias('eq')
            ->joinWith(['tipoEquipo te', 'marca m', 'modelo mo', 'estadoEquipo ee'])
            ->andWhere(['in', 'te.descripcion', $tipos]);

        if ($request->departamento_id) {
            $query->leftJoin('asignacion asig', 'asig.equipos_id = eq.id')
                ->andWhere(['asig.departamentos_id' => $request->departamento_id]);
        }
        if ($request->estado_equipo_id) {
            $query->andWhere(['eq.estado_equipo_id' => $request->estado_equipo_id]);
        }

        $equipos = $query->orderBy(['eq.numero_inventario' => SORT_ASC])->all();

        $items = [];
        $porEstado = [];
        foreach ($equipos as $equipo) {
            $estado = $equipo->estadoEquipo ? $equipo->estadoEquipo->descripcion : 'N/A';
            $porEstado[$estado] = ($porEstado[$estado] ?? 0) + 1;

            // Obtener departamento asignado si existe
            $asignacion = Asignacion::find()
                ->with('departamentos')
                ->andWhere(['equipos_id' => $equipo->id])
                ->one();
            $departamento = $asignacion && $asignacion->departamentos
                ? $asignacion->departamentos->descripcion
                : '—';

            $items[] = [
                'inventario'  => $equipo->numero_inventario,
                'serie'       => $equipo->numero_serie ?: '—',
                'marca'       => $equipo->marca ? $equipo->marca->descripcion : 'N/A',
                'modelo'      => $equipo->modelo ? $equipo->modelo->descripcion : 'N/A',
                'estado'      => $estado,
                'departamento' => $departamento,
                'fecha_alta'  => $equipo->fecha_alta,
            ];
        }

        return [
            'items'     => $items,
            'total'     => count($items),
            'porEstado' => $porEstado,
            'tipo'      => $tipoDescripcion,
        ];
    }
}
