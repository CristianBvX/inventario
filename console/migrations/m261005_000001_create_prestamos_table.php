<?php

use yii\db\Migration;

class m261005_000001_create_prestamos_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%prestamos}}', [
            'id' => $this->primaryKey(),
            'equipos_id' => $this->integer()->notNull(),
            'perfil_id' => $this->integer()->notNull(),
            'fecha_salida' => $this->dateTime()->notNull(),
            'fecha_devolucion_programada' => $this->dateTime()->null(),
            'fecha_devolucion' => $this->dateTime()->null(),
            'estado' => $this->string(20)->notNull()->defaultValue('Prestado'),
            'observaciones' => $this->text()->null(),
        ], $tableOptions);

        $this->createIndex(
            'idx-prestamos-equipos_id',
            '{{%prestamos}}',
            'equipos_id'
        );
        $this->createIndex(
            'idx-prestamos-perfil_id',
            '{{%prestamos}}',
            'perfil_id'
        );
        $this->createIndex(
            'idx-prestamos-estado',
            '{{%prestamos}}',
            'estado'
        );

        $this->addForeignKey(
            'fk-prestamos-equipos',
            '{{%prestamos}}',
            'equipos_id',
            '{{%equipos}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-prestamos-perfil',
            '{{%prestamos}}',
            'perfil_id',
            '{{%perfil}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-prestamos-perfil', '{{%prestamos}}');
        $this->dropForeignKey('fk-prestamos-equipos', '{{%prestamos}}');
        $this->dropTable('{{%prestamos}}');
    }
}
