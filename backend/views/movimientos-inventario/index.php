<?php

use common\models\MovimientosInventario;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Movimientos de inventario';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="movimientos-inventario-index">
    <h1><?= Html::encode($this->title) ?></h1>
    <p class="text-muted">Bitácora de solo lectura de las operaciones realizadas sobre los equipos.</p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\\grid\\SerialColumn'],
            [
                'attribute' => 'fecha_movimiento',
                'format' => ['datetime', 'php:Y-m-d H:i'],
            ],
            [
                'attribute' => 'equipos_id',
                'label' => 'Equipo',
                'value' => static function (MovimientosInventario $model) {
                    return $model->equipo ? $model->equipo->numero_inventario : '(sin equipo)';
                },
            ],
            'tipo_movimiento',
            [
                'attribute' => 'perfil_id',
                'label' => 'Responsable',
                'value' => static function (MovimientosInventario $model) {
                    return $model->responsable ? $model->responsable->nombreCompleto : '(sin responsable)';
                },
            ],
            [
                'attribute' => 'departamento_destino_id',
                'label' => 'Departamento destino',
                'value' => static function (MovimientosInventario $model) {
                    return $model->departamentoDestino
                        ? $model->departamentoDestino->descripcion
                        : '(sin departamento)';
                },
            ],
            [
                'class' => ActionColumn::className(),
                'template' => '{view}',
                'urlCreator' => static function ($action, MovimientosInventario $model) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]) ?>
</div>
