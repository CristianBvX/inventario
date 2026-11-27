<?php

namespace backend\forms\reportes;

class InventarioReportRequest extends BaseReportRequest
{
    protected const INT_ATTRIBUTES = [
        'equipo_id',
        'perfil_id',
        'departamento_destino_id',
    ];

    public ?int $equipo_id = null;
    public ?string $tipo_movimiento = null;
    public ?int $perfil_id = null;
    public ?int $departamento_destino_id = null;
    public ?string $fecha_desde = null;
    public ?string $fecha_hasta = null;

    public function rules(): array
    {
        return [
            [['equipo_id', 'perfil_id', 'departamento_destino_id'], 'integer'],
            [['tipo_movimiento', 'fecha_desde', 'fecha_hasta'], 'safe'],
        ];
    }

    public function obtenerFiltros(): array
    {
        return [
            'equipoId' => $this->equipo_id,
            'tipoMovimiento' => $this->tipo_movimiento,
            'perfilId' => $this->perfil_id,
            'departamentoDestinoId' => $this->departamento_destino_id,
            'fechaDesde' => $this->fecha_desde,
            'fechaHasta' => $this->fecha_hasta,
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'equipo_id' => 'Equipo',
            'tipo_movimiento' => 'Tipo de movimiento',
            'perfil_id' => 'Responsable',
            'departamento_destino_id' => 'Departamento destino',
            'fecha_desde' => 'Fecha desde',
            'fecha_hasta' => 'Fecha hasta',
        ];
    }
}
