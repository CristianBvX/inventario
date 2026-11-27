<?php

use yii\db\Migration;

class m261012_000004_add_baja_estado_equipo extends Migration
{
    public function safeUp()
    {
        $exists = (new \yii\db\Query())
            ->from('{{%estado_equipo}}')
            ->where(['descripcion' => 'Baja'])
            ->exists();

        if (!$exists) {
            $this->insert('{{%estado_equipo}}', ['descripcion' => 'Baja']);
        }
    }

    public function safeDown()
    {
        $this->delete('{{%estado_equipo}}', ['descripcion' => 'Baja']);
    }
}
