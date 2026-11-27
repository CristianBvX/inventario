<?php

use backend\forms\reportes\InventarioReportRequest;
use common\helpers\InputHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var InventarioReportRequest $filter */
$filter = $filter ?? new InventarioReportRequest();
$pdfUrl = Url::to(array_merge(['inventario'], Yii::$app->request->queryParams, ['format' => 'pdf']));
$this->registerCssFile('@web/css/reportes-inventario.css', ['depends' => [\yii\bootstrap5\BootstrapAsset::class]]);
?>
<div class="reportes-inventario">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h2>Reporte de Inventario</h2>
            <p class="text-muted mb-0">Consulta la trazabilidad de los movimientos de los equipos.</p>
        </div>
        <a href="<?= Html::encode($pdfUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-file-pdf me-1"></i> Exportar PDF
        </a>
    </div>

    <?php $form = ActiveForm::begin([
        'method' => 'get',
        'action' => Url::to(['reportes/inventario']),
        'options' => ['class' => 'card card-body shadow-sm mb-4'],
    ]); ?>
        <div class="row g-3">
            <div class="col-lg-3 col-md-6">
                <?= InputHelper::iconSelect2Field($form, $filter, 'equipo_id', 'fa-desktop', $equipos, ['placeholder' => 'Equipo'], ['allowClear' => true]) ?>
            </div>
            <div class="col-lg-3 col-md-6">
                <?= InputHelper::iconSelect2Field($form, $filter, 'tipo_movimiento', 'fa-exchange-alt', $tiposMovimiento, ['placeholder' => 'Movimiento'], ['allowClear' => true]) ?>
            </div>
            <div class="col-lg-3 col-md-6">
                <?= InputHelper::iconSelect2Field($form, $filter, 'perfil_id', 'fa-user', $responsables, ['placeholder' => 'Responsable'], ['allowClear' => true]) ?>
            </div>
            <div class="col-lg-3 col-md-6">
                <?= InputHelper::iconSelect2Field($form, $filter, 'departamento_destino_id', 'fa-building', $departamentos, ['placeholder' => 'Departamento destino'], ['allowClear' => true]) ?>
            </div>
            <div class="col-lg-3 col-md-6">
                <?= $form->field($filter, 'fecha_desde')->input('date') ?>
            </div>
            <div class="col-lg-3 col-md-6">
                <?= $form->field($filter, 'fecha_hasta')->input('date') ?>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Aplicar filtros</button>
            <a href="<?= Url::to(['reportes/inventario']) ?>" class="btn btn-outline-secondary">Limpiar filtros</a>
        </div>
    <?php ActiveForm::end(); ?>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-body border-primary h-100">
                <span class="text-muted">Movimientos encontrados</span>
                <strong class="fs-4"><?= Html::encode($total) ?></strong>
            </div>
        </div>
        <?php foreach ($porTipo as $tipo => $cantidad): ?>
            <div class="col-md-4 col-lg-2">
                <div class="card card-body h-100">
                    <span class="text-muted small"><?= Html::encode($tiposMovimiento[$tipo] ?? $tipo) ?></span>
                    <strong class="fs-5"><?= Html::encode($cantidad) ?></strong>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?php if ($items): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Equipo</th>
                                <th>Movimiento</th>
                                <th>Responsable</th>
                                <th>Origen</th>
                                <th>Destino</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= Html::encode($item['fecha']) ?></td>
                                    <td><?= Html::encode($item['equipo']) ?></td>
                                    <td><?= Html::encode($tiposMovimiento[$item['movimiento']] ?? $item['movimiento']) ?></td>
                                    <td><?= Html::encode($item['responsable']) ?></td>
                                    <td><?= Html::encode($item['origen']) ?></td>
                                    <td><?= Html::encode($item['destino']) ?></td>
                                    <td><?= Html::encode($item['observaciones']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-4 alert alert-warning mb-0">No hay movimientos con los filtros seleccionados.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
