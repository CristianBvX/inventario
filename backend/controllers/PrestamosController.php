<?php

namespace backend\controllers;

use common\models\Equipos;
use common\models\BajaEquipo;
use common\models\Perfil;
use common\models\Prestamos;
use common\models\MovimientosInventario;
use backend\models\search\PrestamosSearch;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\PermisosHelpers;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class PrestamosController extends Controller
{
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete', 'devolver'],
                'rules' => [
                    [
                        'actions' => ['index', 'view', 'create', 'devolver'],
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
        ]);
    }

    public function actionIndex()
    {
        $searchModel = new PrestamosSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new Prestamos();
        $model->fecha_salida = date('Y-m-d H:i:s');

        if ($this->request->isPost && $model->load($this->request->post())) {
            $this->normalizarFechas($model);
            if ($model->save()) {
                MovimientosInventario::registrar('Prestamo', $model->equipos_id, [
                    'referencia_id' => $model->id,
                    'perfil_id' => $model->perfil_id,
                    'fecha_movimiento' => $model->fecha_salida,
                    'observaciones' => $model->observaciones,
                ]);
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', $this->formParams($model));
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            $this->normalizarFechas($model);
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', $this->formParams($model));
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    public function actionDevolver($id)
    {
        $model = $this->findModel($id);

        if ($model->estado === 'Devuelto') {
            Yii::$app->session->setFlash('warning', 'Este préstamo ya fue devuelto.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $model->estado = 'Devuelto';
        $model->fecha_devolucion = date('Y-m-d H:i:s');

        if ($model->save()) {
            MovimientosInventario::registrar('Devolucion', $model->equipos_id, [
                'referencia_id' => $model->id,
                'perfil_id' => $model->perfil_id,
                'fecha_movimiento' => $model->fecha_devolucion,
                'observaciones' => $model->observaciones,
            ]);
            Yii::$app->session->setFlash('success', 'La devolución se registró correctamente.');
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    protected function findModel($id)
    {
        if (($model = Prestamos::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('El préstamo solicitado no existe.');
    }

    private function formParams(Prestamos $model): array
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
            'responsables' => ArrayHelper::map(
                Perfil::find()->orderBy(['nombre' => SORT_ASC, 'apellido' => SORT_ASC])->all(),
                'id',
                function (Perfil $perfil) {
                    return $perfil->nombreCompleto;
                }
            ),
        ];
    }

    private function normalizarFechas(Prestamos $model): void
    {
        foreach (['fecha_salida', 'fecha_devolucion_programada', 'fecha_devolucion'] as $attribute) {
            if ($model->$attribute) {
                $model->$attribute = str_replace('T', ' ', $model->$attribute);
                if (strlen($model->$attribute) === 16) {
                    $model->$attribute .= ':00';
                }
            }
        }
    }
}
