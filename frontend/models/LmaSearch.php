<?php

namespace frontend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use frontend\models\Lma;

/**
 * LmaSearch represents the model behind the search form of `frontend\models\Lma`.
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
            [['lma_ref_number', 'year', 'date_of_input', 'last_update_date'], 'safe'],
            [['lma_volume'], 'number'],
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
    public function search($params, $companyId = null)
	{
		$query = Lma::find();

		// 👇 Filter by company ID if provided
		if ($companyId !== null) {
			$query->andWhere(['company_fkid' => $companyId]);
		}

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);

		$this->load($params);

		if (!$this->validate()) {
			return $dataProvider;
		}

		// ... other filters here if needed
		$query->andFilterWhere([
			'id' => $this->id,
			// Add other fields here
		]);

		return $dataProvider;
	}
}
