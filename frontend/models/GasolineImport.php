<?php

namespace frontend\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "gasoline_import".
 *
 * @property int $id
 * @property int $year
 * @property int $quarter
 * @property int $company_fkid
 * @property float $gasoline_volume
 * @property string $upload_gasoline
 * @property int $input_by_fkid
 * @property string $date_of_filing
 * @property string|null $date_edited
 * @property int $is_approve
 * @property string|null $ref_num
 * @property string|null $date_received
 * @property string|null $date_of_approval
 * @property string|null $date_of_rejection
 */
class GasolineImport extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'gasoline_import';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date_edited', 'ref_num', 'date_received', 'date_of_approval', 'date_of_rejection'], 'default', 'value' => null],
            [['is_approve'], 'default', 'value' => 0],
            [['year', 'quarter', 'company_fkid', 'gasoline_volume', 'input_by_fkid', 'date_of_filing'], 'required'],
            [['year', 'quarter', 'company_fkid', 'input_by_fkid', 'is_approve'], 'integer'],
            [['gasoline_volume'], 'number'],
            [['date_of_filing', 'date_edited', 'date_received', 'date_of_approval', 'date_of_rejection'], 'safe'],
            [['ref_num'], 'string', 'max' => 255],
			
			['upload_gasoline', 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf'],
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
            'gasoline_volume' => 'Gasoline Volume',
            'upload_gasoline' => 'Upload Gasoline',
            'input_by_fkid' => 'Input By',
            'date_of_filing' => 'Date Of Filing',
            'date_edited' => 'Date Edited',
            'is_approve' => 'Approved (Y/N)',
            'ref_num' => 'Ref Num',
            'date_received' => 'Date Received',
            'date_of_approval' => 'Date Of Approval',
            'date_of_rejection' => 'Date Of Rejection',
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
