<?php

namespace backend\forms\reportes;

/**
 * Filtros para el reporte de equipos por departamento.
 */
class EquiposPorDepartamentoReportRequest extends BaseReportRequest
{
    protected const INT_ATTRIBUTES = [
        'departamento_id',
        'tipo_equipo_id',
    ];

    public ?int $departamento_id = null;
    public ?int $tipo_equipo_id = null;

    public function rules(): array
    {
        return [
            [['departamento_id', 'tipo_equipo_id'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'departamento_id' => 'Departamento',
            'tipo_equipo_id'  => 'Tipo de equipo',
        ];
    }
}
