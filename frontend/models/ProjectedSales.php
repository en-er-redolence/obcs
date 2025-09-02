<?php

namespace frontend\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "projected_sales".
 *
 * @property int $id
 * @property int $year
 * @property int $company_fkid
 * @property float $proj_sales
 * @property int $input_by_fkid
 * @property string $submitted_date
 */
class ProjectedSales extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'projected_sales';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['year','quarter', 'company_fkid', 'proj_sales', 'input_by_fkid', 'submitted_date'], 'required'],
            [['year', 'company_fkid', 'input_by_fkid'], 'integer'],
            [['proj_sales'], 'number'],
            [['submitted_date'], 'safe'],
			
			['upload_proj', 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf'],
			
			[['year', 'quarter'], 'validateYearQuarter'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'year' => 'Year',
			'quarter' => 'Quarter',
            'company_fkid' => 'Company',
            'proj_sales' => 'Projected E10 Sales',
            'input_by_fkid' => 'Input By',
            'submitted_date' => 'Submitted Date',
			'upload_proj' => 'Upload Notice',
        ];
    }
	public function getUser()
	{
		return $this->hasOne(User::class, ['id' => 'input_by_fkid']);
	}

	public function getCompanyAssigned()
	{
		return $this->hasOne(Company::class, ['id' => 'company_fkid']);
	}
	
	public function validateYearQuarter($attribute, $params)
	{
		if (!empty($this->year) && empty($this->quarter)) {
			$this->addError('quarter', 'Quarter must be provided if Year is set.');
		}
		if (empty($this->year) && !empty($this->quarter)) {
			$this->addError('year', 'Year must be provided if Quarter is set.');
		}
	}

}
