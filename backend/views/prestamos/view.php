<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Préstamo #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Préstamos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="prestamos-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php if ($model->estado === 'Prestado'): ?>
            <?= Html::a('Registrar devolución', ['devolver', 'id' => $model->id], [
                'class' => 'btn btn-success',
                'data' => [
                    'confirm' => '¿Registrar la devolución de este equipo?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
        <?= Html::a('Eliminar', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => '¿Seguro que deseas eliminar este préstamo?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Equipo',
                'value' => $model->equipo ? $model->equipo->numero_inventario : 'No definido',
            ],
            [
                'label' => 'Responsable',
                'value' => $model->responsable ? $model->responsable->nombreCompleto : 'No definido',
            ],
            'fecha_salida',
            'fecha_devolucion_programada',
            'fecha_devolucion',
            'estado',
            'observaciones:ntext',
        ],
    ]) ?>
</div>
