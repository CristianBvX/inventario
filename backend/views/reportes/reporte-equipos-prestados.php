<?php

use backend\forms\reportes\EquiposPrestadosReportRequest;
use common\helpers\InputHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var EquiposPrestadosReportRequest $filter */
$filter = $filter ?? new EquiposPrestadosReportRequest();
$pdfUrl = Url::to(array_merge(['reportes/equipos-prestados'], Yii::$app->request->queryParams, ['format' => 'pdf']));
$this->registerCssFile('@web/css/reportes-inventario.css', ['depends' => [\yii\bootstrap5\BootstrapAsset::class]]);
?>
<div class="reporte-equipos-prestados">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2>Equipos prestados</h2>
            <p class="text-muted mb-0">Equipos con préstamo activo al momento de la consulta.</p>
        </div>
        <a href="<?= Html::encode($pdfUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-file-pdf me-1"></i> Exportar PDF
        </a>
    </div>

    <?php $form = ActiveForm::begin([
        'method'  => 'get',
        'action'  => Url::to(['reportes/equipos-prestados']),
        'options' => ['class' => 'card card-body shadow-sm mb-4'],
    ]); ?>
        <div class="row g-3">
            <div class="col-lg-4 col-md-6">
                <?= InputHelper::iconSelect2Field($form, $filter, 'perfil_id', 'fa-user', $responsables, ['placeholder' => 'Todos los responsables'], ['allowClear' => true]) ?>
            </div>
            <div class="col-lg-4 col-md-6">
                <?= InputHelper::iconSelect2Field($form, $filter, 'tipo_equipo_id', 'fa-desktop', $tiposEquipo, ['placeholder' => 'Todos los tipos'], ['allowClear' => true]) ?>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Aplicar filtros</button>
            <a href="<?= Url::to(['reportes/equipos-prestados']) ?>" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    <?php ActiveForm::end(); ?>

    <!-- Tarjetas resumen -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-body border-warning h-100">
                <span class="text-muted">Préstamos activos</span>
                <strong class="fs-4"><?= Html::encode($total) ?></strong>
            </div>
        </div>
        <?php foreach ($porTipo as $tipo => $cantidad): ?>
            <div class="col-md-4 col-lg-2">
                <div class="card card-body h-100">
                    <span class="text-muted small"><?= Html::encode($tipo) ?></span>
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
                                <th>No. Inventario</th>
                                <th>Tipo</th>
                                <th>Marca</th>
                                <th>Responsable</th>
                                <th>Fecha salida</th>
                                <th>Dev. programada</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= Html::encode($item['inventario']) ?></td>
                                    <td><?= Html::encode($item['tipo']) ?></td>
                                    <td><?= Html::encode($item['marca']) ?></td>
                                    <td><?= Html::encode($item['responsable']) ?></td>
                                    <td><?= Html::encode($item['fecha_salida']) ?></td>
                                    <td><?= Html::encode($item['fecha_prog']) ?></td>
                                    <td><?= Html::encode($item['observaciones']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-4 alert alert-info mb-0">No hay equipos prestados actualmente.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
