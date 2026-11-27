<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var backend\models\search\PrestamosSearch $model */
?>
<div class="prestamos-search">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>
    <?= $form->field($model, 'estado')->dropDownList([
        '' => 'Todos',
        'Prestado' => 'Prestado',
        'Devuelto' => 'Devuelto',
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Limpiar', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
