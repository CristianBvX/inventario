<?php

use yii\db\Migration;

class m261012_000003_create_movimientos_inventario_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%movimientos_inventario}}', [
            'id' => $this->primaryKey(),
            'equipos_id' => $this->integer()->notNull(),
            'tipo_movimiento' => $this->string(30)->notNull(),
            'referencia_id' => $this->integer()->null(),
            'departamento_origen_id' => $this->integer()->null(),
            'departamento_destino_id' => $this->integer()->null(),
            'perfil_id' => $this->integer()->null(),
            'fecha_movimiento' => $this->dateTime()->notNull(),
            'observaciones' => $this->text()->null(),
        ], $tableOptions);

        $this->createIndex('idx-movimientos-equipos_id', '{{%movimientos_inventario}}', 'equipos_id');
        $this->createIndex('idx-movimientos-tipo_movimiento', '{{%movimientos_inventario}}', 'tipo_movimiento');
        $this->createIndex('idx-movimientos-fecha_movimiento', '{{%movimientos_inventario}}', 'fecha_movimiento');
        $this->createIndex('idx-movimientos-perfil_id', '{{%movimientos_inventario}}', 'perfil_id');

        $this->addForeignKey(
            'fk-movimientos-equipos',
            '{{%movimientos_inventario}}',
            'equipos_id',
            '{{%equipos}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-movimientos-departamento-origen',
            '{{%movimientos_inventario}}',
            'departamento_origen_id',
            '{{%departamentos}}',
            'id',
            'RESTRICT',
            'SET NULL'
        );
        $this->addForeignKey(
            'fk-movimientos-departamento-destino',
            '{{%movimientos_inventario}}',
            'departamento_destino_id',
            '{{%departamentos}}',
            'id',
            'RESTRICT',
            'SET NULL'
        );
        $this->addForeignKey(
            'fk-movimientos-perfil',
            '{{%movimientos_inventario}}',
            'perfil_id',
            '{{%perfil}}',
            'id',
            'RESTRICT',
            'SET NULL'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-movimientos-perfil', '{{%movimientos_inventario}}');
        $this->dropForeignKey('fk-movimientos-departamento-destino', '{{%movimientos_inventario}}');
        $this->dropForeignKey('fk-movimientos-departamento-origen', '{{%movimientos_inventario}}');
        $this->dropForeignKey('fk-movimientos-equipos', '{{%movimientos_inventario}}');
        $this->dropTable('{{%movimientos_inventario}}');
    }
}
