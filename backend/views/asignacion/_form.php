<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/** @var yii\web\View $this */
/** @var common\models\Asignacion $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="asignacion-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'equipos_id')->widget(Select2::class, [
        'data' => $equipos,
        'options' => ['placeholder' => 'Seleccione un equipo...'],
        'pluginOptions' => ['allowClear' => true],
    ]) ?>

    <?= $form->field($model, 'observaciones')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'fecha_asignacion')->input('datetime-local', [
        'value' => $model->fecha_asignacion
            ? date('Y-m-d\\TH:i', strtotime($model->fecha_asignacion))
            : date('Y-m-d\\TH:i'),
    ]) ?>

    <?= $form->field($model, 'departamentos_id')->widget(Select2::class, [
        'data' => $departamentos,
        'options' => ['placeholder' => 'Seleccione un departamento...'],
        'pluginOptions' => ['allowClear' => true],
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar asignación', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
