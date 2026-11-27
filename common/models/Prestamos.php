<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Modelo para el control de préstamos temporales de equipos.
 */
class Prestamos extends ActiveRecord
{
    public static function tableName()
    {
        return 'prestamos';
    }

    public function rules()
    {
        return [
            [['equipos_id', 'perfil_id', 'fecha_salida', 'fecha_devolucion_programada'], 'required'],
            [['equipos_id', 'perfil_id'], 'integer'],
            [['fecha_salida', 'fecha_devolucion_programada', 'fecha_devolucion'], 'safe'],
            [['observaciones'], 'string'],
            [['estado'], 'in', 'range' => ['Prestado', 'Devuelto']],
            [['estado'], 'default', 'value' => 'Prestado'],
            [['equipos_id'], 'exist', 'skipOnError' => true, 'targetClass' => Equipos::class, 'targetAttribute' => ['equipos_id' => 'id']],
            [['perfil_id'], 'exist', 'skipOnError' => true, 'targetClass' => Perfil::class, 'targetAttribute' => ['perfil_id' => 'id']],
            [['fecha_devolucion_programada'], 'compare', 'compareAttribute' => 'fecha_salida', 'operator' => '>=', 'when' => function ($model) {
                return $model->fecha_devolucion_programada !== null && $model->fecha_devolucion_programada !== '';
            }, 'whenClient' => "function (attribute, value) { return value !== ''; }", 'message' => 'La fecha prevista de devolución debe ser posterior a la fecha de salida.'],
            [['fecha_devolucion'], 'compare', 'compareAttribute' => 'fecha_salida', 'operator' => '>=', 'when' => function ($model) {
                return $model->fecha_devolucion !== null && $model->fecha_devolucion !== '';
            }, 'whenClient' => "function (attribute, value) { return value !== ''; }", 'message' => 'La fecha de devolución debe ser posterior a la fecha de salida.'],
            [['equipos_id'], 'validateEquipoDisponible'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'equipos_id' => 'Equipo',
            'perfil_id' => 'Responsable',
            'fecha_salida' => 'Fecha de salida',
            'fecha_devolucion_programada' => 'Devolución programada',
            'fecha_devolucion' => 'Fecha de devolución',
            'estado' => 'Estado',
            'observaciones' => 'Observaciones',
        ];
    }

    public function getEquipo()
    {
        return $this->hasOne(Equipos::class, ['id' => 'equipos_id']);
    }

    public function getResponsable()
    {
        return $this->hasOne(Perfil::class, ['id' => 'perfil_id']);
    }

    public function validateEquipoDisponible($attribute)
    {
        if ($this->estado !== 'Prestado' || !$this->$attribute) {
            return;
        }

        $query = self::find()
            ->where([
                'equipos_id' => $this->$attribute,
                'estado' => 'Prestado',
            ])
            ->andWhere(['<>', 'id', (int) $this->id]);

        if ($query->exists()) {
            $this->addError($attribute, 'Este equipo ya tiene un préstamo activo.');
        }
    }
}
