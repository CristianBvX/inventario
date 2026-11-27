<?php

use yii\helpers\Html;
?>
<div class="pdf-hero">
    <div>
        <p class="pdf-tag"><strong>Resumen</strong></p>
        <h2>Equipos por departamento</h2>
        <p class="pdf-subtitle">Listado de equipos asignados agrupados por departamento.</p>
    </div>
    <div class="pdf-hero-meta">
        <p class="pdf-meta-label">Actualizado</p>
        <p class="pdf-meta-value"><?= date('d/m/Y H:i') ?></p>
    </div>
</div>

<table class="pdf-summary-table">
    <tr>
        <td>
            <p class="pdf-meta-label">Total de equipos</p>
            <strong><?= Html::encode($total) ?></strong>
        </td>
        <?php foreach ($porDepartamento as $dep => $cantidad): ?>
            <td>
                <p class="pdf-meta-label"><?= Html::encode($dep) ?></p>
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
    <p>No hay equipos asignados con los filtros indicados.</p>
<?php endif; ?>
