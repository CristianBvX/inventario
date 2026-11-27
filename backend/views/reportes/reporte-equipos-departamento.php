<?php

use backend\forms\reportes\EquiposPorDepartamentoReportRequest;
use common\helpers\InputHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var EquiposPorDepartamentoReportRequest $filter */
$filter  = $filter ?? new EquiposPorDepartamentoReportRequest();
$pdfUrl  = Url::to(array_merge(['reportes/equipos-departamento'], Yii::$app->request->queryParams, ['format' => 'pdf']));
$this->registerCssFile('@web/css/reportes-inventario.css', ['depends' => [\yii\bootstrap5\BootstrapAsset::class]]);
?>
<div class="reporte-equipos-departamento">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2>Equipos por departamento</h2>
            <p class="text-muted mb-0">Equipos asignados agrupados por departamento (excluye bajas).</p>
        </div>
        <a href="<?= Html::encode($pdfUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-file-pdf me-1"></i> Exportar PDF
        </a>
    </div>

    <?php $form = ActiveForm::begin([
        'method'  => 'get',
        'action'  => Url::to(['reportes/equipos-departamento']),
        'options' => ['class' => 'card card-body shadow-sm mb-4'],
    ]); ?>
        <div class="row g-3">
            <div class="col-lg-4 col-md-6">
                <?= InputHelper::iconSelect2Field($form, $filter, 'departamento_id', 'fa-building', $departamentos, ['placeholder' => 'Todos los departamentos'], ['allowClear' => true]) ?>
            </div>
            <div class="col-lg-4 col-md-6">
                <?= InputHelper::iconSelect2Field($form, $filter, 'tipo_equipo_id', 'fa-desktop', $tiposEquipo, ['placeholder' => 'Todos los tipos'], ['allowClear' => true]) ?>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Aplicar filtros</button>
            <a href="<?= Url::to(['reportes/equipos-departamento']) ?>" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    <?php ActiveForm::end(); ?>

    <!-- Tarjetas de resumen por departamento -->
    <?php if ($porDepartamento): ?>
        <div class="row g-2 mb-4">
            <?php foreach ($porDepartamento as $dep => $cantidad): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-body text-center h-100 border-primary">
                        <span class="text-muted small"><?= Html::encode($dep) ?></span>
                        <strong class="fs-4"><?= Html::encode($cantidad) ?></strong>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-2">
        <div class="card-body py-2 px-3 d-flex align-items-center gap-2">
            <i class="fas fa-server text-primary"></i>
            <strong>Total de equipos:</strong> <?= Html::encode($total) ?>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?php if ($items): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Departamento</th>
                                <th>No. Inventario</th>
                                <th>Tipo</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>Estado</th>
                                <th>Fecha asignación</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= Html::encode($item['departamento']) ?></td>
                                    <td><?= Html::encode($item['inventario']) ?></td>
                                    <td><?= Html::encode($item['tipo']) ?></td>
                                    <td><?= Html::encode($item['marca']) ?></td>
                                    <td><?= Html::encode($item['modelo']) ?></td>
                                    <td><?= Html::encode($item['estado']) ?></td>
                                    <td><?= Html::encode($item['fecha_asignacion']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-4 alert alert-warning mb-0">No hay equipos asignados con los filtros seleccionados.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
