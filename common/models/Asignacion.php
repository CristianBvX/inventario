<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "asignacion".
 *
 * @property int $id
 * @property int $equipos_id
 * @property string|null $observaciones
 * @property string $fecha_asignacion
 * @property int $departamentos_id
 *
 * @property Departamentos $departamentos
 * @property Equipos $equipos
 */
class Asignacion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'asignacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['equipos_id', 'fecha_asignacion', 'departamentos_id'], 'required'],
            [['equipos_id', 'departamentos_id'], 'integer'],
            [['observaciones'], 'string'],
            [['fecha_asignacion'], 'safe'],
            [['equipos_id'], 'unique',
                'targetClass' => self::class,
                'message' => 'Este equipo ya está asignado a un departamento.',
            ],
            [['departamentos_id'], 'exist', 'skipOnError' => true, 'targetClass' => Departamentos::class, 'targetAttribute' => ['departamentos_id' => 'id']],
            [['equipos_id'], 'exist', 'skipOnError' => true, 'targetClass' => Equipos::class, 'targetAttribute' => ['equipos_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'equipos_id' => 'Equipos ID',
            'observaciones' => 'Observaciones',
            'fecha_asignacion' => 'Fecha de asignación',
            'departamentos_id' => 'Departamento',
        ];
    }

    /**
     * Gets query for [[Departamentos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepartamentos()
    {
        return $this->hasOne(Departamentos::class, ['id' => 'departamentos_id']);
    }

    /**
     * Gets query for [[Equipos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEquipos()
    {
        return $this->hasOne(Equipos::class, ['id' => 'equipos_id']);
    }
}
