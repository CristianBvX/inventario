<?php

namespace backend\models\search;

use common\models\Prestamos;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class PrestamosSearch extends Prestamos
{
    public function rules()
    {
        return [
            [['id', 'equipos_id', 'perfil_id'], 'integer'],
            [['fecha_salida', 'fecha_devolucion_programada', 'fecha_devolucion', 'estado', 'observaciones'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Prestamos::find()->with(['equipo', 'responsable']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'equipos_id' => $this->equipos_id,
            'perfil_id' => $this->perfil_id,
            'estado' => $this->estado,
        ]);

        $query->andFilterWhere(['like', 'fecha_salida', $this->fecha_salida])
            ->andFilterWhere(['like', 'observaciones', $this->observaciones]);

        return $dataProvider;
    }
}
