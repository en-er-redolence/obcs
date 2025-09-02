<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\LmaFm;

class LmaFmSearch extends LmaFm
{
    public $is_approve_text; // virtual attribute for filtering using words

    public function rules()
    {
        return [
            [['id', 'company_fkid', 'input_by_fkid','is_approve','year','quarter'], 'integer'],
            [['input_by_fkid',  'is_approve_text', 'ref_num','date_received'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
	{
		$query = LmaFm::find();

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);

		$this->load($params);

		if (!$this->validate()) {
			$query->where('0=1');
			return $dataProvider;
		}

		$query->andFilterWhere([
			'id' => $this->id,
			
			'is_approve' => $this->is_approve, // still integer filter
		]);
		
		$query->andFilterWhere(['like', 'year', $this->year]);
		$query->andFilterWhere(['like', 'quarter', $this->quarter]);
		$query->andFilterWhere(['like', 'ref_num', $this->ref_num]);
		$query->andFilterWhere(['like', 'date_received', $this->date_received]);
		return $dataProvider;
	}
}