<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

/** @var yii\web\View $this */
/** @var common\models\BajaEquipo $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="baja-equipo-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'equipos_id')->widget(Select2::class, [
        'data' => $equipos,
        'options' => ['placeholder' => 'Seleccione un equipo...'],
        'pluginOptions' => ['allowClear' => true],
    ]) ?>

    <?= $form->field($model, 'observaciones')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'tipo_baja_id')->widget(Select2::class, [
        'data' => $tiposBaja,
        'options' => ['placeholder' => 'Seleccione el tipo de baja...'],
        'pluginOptions' => ['allowClear' => true],
    ]) ?>

    <?= $form->field($model, 'fecha_baja')->input('datetime-local', [
        'value' => $model->fecha_baja
            ? date('Y-m-d\\TH:i', strtotime($model->fecha_baja))
            : date('Y-m-d\\TH:i'),
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar baja', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
