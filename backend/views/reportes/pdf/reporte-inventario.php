<?php

use yii\helpers\Html;

$tiposMovimiento = $tiposMovimiento ?? [];
?>
<div class="pdf-hero">
    <div>
        <p class="pdf-tag"><strong>Resumen</strong></p>
        <h2>Reporte de inventario</h2>
        <p class="pdf-subtitle">Bitácora de movimientos de los equipos tecnológicos.</p>
    </div>
    <div class="pdf-hero-meta">
        <p class="pdf-meta-label">Actualizado</p>
        <p class="pdf-meta-value"><?= date('d/m/Y H:i') ?></p>
    </div>
</div>

<table class="pdf-summary-table">
    <tr>
        <td>
            <p class="pdf-meta-label">Movimientos encontrados</p>
            <strong><?= Html::encode($total) ?></strong>
        </td>
        <?php foreach ($porTipo as $tipo => $cantidad): ?>
            <td>
                <p class="pdf-meta-label"><?= Html::encode($tiposMovimiento[$tipo] ?? $tipo) ?></p>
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
                    <th>Fecha</th>
                    <th>Equipo</th>
                    <th>Movimiento</th>
                    <th>Responsable</th>
                    <th>Origen</th>
                    <th>Destino</th>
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
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p>No hay movimientos para los filtros indicados.</p>
<?php endif; ?>
