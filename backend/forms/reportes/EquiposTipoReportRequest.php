<?php

namespace backend\forms\reportes;

/**
 * Filtros para los reportes de equipos filtrados por tipo de hardware
 * (computadoras, impresoras, reguladores, cañones).
 */
class EquiposTipoReportRequest extends BaseReportRequest
{
    protected const INT_ATTRIBUTES = [
        'departamento_id',
        'estado_equipo_id',
    ];

    public ?int $departamento_id = null;
    public ?int $estado_equipo_id = null;

    public function rules(): array
    {
        return [
            [['departamento_id', 'estado_equipo_id'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'departamento_id'  => 'Departamento',
            'estado_equipo_id' => 'Estado',
        ];
    }
}
