<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "company".
 *
 * @property int $id
 * @property string $company_code
 * @property string $company_name
 * @property string $company_address
 */
class Company extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'company';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
	{
		return [
			[['company_code', 'company_name', 'company_address','client_type_fkid'], 'required'],
			[['company_code', 'company_name', 'company_address'], 'string', 'max' => 255],
			[['id'], 'integer'],
			[['id'], 'unique'],
			[['company_code'],'unique'],
			[['is_active'], 'boolean'],         // 0 or 1 value 
			[['is_active'], 'default', 'value' => 1], // default value every addition of company
		];
	}

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
			'id'		=> 'ID',
            'company_code' => 'Company Code',
            'company_name' => 'Company Name',
            'company_address' => 'Company Address',
			'is_active'		=> 'Status',
			'client_type_fkid' => 'Client Type',
        ];
    }
	
	protected function findModel($id)
	{
		if (($model = Company::findOne($id)) !== null) {
			return $model;
		}
		throw new NotFoundHttpException('The requested company does not exist.');
	}
	
}
