<?php

namespace frontend\models;

use Yii;

/**
 * This is the model class for table "lma".
 *
 * @property int $id
 * @property string $lma_ref_number LMA Reference Number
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
            [['lma_ref_number', 'company_fkid', 'quarter', 'year', 'lma_volume', 'input_by_fkid', 'date_of_input'], 'required'],
            [['company_fkid', 'quarter', 'input_by_fkid'], 'integer'],
            [['lma_volume'], 'number'],
            [['date_of_input', 'last_update_date'], 'safe'],
            [['lma_ref_number'], 'string', 'max' => 50],
            [['year'], 'string', 'max' => 4],
            [['lma_ref_number'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'lma_ref_number' => 'Reference Number',
            'company_fkid' => 'Company',
            'quarter' => 'Quarter',
            'year' => 'Year',
            'lma_volume' => 'LMA Volume',
            'input_by_fkid' => 'Input By Fkid',
            'date_of_input' => 'Date Of Input',
			
            'last_update_date' => 'Last Update Date',
        ];
    }
	public function getUser()
	{
		return $this->hasOne(User::class, ['id' => 'input_by_fkid']);
	}

	public function getCompanyAssigned()
	{
		return $this->hasOne(Company::class, ['id' => 'company_assignment_fkid']);
	}
}
