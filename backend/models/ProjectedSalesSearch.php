<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\ProjectedSales;

/**
 * ProjectedSalesSearch represents the model behind the search form of `backend\models\ProjectedSales`.
 */
class ProjectedSalesSearch extends ProjectedSales
{
    /**
     * {@inheritdoc}
     */
	 
	public $is_approve_text;
    public function rules()
    {
        return [
            [['id', 'year', 'quarter', 'company_fkid', 'input_by_fkid', 'is_approve'], 'integer'],
            [['proj_sales'], 'number'],
            [['submitted_date','is_approve_text', 'ref_num'], 'safe'],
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
        $query = ProjectedSales::find();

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
            'id' => $this->id,
            'year' => $this->year,
            'quarter' => $this->quarter,
            'company_fkid' => $this->company_fkid,
            'proj_sales' => $this->proj_sales,
            'input_by_fkid' => $this->input_by_fkid,
            'submitted_date' => $this->submitted_date,
            'is_approve' => $this->is_approve,
        ]);

        $query->andFilterWhere(['like', 'year', $this->year]);
		$query->andFilterWhere(['like', 'quarter', $this->quarter]);
		$query->andFilterWhere(['like', 'ref_num', $this->ref_num]);
		$query->andFilterWhere(['like', 'date_received', $this->date_received]);

        return $dataProvider;
    }
}
