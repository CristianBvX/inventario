<?php

namespace common\models;

use InvalidArgumentException;
use Yii;
use yii\db\ActiveRecord;

/**
 * Bitácora inmutable de movimientos de los equipos.
 */
class MovimientosInventario extends ActiveRecord
{
    public static function tableName()
    {
        return 'movimientos_inventario';
    }

    public function rules()
    {
        return [
            [['equipos_id', 'tipo_movimiento', 'fecha_movimiento'], 'required'],
            [['equipos_id', 'referencia_id', 'departamento_origen_id', 'departamento_destino_id', 'perfil_id'], 'integer'],
            [['fecha_movimiento'], 'safe'],
            [['observaciones'], 'string'],
            [['tipo_movimiento'], 'string', 'max' => 30],
            [['equipos_id'], 'exist', 'skipOnError' => true, 'targetClass' => Equipos::class, 'targetAttribute' => ['equipos_id' => 'id']],
            [['departamento_origen_id'], 'exist', 'skipOnError' => true, 'targetClass' => Departamentos::class, 'targetAttribute' => ['departamento_origen_id' => 'id']],
            [['departamento_destino_id'], 'exist', 'skipOnError' => true, 'targetClass' => Departamentos::class, 'targetAttribute' => ['departamento_destino_id' => 'id']],
            [['perfil_id'], 'exist', 'skipOnError' => true, 'targetClass' => Perfil::class, 'targetAttribute' => ['perfil_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'equipos_id' => 'Equipo',
            'tipo_movimiento' => 'Movimiento',
            'referencia_id' => 'Referencia',
            'departamento_origen_id' => 'Departamento de origen',
            'departamento_destino_id' => 'Departamento de destino',
            'perfil_id' => 'Responsable',
            'fecha_movimiento' => 'Fecha del movimiento',
            'observaciones' => 'Observaciones',
        ];
    }

    public function getEquipo()
    {
        return $this->hasOne(Equipos::class, ['id' => 'equipos_id']);
    }

    public function getDepartamentoOrigen()
    {
        return $this->hasOne(Departamentos::class, ['id' => 'departamento_origen_id']);
    }

    public function getDepartamentoDestino()
    {
        return $this->hasOne(Departamentos::class, ['id' => 'departamento_destino_id']);
    }

    public function getResponsable()
    {
        return $this->hasOne(Perfil::class, ['id' => 'perfil_id']);
    }

    public static function registrar(string $tipoMovimiento, int $equipoId, array $attributes = []): self
    {
        $movimiento = new self(array_merge($attributes, [
            'equipos_id' => $equipoId,
            'tipo_movimiento' => $tipoMovimiento,
            'fecha_movimiento' => $attributes['fecha_movimiento'] ?? date('Y-m-d H:i:s'),
            'perfil_id' => $attributes['perfil_id'] ?? self::perfilActualId(),
        ]));

        if (!$movimiento->save()) {
            throw new InvalidArgumentException('No se pudo registrar el movimiento: ' . json_encode($movimiento->errors, JSON_UNESCAPED_UNICODE));
        }

        return $movimiento;
    }

    public static function perfilActualId(): ?int
    {
        if (Yii::$app->user->isGuest || !Yii::$app->user->identity) {
            return null;
        }

        $perfilId = Yii::$app->user->identity->perfilId;

        return is_numeric($perfilId) ? (int) $perfilId : null;
    }
}
