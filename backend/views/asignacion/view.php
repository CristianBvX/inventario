<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Asignacion $model */

$this->title = 'Asignación #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Asignaciones', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="asignacion-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Eliminar', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => '¿Seguro que deseas eliminar esta asignación?',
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
                'value' => $model->equipos
                    ? $model->equipos->numero_inventario
                    : 'No definido',
            ],
            'observaciones:ntext',
            'fecha_asignacion',
            [
                'label' => 'Departamento',
                'value' => $model->departamentos
                    ? $model->departamentos->descripcion
                    : 'No definido',
            ],
        ],
    ]) ?>

</div>
