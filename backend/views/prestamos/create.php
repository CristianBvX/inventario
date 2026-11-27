<?php

use yii\helpers\Html;

$this->title = 'Crear préstamo';
$this->params['breadcrumbs'][] = ['label' => 'Préstamos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="prestamos-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'equipos' => $equipos,
        'responsables' => $responsables,
    ]) ?>
</div>
