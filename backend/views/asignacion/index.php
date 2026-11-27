<?php

use common\models\Asignacion;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\search\AsignacionSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Asignaciones';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="asignacion-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Crear asignación', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'equipos_id',
                'label' => 'Equipo',
                'value' => function (Asignacion $model) {
                    return $model->equipos
                        ? $model->equipos->numero_inventario
                        : '(sin equipo)';
                },
            ],
            'observaciones:ntext',
            'fecha_asignacion',
            [
                'attribute' => 'departamentos_id',
                'label' => 'Departamento',
                'value' => function (Asignacion $model) {
                    return $model->departamentos
                        ? $model->departamentos->descripcion
                        : '(sin departamento)';
                },
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Asignacion $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
