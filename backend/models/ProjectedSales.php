<?php

namespace backend\models;

use Yii;
use backend\models\Company;
use common\models\User;
/**
 * This is the model class for table "projected_sales".
 *
 * @property int $id
 * @property int $year
 * @property int $quarter
 * @property int $company_fkid
 * @property float $proj_sales
 * @property int $input_by_fkid
 * @property string $submitted_date
 * @property string $upload_proj
 * @property string|null $ref_num
 * @property int $is_approve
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
            [['ref_num'], 'default', 'value' => null],
            [['is_approve'], 'default', 'value' => 0],
            [['year', 'quarter', 'company_fkid', 'proj_sales', 'input_by_fkid', 'submitted_date', 'upload_proj'], 'required'],
            [['year', 'quarter', 'company_fkid', 'input_by_fkid', 'is_approve'], 'integer'],
            [['proj_sales'], 'number'],
            [['submitted_date'], 'safe'],
            [['upload_proj'], 'string', 'max' => 255],
            [['ref_num'], 'string', 'max' => 50],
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
            'proj_sales' => 'Projected Sales',
            'input_by_fkid' => 'Input By',
            'submitted_date' => 'Submitted Date',
            'upload_proj' => 'Uploaded Notice',
            'ref_num' => 'Reference Number',
            'is_approve' => 'Approval Status',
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
