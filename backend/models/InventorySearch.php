<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Inventory;

/**
 * InventorySearch represents the model behind the search form of `backend\models\Inventory`.
 */
class InventorySearch extends Inventory
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'year', 'quarter', 'company_fkid', 'input_by_fkid', 'is_approve'], 'integer'],
            [['inventory_volume'], 'number'],
            [['upload_inventory', 'date_of_filing', 'date_edited', 'ref_num', 'date_received', 'date_of_approval', 'is_approve_text','date_of_rejection'], 'safe'],
			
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
        $query = Inventory::find();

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
            'inventory_volume' => $this->inventory_volume,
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
	
/* 	public function search($params, $formName = null)
    {
        
		$query = Inventory::find()->joinWith('company')->andWhere(['company.is_active' => '1']);;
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
            'inventory_volume' => $this->inventory_volume,
            'input_by_fkid' => $this->input_by_fkid,
            'date_of_filing' => $this->date_of_filing,
            //'last_update_date' => $this->last_update_date,
        ]);

        $query->andFilterWhere(['like', 'year', $this->year]);

        return $dataProvider;
    } */
}
