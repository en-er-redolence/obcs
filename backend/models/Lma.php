<?php

namespace backend\models;

use Yii;
use backend\models\Company;
use common\models\User;

/**
 * This is the model class for table "lma".
 *
 * @property int $id
 * @property int $company_fkid Company ID (foreign key)
 * @property int $quarter
 * @property string $year
 * @property float $lma_volume
 * @property int $input_by_fkid admin id (user id foreign key)
 * @property string $date_of_input
 * @property string|null $last_update_date
 */
class Lma extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lma';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['last_update_date'], 'default', 'value' => null],
            [['lma_ref_number','company_fkid', 'quarter', 'year', 'lma_volume', 'input_by_fkid', 'date_of_input'], 'required'],
            [['company_fkid', 'quarter', 'input_by_fkid'], 'integer'],
            [['lma_volume'], 'number'],
            [['input_by_fkid','date_of_input', 'last_update_date'], 'safe'],
            [['year'], 'string', 'max' => 4],
			[['lma_ref_number'], 'string', 'max' => 50],
			[['lma_ref_number'], 'unique'],
			
			//['company_fkid', 'validateUniqueCompanyQuarterYear'],
			
			[['lma_ref_number'], 'required', 'skipOnEmpty' => false, 'skipOnError' => false],
			[['company_fkid'], 'required', 'skipOnEmpty' => false, 'skipOnError' => false],
			[['quarter'], 'required', 'skipOnEmpty' => false, 'skipOnError' => false],
			[['year'], 'required', 'skipOnEmpty' => false, 'skipOnError' => false],
			[['lma_volume'], 'required', 'skipOnEmpty' => false, 'skipOnError' => false],
			
        ];
    }

    /**
     * {@inheritdoc}
     */


	//add index if uniqueness is needed
	/* public function validateUniqueCompanyQuarterYear($attribute, $params)
	{
		if ($this->hasErrors()) {
			return;
		}

		$exists = static::find()
			->where([
				'company_fkid' => $this->company_fkid,
				'quarter' => $this->quarter,
				'year' => $this->year,
			])
			->andFilterWhere(['<>', 'id', $this->id]) // allow update
			->exists();

		if ($exists) {
			
			$error_message = 'A record for this company/quarter/year already exists.';
			$this->addError($attribute, $error_message );
			
			Yii::$app->session->setFlash('error', $error_message);
			
		}
	} */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
			'lma_ref_number' => 'LMA Ref. No.',
            'company_fkid' => 'Company',
            'quarter' => 'Quarter',
            'year' => 'Year',
            'lma_volume' => 'LMA (kL)',
            /* 'input_by_fkid' => 'Input By Fkid',
            'date_of_input' => 'Date Of Input',
            'last_update_date' => 'Last Update Date', */
        ];
    }
	
	public function getCompany()
	{
		return $this->hasOne(Company::class, ['id' => 'company_fkid']);
	}
	
	public function getUser()
	{
		return $this->hasOne(User::class, ['id' => 'input_by_fkid']);
	}

}
