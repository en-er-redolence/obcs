<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;
use yii\web\UploadedFile;

/**
 * Signup form
 */
class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;
	public $fullname;
	public $company;
	public $position;
	public $upload_authorization;
	


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
         return [
            ['username', 'trim'],
            ['username', 'required'],
            ['username', 'unique', 'targetClass' => '\common\models\User', 'message' => 'This username has already been taken.'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'This email address has already been taken.'],

            ['password', 'required'],
            ['password', 'string', 'min' => Yii::$app->params['user.passwordMinLength']],
			
			[['fullname','company','position','upload_authorization'],'required'],
			[['fullname','company', 'position'], 'string', 'max' => 255],
			
			['upload_authorization', 'file', 'skipOnEmpty' => false, 'extensions' => 'pdf'],
        ];
    }

    /**
     * Signs user up.
     *
     * @return bool whether the creating new account was successful and email was sent
     */
    public function signup()
	{
		if (!$this->validate()) {
			return null;
		}

		// Assign the uploaded file object
		$this->upload_authorization = UploadedFile::getInstance($this, 'upload_authorization');

		$user = new User(['scenario' => 'signup']);
		$user->username = $this->username;
		$user->email = $this->email;
		$user->fullname = $this->fullname;
		$user->position = $this->position;
		$user->company = $this->company;
		$user->setPassword($this->password);
		$user->generateAuthKey();

		if ($this->upload_authorization) {
			$uploadedFile = $this->upload();
			if ($uploadedFile) {
				$user->upload_authorization = $uploadedFile;  // save filename in DB
			}
		}

		if ($user->save()) {
			$auth = Yii::$app->authManager;
			$role = $auth->getRole('client');
			$auth->assign($role, $user->id);
			return $user;
		} else {
			Yii::error($user->getErrors(), 'UserSaveError');
			return null;
		}
	}

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    protected function sendEmail($user)
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }
	
	public function upload()
	{
		$uploadPath = Yii::getAlias('@common/uploads/');
		if (!is_dir($uploadPath)) {
			mkdir($uploadPath, 0775, true);
		}

		$uniqueName = Yii::$app->security->generateRandomString() . '.' . $this->upload_authorization->extension;
		$this->upload_authorization->saveAs($uploadPath . $uniqueName);

		return $uniqueName; // return filename to be stored in DB
	}
}
