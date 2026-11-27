<?php

namespace backend\models\search;

use common\models\MovimientosInventario;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class MovimientosInventarioSearch extends MovimientosInventario
{
    public function rules()
    {
        return [
            [['id', 'equipos_id', 'referencia_id', 'departamento_origen_id', 'departamento_destino_id', 'perfil_id'], 'integer'],
            [['tipo_movimiento', 'fecha_movimiento', 'observaciones'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = MovimientosInventario::find()->with([
            'equipo',
            'departamentoOrigen',
            'departamentoDestino',
            'responsable',
        ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['fecha_movimiento' => SORT_DESC, 'id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'equipos_id' => $this->equipos_id,
            'referencia_id' => $this->referencia_id,
            'departamento_origen_id' => $this->departamento_origen_id,
            'departamento_destino_id' => $this->departamento_destino_id,
            'perfil_id' => $this->perfil_id,
            'tipo_movimiento' => $this->tipo_movimiento,
        ]);

        $query->andFilterWhere(['like', 'fecha_movimiento', $this->fecha_movimiento])
            ->andFilterWhere(['like', 'observaciones', $this->observaciones]);

        return $dataProvider;
    }
}
