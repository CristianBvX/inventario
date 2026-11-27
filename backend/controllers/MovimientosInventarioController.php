<?php

namespace backend\controllers;

use backend\models\search\MovimientosInventarioSearch;
use common\models\MovimientosInventario;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use common\models\PermisosHelpers;

class MovimientosInventarioController extends Controller
{
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => static function ($rule, $action) {
                            return PermisosHelpers::requerirMinimoRol('Admin')
                                && PermisosHelpers::requerirEstado('Activo');
                        },
                    ],
                ],
            ],
        ]);
    }

    public function actionIndex()
    {
        $searchModel = new MovimientosInventarioSearch();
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

    protected function findModel($id)
    {
        if (($model = MovimientosInventario::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('El movimiento solicitado no existe.');
    }
}
