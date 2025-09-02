<?php

namespace frontend\models;

use Yii;
use yii\web\UploadedFile;
/**
 * This is the model class for table "lma_purchase".
 *
 * @property int $id
 * @property int $year
 * @property int $quarter
 * @property int $company_fkid
 * @property float $lma_purchase_volume
 * @property string $upload_lma_purchase
 * @property int $input_by_fkid
 * @property string $date_of_filing
 * @property string|null $date_edited
 * @property int $is_approve
 * @property string|null $ref_num
 * @property string|null $date_received
 * @property string|null $date_of_approval
 * @property string|null $date_of_rejection
 */
class LmaPurchase extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lma_purchase';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date_edited', 'ref_num', 'date_received', 'date_of_approval', 'date_of_rejection'], 'default', 'value' => null],
            [['is_approve'], 'default', 'value' => 0],
            [['year', 'quarter', 'company_fkid', 'lma_purchase_volume', 'upload_lma_purchase', 'input_by_fkid', 'date_of_filing'], 'required'],
            [['year', 'quarter', 'company_fkid', 'input_by_fkid', 'is_approve'], 'integer'],
            [['lma_purchase_volume'], 'number'],
            [['date_of_filing', 'date_edited', 'date_received', 'date_of_approval', 'date_of_rejection'], 'safe'],
            //[['upload_lma_purchase', 'ref_num'], 'string', 'max' => 255],
			['upload_lma_purchase', 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf'],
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
            'lma_purchase_volume' => 'LMA Purchase Volume',
            'upload_lma_purchase' => 'Upload File',
            'input_by_fkid' => 'Input By',
            'date_of_filing' => 'Date Of Filing',
            'date_edited' => 'Date Edited',
            'is_approve' => 'Is Approve',
            'ref_num' => 'Reference Number',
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
}
