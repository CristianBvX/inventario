<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Movimiento #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Movimientos de inventario', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="movimientos-inventario-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p class="text-muted">Este registro forma parte de la bitácora histórica y no puede editarse ni eliminarse.</p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Equipo',
                'value' => $model->equipo ? $model->equipo->numero_inventario : 'No definido',
            ],
            'tipo_movimiento',
            'referencia_id',
            [
                'label' => 'Departamento de origen',
                'value' => $model->departamentoOrigen ? $model->departamentoOrigen->descripcion : 'No definido',
            ],
            [
                'label' => 'Departamento de destino',
                'value' => $model->departamentoDestino ? $model->departamentoDestino->descripcion : 'No definido',
            ],
            [
                'label' => 'Responsable',
                'value' => $model->responsable ? $model->responsable->nombreCompleto : 'No definido',
            ],
            'fecha_movimiento',
            'observaciones:ntext',
        ],
    ]) ?>
</div>
