<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\GasolineImport;

/**
 * GasolineImportSearch represents the model behind the search form of `backend\models\GasolineImport`.
 */
class GasolineImportSearch extends GasolineImport
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'year', 'quarter', 'company_fkid', 'input_by_fkid', 'is_approve'], 'integer'],
            [['gasoline_volume'], 'number'],
            [['upload_gasoline', 'date_of_filing', 'date_edited', 'ref_num', 'date_received', 'date_of_approval', 'date_of_rejection'], 'safe'],
			[['is_approve_text', 'ref_num'], 'safe'],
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
        $query = GasolineImport::find();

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
            'company_fkid' => $this->company_fkid,
            'gasoline_volume' => $this->gasoline_volume,
            'input_by_fkid' => $this->input_by_fkid,
            'date_of_filing' => $this->date_of_filing,
            'date_edited' => $this->date_edited,
            'is_approve' => $this->is_approve,
            'date_received' => $this->date_received,
            'date_of_approval' => $this->date_of_approval,
            'date_of_rejection' => $this->date_of_rejection,
        ]);

        $query->andFilterWhere(['like', 'year', $this->year]);
		$query->andFilterWhere(['like', 'quarter', $this->quarter]);
		$query->andFilterWhere(['like', 'ref_num', $this->ref_num]);
		$query->andFilterWhere(['like', 'date_received', $this->date_received]);

        return $dataProvider;
    }
}
