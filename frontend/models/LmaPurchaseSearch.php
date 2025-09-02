<?php

namespace frontend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use frontend\models\LmaPurchase;

/**
 * LmaPurchaseSearch represents the model behind the search form of `frontend\models\LmaPurchase`.
 */
class LmaPurchaseSearch extends LmaPurchase
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'year', 'quarter', 'company_fkid', 'input_by_fkid'], 'integer'],
            [['lma_purchase_volume'], 'number'],
            [['upload_lma_purchase', 'date_of_filing', 'date_edited', 'ref_num', 'date_received', 'date_of_approval', 'date_of_rejection','is_approve'], 'safe'],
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
        $query = LmaPurchase::find();

        // add conditions that should always apply here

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
