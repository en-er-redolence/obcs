<?php

namespace frontend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use frontend\models\LmaFm;

/**
 * LmaFmSearch represents the model behind the search form of `frontend\models\LmaFm`.
 */
class LmaFmSearch extends LmaFm
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'year', 'quarter', 'company_fkid'], 'integer'],
            [['lma_fm_volume'], 'number'],
            [['date_of_filing', 'date_edited', 'date_received', 'date_of_approval', 'date_of_rejection','is_approve'], 'safe'],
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
   /*  public function search($params, $formName = null)
    {
        $query = LmaFm::find();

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
            'lma_fm_volume' => $this->lma_fm_volume,
			'input_by_fkid' => $this->input_by_fkid,
            'date_of_filing' => $this->date_of_filing,
            'date_edited' => $this->date_edited,
            'is_approve' => $this->is_approve,
            'date_received' => $this->date_received,
            'date_of_approval' => $this->date_of_approval,
            'date_of_rejection' => $this->date_of_rejection,
        ]);

        return $dataProvider;
    } */
	
	public function search($params, $companyId = null)
	{
		$query = LmaFm::find();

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
		if ($this->is_approve === 'Y') {
			$query->andWhere(['is_approve' => 1]);
		} elseif ($this->is_approve === 'N') {
			$query->andWhere(['is_approve' => 0]);
		}
		return $dataProvider;
	}
}
