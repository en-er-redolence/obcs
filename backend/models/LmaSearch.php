<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Lma;

/**
 * LmaSearch represents the model behind the search form of `backend\models\Lma`.
 */
class LmaSearch extends Lma
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'company_fkid', 'quarter', 'input_by_fkid'], 'integer'],
            [['year', 'date_of_input', 'last_update_date'], 'safe'],
            [['lma_volume'], 'number'],
			[['lma_ref_number'], 'string', 'max' => 50],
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
        //$query = Lma::find();
		$query = Lma::find()->joinWith('company')->andWhere(['company.is_active' => '1']);;
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
			'pagination' => [  //PAGINATION
				'pageSize' => 5, // ✅ Only 6 rows per page
			],
			'sort' => [
				'defaultOrder' => ['year' => SORT_DESC], // optional
			],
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
            'company_fkid' => $this->company_fkid,
            'quarter' => $this->quarter,
            'lma_volume' => $this->lma_volume,
            'input_by_fkid' => $this->input_by_fkid,
            'date_of_input' => $this->date_of_input,
            'last_update_date' => $this->last_update_date,
        ]);

        $query->andFilterWhere(['like', 'year', $this->year]);

        return $dataProvider;
    }
}
