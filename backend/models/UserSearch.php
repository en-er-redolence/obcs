<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\User;

/**
 * UserSearch represents the model behind the search form of `backend\models\User`.
 */
class UserSearch extends User
{
	
	public $company_name; //for company foreign key
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status', 'created_at', 'updated_at', 'company_assignment_fkid'], 'integer'],
            [['username', 'fullname', 'company', 'position', 'upload_authorization', 'auth_key', 'password_hash', 'password_reset_token', 'email', 'verification_token','company_assignment'], 'safe'],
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
		$query = User::find()->joinWith('assignedCompany');  // joinWith to allow filtering

		$dataProvider = new ActiveDataProvider([
            'query' => $query,
			'pagination' => [  //PAGINATION
				'pageSize' => 5, // ✅ Only 6 rows per page
			],
			'sort' => [
				'defaultOrder' => ['company_assignment_fkid' => SORT_ASC], // optional
			],
        ]);

		$this->load($params, $formName);

		if (!$this->validate()) {
			return $dataProvider;
		}

		// Filtering conditions
		$query->andFilterWhere([
			'id' => $this->id,
			'status' => $this->status,
			'created_at' => $this->created_at,
			'updated_at' => $this->updated_at,
			'company_assignment_fkid' => $this->company_assignment_fkid,  // fixed column name
		]);

		$query->andFilterWhere(['like', 'username', $this->username])
			->andFilterWhere(['like', 'fullname', $this->fullname])
			->andFilterWhere(['like', 'company', $this->company])
			->andFilterWhere(['like', 'position', $this->position])
			->andFilterWhere(['like', 'upload_authorization', $this->upload_authorization])
			->andFilterWhere(['like', 'auth_key', $this->auth_key])
			->andFilterWhere(['like', 'password_hash', $this->password_hash])
			->andFilterWhere(['like', 'password_reset_token', $this->password_reset_token])
			->andFilterWhere(['like', 'email', $this->email])
			->andFilterWhere(['like', 'verification_token', $this->verification_token]);
			

		return $dataProvider;
	}
}
