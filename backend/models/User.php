<?php

namespace backend\models;

use Yii;
use backend\models\Company;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $username
 * @property string $fullname
 * @property string $company
 * @property string $position
 * @property string $upload_authorization
 * @property string $auth_key
 * @property string $password_hash
 * @property string|null $password_reset_token
 * @property string $email
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @property string|null $verification_token
 * @property int|null $company_assignment assignment of company
 */
class User extends \yii\db\ActiveRecord
{
	public $password;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
			[['company_assignment_fkid'], 'integer'], 
			[['username'], 'unique'],
            [['username', 'fullname', 'company', 'position', 'email'], 'required'],
			['password', 'required', 'on' => 'create'], // only on create
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'fullname' => 'Fullname',
            //'company' => 'Company',
            'position' => 'Position',
            'upload_authorization' => 'Upload Authorization',
            'auth_key' => 'Auth Key',
            'password_hash' => 'Password Hash',
            'password_reset_token' => 'Password Reset Token',
            'email' => 'Email',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'verification_token' => 'Verification Token',
            'company_assignment_fkid' => 'Company Assignment',
        ];
    }
	public function beforeSave($insert)
	{
		if (parent::beforeSave($insert)) {
			$time = time();
			if ($this->isNewRecord) {
				$this->auth_key = Yii::$app->security->generateRandomString();
				$this->created_at = $time;
			}
			$this->updated_at = $time;

			if (!empty($this->password)) {
				$this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
			}
			return true;
		}
		return false;
	}
	public function getassignedCompany()
	{
		return $this->hasOne(Company::class, ['id' => 'company_assignment_fkid']);
	}

}
