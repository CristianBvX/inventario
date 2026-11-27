<?php

use yii\db\Migration;
use yii\db\Expression;

class m261005_000002_require_planned_return_date extends Migration
{
    public function safeUp()
    {
        $this->update(
            '{{%prestamos}}',
            ['fecha_devolucion_programada' => new Expression('fecha_salida')],
            ['fecha_devolucion_programada' => null]
        );

        $this->alterColumn(
            '{{%prestamos}}',
            'fecha_devolucion_programada',
            $this->dateTime()->notNull()
        );
    }

    public function safeDown()
    {
        $this->alterColumn(
            '{{%prestamos}}',
            'fecha_devolucion_programada',
            $this->dateTime()->null()
        );
    }
}
