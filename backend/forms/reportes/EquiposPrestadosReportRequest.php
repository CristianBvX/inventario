<?php

namespace backend\forms\reportes;

/**
 * Filtros para el reporte de equipos actualmente prestados.
 */
class EquiposPrestadosReportRequest extends BaseReportRequest
{
    protected const INT_ATTRIBUTES = [
        'perfil_id',
        'tipo_equipo_id',
    ];

    public ?int $perfil_id = null;
    public ?int $tipo_equipo_id = null;

    public function rules(): array
    {
        return [
            [['perfil_id', 'tipo_equipo_id'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'perfil_id'      => 'Responsable',
            'tipo_equipo_id' => 'Tipo de equipo',
        ];
    }
}
