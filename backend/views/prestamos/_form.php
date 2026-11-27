<?php

use kartik\select2\Select2;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var common\models\Prestamos $model */
/** @var array $equipos */
/** @var array $responsables */
?>

<div class="prestamos-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'equipos_id')->widget(Select2::class, [
        'data' => $equipos,
        'options' => ['placeholder' => 'Seleccione un equipo...'],
        'pluginOptions' => ['allowClear' => true],
    ]) ?>

    <?= $form->field($model, 'perfil_id')->widget(Select2::class, [
        'data' => $responsables,
        'options' => ['placeholder' => 'Seleccione un responsable...'],
        'pluginOptions' => ['allowClear' => true],
    ]) ?>

    <?= $form->field($model, 'fecha_salida')->input('datetime-local', [
        'value' => $model->fecha_salida ? date('Y-m-d\\TH:i', strtotime($model->fecha_salida)) : '',
    ]) ?>

    <?= $form->field($model, 'fecha_devolucion_programada')->input('datetime-local', [
        'value' => $model->fecha_devolucion_programada
            ? date('Y-m-d\\TH:i', strtotime($model->fecha_devolucion_programada))
            : '',
    ]) ?>

    <?= $form->field($model, 'fecha_devolucion')->input('datetime-local', [
        'value' => $model->fecha_devolucion
            ? date('Y-m-d\\TH:i', strtotime($model->fecha_devolucion))
            : '',
    ]) ?>

    <?= $form->field($model, 'estado')->dropDownList([
        'Prestado' => 'Prestado',
        'Devuelto' => 'Devuelto',
    ]) ?>

    <?= $form->field($model, 'observaciones')->textarea(['rows' => 5]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar préstamo', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
