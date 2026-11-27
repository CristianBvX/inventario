<?php

use common\models\Prestamos;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Préstamos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="prestamos-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Crear préstamo', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\\grid\\SerialColumn'],
            'id',
            [
                'label' => 'Equipo',
                'attribute' => 'equipos_id',
                'value' => static function (Prestamos $model) {
                    return $model->equipo ? $model->equipo->numero_inventario : '(sin equipo)';
                },
            ],
            [
                'label' => 'Responsable',
                'attribute' => 'perfil_id',
                'value' => static function (Prestamos $model) {
                    return $model->responsable ? $model->responsable->nombreCompleto : '(sin responsable)';
                },
            ],
            [
                'attribute' => 'fecha_salida',
                'format' => ['datetime', 'php:Y-m-d H:i'],
            ],
            [
                'attribute' => 'fecha_devolucion_programada',
                'format' => ['datetime', 'php:Y-m-d H:i'],
            ],
            'estado',
            [
                'class' => ActionColumn::className(),
                'template' => '{view} {update} {devolver} {delete}',
                'urlCreator' => static function ($action, Prestamos $model) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
                'buttons' => [
                    'devolver' => static function ($url, Prestamos $model) {
                        if ($model->estado !== 'Prestado') {
                            return '';
                        }

                        return Html::a('<span class="ri-arrow-go-back-line"></span>', $url, [
                            'title' => 'Registrar devolución',
                            'aria-label' => 'Registrar devolución',
                            'data-confirm' => '¿Registrar la devolución de este equipo?',
                            'data-method' => 'post',
                        ]);
                    },
                ],
            ],
        ],
    ]) ?>
</div>
