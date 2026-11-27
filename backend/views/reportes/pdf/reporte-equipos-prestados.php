<?php

use yii\helpers\Html;
?>
<div class="pdf-hero">
    <div>
        <p class="pdf-tag"><strong>Resumen</strong></p>
        <h2>Equipos prestados</h2>
        <p class="pdf-subtitle">Equipos con préstamo activo al momento de la consulta.</p>
    </div>
    <div class="pdf-hero-meta">
        <p class="pdf-meta-label">Actualizado</p>
        <p class="pdf-meta-value"><?= date('d/m/Y H:i') ?></p>
    </div>
</div>

<table class="pdf-summary-table">
    <tr>
        <td>
            <p class="pdf-meta-label">Préstamos activos</p>
            <strong><?= Html::encode($total) ?></strong>
        </td>
        <?php foreach ($porTipo as $tipo => $cantidad): ?>
            <td>
                <p class="pdf-meta-label"><?= Html::encode($tipo) ?></p>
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
                    <th>Tipo</th>
                    <th>Marca</th>
                    <th>Responsable</th>
                    <th>Fecha salida</th>
                    <th>Dev. programada</th>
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
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p>No hay equipos prestados actualmente.</p>
<?php endif; ?>
