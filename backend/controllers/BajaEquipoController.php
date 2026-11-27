<?php

namespace backend\controllers;

use common\models\BajaEquipo;
use common\models\Equipos;
use common\models\EstadoEquipo;
use common\models\MovimientosInventario;
use common\models\Prestamos;
use common\models\TipoBaja;
use backend\models\search\BajaEquipoSearch;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\PermisosHelpers;

/**
 * BajaEquipoController implements the CRUD actions for BajaEquipo model.
 */
class BajaEquipoController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'only' => ['index', 'view', 'create', 'update', 'delete'],
                    'rules' => [
                        [
                            'actions' => ['index', 'view', 'create'],
                            'allow' => true,
                            'roles' => ['@'],
                            'matchCallback' => static function ($rule, $action) {
                                return PermisosHelpers::requerirMinimoRol('Admin')
                                    && PermisosHelpers::requerirEstado('Activo');
                            },
                        ],
                        [
                            'actions' => ['update', 'delete'],
                            'allow' => true,
                            'roles' => ['@'],
                            'matchCallback' => static function ($rule, $action) {
                                return PermisosHelpers::requerirMinimoRol('SuperUsuario')
                                    && PermisosHelpers::requerirEstado('Activo');
                            },
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all BajaEquipo models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BajaEquipoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single BajaEquipo model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new BajaEquipo model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new BajaEquipo();

        if ($this->request->isPost && $model->load($this->request->post())) {
            $this->normalizarFecha($model);
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->save()) {
                    $this->aplicarEfectosBaja($model, true);
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id]);
                }
                $transaction->rollBack();
            } catch (Throwable $exception) {
                $transaction->rollBack();
                throw $exception;
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', $this->formParams($model));
    }

    /**
     * Updates an existing BajaEquipo model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            $this->normalizarFecha($model);
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->save()) {
                    $this->aplicarEfectosBaja($model, false);
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $model->id]);
                }
                $transaction->rollBack();
            } catch (Throwable $exception) {
                $transaction->rollBack();
                throw $exception;
            }
        }

        return $this->render('update', $this->formParams($model));
    }

    /**
     * Deletes an existing BajaEquipo model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->estado_baja === 'Anulada') {
            Yii::$app->session->setFlash('warning', 'Esta baja ya fue anulada.');
            return $this->redirect(['index']);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $model->estado_baja = 'Anulada';
            if (!$model->save(true, ['estado_baja'])) {
                throw new \RuntimeException('No fue posible anular la baja.');
            }

            $estadoDisponible = EstadoEquipo::findOne(['descripcion' => 'Funciona']);
            if ($estadoDisponible && $model->equipos) {
                $model->equipos->estado_equipo_id = $estadoDisponible->id;
                if (!$model->equipos->save(true, ['estado_equipo_id'])) {
                    throw new \RuntimeException('No fue posible restaurar el estado del equipo.');
                }
            }

            MovimientosInventario::registrar('BajaAnulada', $model->equipos_id, [
                'referencia_id' => $model->id,
                'fecha_movimiento' => date('Y-m-d H:i:s'),
                'observaciones' => 'La baja fue anulada desde el sistema.',
            ]);
            $transaction->commit();
        } catch (\Throwable $exception) {
            $transaction->rollBack();
            throw $exception;
        }

        Yii::$app->session->setFlash('success', 'La baja fue anulada y se conservó en el historial.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the BajaEquipo model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return BajaEquipo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = BajaEquipo::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function formParams(BajaEquipo $model): array
    {
        return [
            'model' => $model,
            'equipos' => ArrayHelper::map(
                Equipos::find()
                    ->andWhere(['not in', 'id', BajaEquipo::find()->select('equipos_id')->where(['estado_baja' => 'Activa'])])
                    ->orderBy(['numero_inventario' => SORT_ASC])
                    ->all(),
                'id',
                function (Equipos $equipo) {
                    return $equipo->numero_inventario . ' - ' . ($equipo->numero_serie ?: 'Sin número de serie');
                }
            ),
            'tiposBaja' => ArrayHelper::map(TipoBaja::find()->orderBy(['descripcion' => SORT_ASC])->all(), 'id', 'descripcion'),
        ];
    }

    private function normalizarFecha(BajaEquipo $model): void
    {
        if ($model->fecha_baja) {
            $model->fecha_baja = str_replace('T', ' ', $model->fecha_baja);
            if (strlen($model->fecha_baja) === 16) {
                $model->fecha_baja .= ':00';
            }
        }
    }

    private function aplicarEfectosBaja(BajaEquipo $model, bool $registrarMovimiento): void
    {
        $equipo = Equipos::findOne($model->equipos_id);
        $estadoBaja = EstadoEquipo::findOne(['descripcion' => 'Baja']);

        if ($equipo && $estadoBaja) {
            $equipo->estado_equipo_id = $estadoBaja->id;
            if (!$equipo->save(true, ['estado_equipo_id'])) {
                throw new \RuntimeException('No fue posible actualizar el estado del equipo.');
            }
        }

        $prestamos = Prestamos::find()
            ->where(['equipos_id' => $model->equipos_id, 'estado' => 'Prestado'])
            ->all();

        foreach ($prestamos as $prestamo) {
            $prestamo->estado = 'Devuelto';
            $prestamo->fecha_devolucion = $model->fecha_baja ?: date('Y-m-d H:i:s');
            if (!$prestamo->save(true, ['estado', 'fecha_devolucion'])) {
                throw new \RuntimeException('No fue posible devolver automáticamente el préstamo.');
            }

            MovimientosInventario::registrar('Devolucion', $model->equipos_id, [
                'referencia_id' => $prestamo->id,
                'perfil_id' => $prestamo->perfil_id,
                'fecha_movimiento' => $prestamo->fecha_devolucion,
                'observaciones' => 'Devolución automática por baja del equipo.',
            ]);
        }

        if ($registrarMovimiento) {
            MovimientosInventario::registrar('Baja', $model->equipos_id, [
                'referencia_id' => $model->id,
                'fecha_movimiento' => $model->fecha_baja,
                'observaciones' => $model->observaciones,
            ]);
        }
    }
}
