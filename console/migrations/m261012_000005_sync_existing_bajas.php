<?php

use yii\db\Migration;

class m261012_000005_sync_existing_bajas extends Migration
{
    public function safeUp()
    {
        $this->execute(
            "UPDATE equipos e
             INNER JOIN baja_equipo b ON b.equipos_id = e.id
             INNER JOIN estado_equipo ee ON ee.descripcion = 'Baja'
             SET e.estado_equipo_id = ee.id"
        );

        $this->execute(
            "UPDATE prestamos p
             INNER JOIN baja_equipo b ON b.equipos_id = p.equipos_id
             SET p.estado = 'Devuelto', p.fecha_devolucion = COALESCE(b.fecha_baja, NOW())
             WHERE p.estado = 'Prestado'"
        );

        $this->execute(
            "INSERT INTO movimientos_inventario
                (equipos_id, tipo_movimiento, referencia_id, fecha_movimiento, observaciones, perfil_id)
             SELECT b.equipos_id, 'Baja', b.id, COALESCE(b.fecha_baja, NOW()), b.observaciones, NULL
             FROM baja_equipo b
             WHERE NOT EXISTS (
                 SELECT 1
                 FROM movimientos_inventario m
                 WHERE m.tipo_movimiento = 'Baja' AND m.referencia_id = b.id
             )"
        );

        $this->execute(
            "INSERT INTO movimientos_inventario
                (equipos_id, tipo_movimiento, referencia_id, perfil_id, fecha_movimiento, observaciones)
             SELECT p.equipos_id, 'Devolucion', p.id, p.perfil_id,
                    COALESCE(p.fecha_devolucion, NOW()),
                    'Devolución automática por baja del equipo.'
             FROM prestamos p
             INNER JOIN baja_equipo b ON b.equipos_id = p.equipos_id
             WHERE p.estado = 'Devuelto'
               AND p.fecha_devolucion IS NOT NULL
               AND NOT EXISTS (
                   SELECT 1
                   FROM movimientos_inventario m
                   WHERE m.tipo_movimiento = 'Devolucion' AND m.referencia_id = p.id
               )"
        );
    }

    public function safeDown()
    {
        // La sincronización de datos no se revierte para evitar reactivar equipos dados de baja.
    }
}
