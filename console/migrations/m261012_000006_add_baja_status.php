<?php

use yii\db\Migration;

class m261012_000006_add_baja_status extends Migration
{
    public function safeUp()
    {
        $this->addColumn(
            '{{%baja_equipo}}',
            'estado_baja',
            $this->string(20)->notNull()->defaultValue('Activa')
        );
    }

    public function safeDown()
    {
        $this->dropColumn('{{%baja_equipo}}', 'estado_baja');
    }
}
