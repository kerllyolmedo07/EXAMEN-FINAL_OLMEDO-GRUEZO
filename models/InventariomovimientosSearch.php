<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Inventariomovimientos;

/**
 * InventariomovimientosSearch represents the model behind the search form of `app\models\Inventariomovimientos`.
 */
class InventariomovimientosSearch extends Inventariomovimientos
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_movimiento', 'id_producto', 'cantidad'], 'integer'],
            [['tipo_movimiento', 'fecha_movimiento', 'motivo'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Inventariomovimientos::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_movimiento' => $this->id_movimiento,
            'id_producto' => $this->id_producto,
            'cantidad' => $this->cantidad,
            'fecha_movimiento' => $this->fecha_movimiento,
        ]);

        $query->andFilterWhere(['like', 'tipo_movimiento', $this->tipo_movimiento])
            ->andFilterWhere(['like', 'motivo', $this->motivo]);

        return $dataProvider;
    }
}
