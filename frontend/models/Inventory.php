<?php

namespace frontend\models;

use Yii;
use yii\web\UploadedFile;
/**
 * This is the model class for table "inventory".
 *
 * @property int $id
 * @property int $year
 * @property int $quarter
 * @property int $company_fkid
 * @property float $inventory_volume
 * @property string $upload_inventory
 * @property int $input_by_fkid
 * @property string $date_of_filing
 * @property string|null $date_edited
 * @property int $is_approve
 * @property string|null $ref_num
 * @property string|null $date_received
 * @property string|null $date_of_approval
 * @property string|null $date_of_rejection
 */
class Inventory extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'inventory';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date_edited', 'ref_num', 'date_received', 'date_of_approval', 'date_of_rejection'], 'default', 'value' => null],
            [['is_approve'], 'default', 'value' => 0],
            [['year', 'quarter', 'company_fkid', 'inventory_volume', 'input_by_fkid', 'date_of_filing'], 'required'],
            [['year', 'quarter', 'company_fkid', 'input_by_fkid', 'is_approve'], 'integer'],
            [['inventory_volume'], 'number'],
            [['date_of_filing', 'date_edited', 'date_received', 'date_of_approval', 'date_of_rejection'], 'safe'],
            [['ref_num'], 'string', 'max' => 255],
			['upload_inventory', 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf'],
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
            'inventory_volume' => 'Inventory Volume',
            'upload_inventory' => 'Upload Inventory',
            'input_by_fkid' => 'Input By',
            'date_of_filing' => 'Date Of Filing',
            'date_edited' => 'Date Edited',
            'is_approve' => 'Is Approve',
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

}
