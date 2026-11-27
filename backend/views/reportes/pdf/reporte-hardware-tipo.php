<?php

use yii\helpers\Html;

/**
 * Vista PDF genérica para reportes de hardware por tipo.
 *
 * @var string $tituloReporte
 * @var string $tipo
 * @var int    $total
 * @var array  $porEstado
 * @var array  $items
 */
?>
<div class="pdf-hero">
    <div>
        <p class="pdf-tag"><strong>Inventario</strong></p>
        <h2><?= Html::encode($tituloReporte) ?></h2>
        <p class="pdf-subtitle">Listado de <?= Html::encode(strtolower($tituloReporte)) ?> registrados en el sistema.</p>
    </div>
    <div class="pdf-hero-meta">
        <p class="pdf-meta-label">Actualizado</p>
        <p class="pdf-meta-value"><?= date('d/m/Y H:i') ?></p>
    </div>
</div>

<table class="pdf-summary-table">
    <tr>
        <td>
            <p class="pdf-meta-label">Total encontrados</p>
            <strong><?= Html::encode($total) ?></strong>
        </td>
        <?php foreach ($porEstado as $estado => $cantidad): ?>
            <td>
                <p class="pdf-meta-label"><?= Html::encode($estado) ?></p>
                <strong><?= Html::encode($cantidad) ?></strong>
            </td>
        <?php endforeach; ?>
    </tr>
</table>

<?php if ($items): ?>
    <div class="table-container">
        <table class="table-pdf">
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
    <p>No hay equipos registrados con los filtros indicados.</p>
<?php endif; ?>
