<?php

use backend\forms\reportes\EquiposTipoReportRequest;
use common\helpers\InputHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/**
 * Vista genérica para reportes de hardware por tipo.
 *
 * @var EquiposTipoReportRequest $filter
 * @var string $tipo          Nombre del tipo (Computadora, Impresora, etc.)
 * @var string $tituloReporte Título del reporte
 * @var array  $items
 * @var int    $total
 * @var array  $porEstado
 * @var array  $departamentos
 * @var array  $estados
 */
$filter    = $filter ?? new EquiposTipoReportRequest();
$this->registerCssFile('@web/css/reportes-inventario.css', ['depends' => [\yii\bootstrap5\BootstrapAsset::class]]);

// Determinar la ruta actual según el tipo de hardware
$rutaMap = [
    'Computadora' => 'computadoras',
    'Impresora'   => 'impresoras',
    'Regulador'   => 'reguladores',
    'Cañón'       => 'canones',
];
$rutaActual = $rutaMap[$tipo] ?? 'computadoras';
$pdfUrl = Url::to(array_merge(['reportes/' . $rutaActual], Yii::$app->request->queryParams, ['format' => 'pdf']));
?>
<div class="reporte-hardware-tipo">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2><?= Html::encode($tituloReporte) ?></h2>
            <p class="text-muted mb-0">Inventario de <?= Html::encode(strtolower($tituloReporte)) ?> registrados en el sistema.</p>
        </div>
        <a href="<?= Html::encode($pdfUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-file-pdf me-1"></i> Exportar PDF
        </a>
    </div>

    <?php $form = ActiveForm::begin([
        'method'  => 'get',
        'action'  => Url::to(['reportes/' . $rutaActual]),
        'options' => ['class' => 'card card-body shadow-sm mb-4'],
    ]); ?>
        <div class="row g-3">
            <div class="col-lg-4 col-md-6">
                <?= InputHelper::iconSelect2Field($form, $filter, 'departamento_id', 'fa-building', $departamentos, ['placeholder' => 'Todos los departamentos'], ['allowClear' => true]) ?>
            </div>
            <div class="col-lg-4 col-md-6">
                <?= InputHelper::iconSelect2Field($form, $filter, 'estado_equipo_id', 'fa-circle', $estados, ['placeholder' => 'Todos los estados'], ['allowClear' => true]) ?>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Aplicar filtros</button>
            <a href="<?= Url::to(['reportes/' . $rutaActual]) ?>" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    <?php ActiveForm::end(); ?>

    <!-- Tarjetas resumen por estado -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-body border-primary h-100">
                <span class="text-muted">Total encontrados</span>
                <strong class="fs-4"><?= Html::encode($total) ?></strong>
            </div>
        </div>
        <?php foreach ($porEstado as $estado => $cantidad): ?>
            <div class="col-md-4 col-lg-2">
                <div class="card card-body h-100">
                    <span class="text-muted small"><?= Html::encode($estado) ?></span>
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
                                <th>No. Serie</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>Estado</th>
                                <th>Departamento</th>
                                <th>Fecha de alta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= Html::encode($item['inventario']) ?></td>
                                    <td><?= Html::encode($item['serie']) ?></td>
                                    <td><?= Html::encode($item['marca']) ?></td>
                                    <td><?= Html::encode($item['modelo']) ?></td>
                                    <td><?= Html::encode($item['estado']) ?></td>
                                    <td><?= Html::encode($item['departamento']) ?></td>
                                    <td><?= Html::encode($item['fecha_alta']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-4 alert alert-warning mb-0">No hay equipos registrados con los filtros seleccionados.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
