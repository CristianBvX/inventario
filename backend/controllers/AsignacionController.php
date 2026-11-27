<?php

namespace backend\controllers;

use common\models\Asignacion;
use common\models\BajaEquipo;
use common\models\Departamentos;
use common\models\Equipos;
use common\models\MovimientosInventario;
use backend\models\search\AsignacionSearch;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\PermisosHelpers;

/**
 * AsignacionController implements the CRUD actions for Asignacion model.
 */
class AsignacionController extends Controller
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
     * Lists all Asignacion models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new AsignacionSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Asignacion model.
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
     * Creates a new Asignacion model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Asignacion();

        $equipos = ArrayHelper::map(
            Equipos::find()
                ->andWhere(['not in', 'id', BajaEquipo::find()->select('equipos_id')->where(['estado_baja' => 'Activa'])])
                ->orderBy(['numero_inventario' => SORT_ASC])
                ->all(),
            'id',
            function (Equipos $equipo) {
                return $equipo->numero_inventario . ' - ' . ($equipo->numero_serie ?: 'Sin número de serie');
            }
        );
        $departamentos = ArrayHelper::map(Departamentos::find()->orderBy(['descripcion' => SORT_ASC])->all(), 'id', 'descripcion');

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                MovimientosInventario::registrar('Asignacion', $model->equipos_id, [
                    'referencia_id' => $model->id,
                    'departamento_destino_id' => $model->departamentos_id,
                    'observaciones' => $model->observaciones,
                ]);
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'equipos' => $equipos,
            'departamentos' => $departamentos,
        ]);
    }

    /**
     * Updates an existing Asignacion model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $equipos = ArrayHelper::map(
            Equipos::find()
                ->andWhere(['not in', 'id', BajaEquipo::find()->select('equipos_id')->where(['estado_baja' => 'Activa'])])
                ->orderBy(['numero_inventario' => SORT_ASC])
                ->all(),
            'id',
            function (Equipos $equipo) {
                return $equipo->numero_inventario . ' - ' . ($equipo->numero_serie ?: 'Sin número de serie');
            }
        );
        $departamentos = ArrayHelper::map(Departamentos::find()->orderBy(['descripcion' => SORT_ASC])->all(), 'id', 'descripcion');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            MovimientosInventario::registrar('Asignacion', $model->equipos_id, [
                'referencia_id' => $model->id,
                'departamento_destino_id' => $model->departamentos_id,
                'observaciones' => $model->observaciones,
            ]);
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'equipos' => $equipos,
            'departamentos' => $departamentos,
        ]);
    }

    /**
     * Deletes an existing Asignacion model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Asignacion model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Asignacion the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Asignacion::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
