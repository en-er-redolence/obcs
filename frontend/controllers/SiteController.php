<?php

namespace frontend\controllers;

use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\helpers\Url;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ContactForm;
use frontend\models\LMA;
use frontend\models\LmaFm;
use yii\web\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
	
	public $layout = 'main'; 
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
   public function actionIndex()
    {
		//echo Yii::$app->user->identity->getRole();
        if (Yii::$app->user->isGuest) {
            // If not logged in, redirect to login page
            return $this->redirect(['/site/login']);
			
			
        }

        //$roles = Yii::$app->authManager->getRolesByUser(Yii::$app->user->id);
		
		$user_role = Yii::$app->user->identity->getRole();

       if ($user_role === 'admin' || $user_role === 'superadmin') {
			
            return $this->redirect('/obcs/oimb-admin/index.php');
			//return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/login']));
			//return $this->redirect(['login']);
			
        } elseif (isset($roles['client'])) {
            
			return $this->redirect(Url::to(['/client/dashboard']));
        }

        // fallback to rendering index view if no matching role
        return $this->render('index');
    }

    /**
     * Logs in a user.
     *
     * @return mixed
     */
/*     public function actionLogin()
	{
		if (!Yii::$app->user->isGuest) {
			return $this->goHome();
		}

		$model = new LoginForm();

		if ($model->load(Yii::$app->request->post()) && $model->login()) {
			$user = Yii::$app->user->identity;

			// Log user role for debugging
			Yii::info("User logged in with role: " . $user->getRole());
			
			if ($user->getRole() === 'admin' || $user->getRole() === 'superadmin') {
				return $this->redirect(Yii::$app->urlManagerBackend->createAbsoluteUrl(['/index']));
			}

			return $this->goBack();
		}

		$model->password = '';
		return $this->render('login', [
			'model' => $model,
		]);
	} */
	public function actionLogin()
	{
		$this->layout = 'blank';
		
		if (!Yii::$app->user->isGuest) {
			return $this->goHome();
		}

		$model = new LoginForm();

		if ($model->load(Yii::$app->request->post()) && $model->login()) {
			$user = Yii::$app->user->identity;

			if ($user === null) {
				Yii::error("User identity is null after login", 'app');
				Yii::$app->user->logout(); // Just in case
				Yii::$app->session->setFlash('error', 'Login failed. Please try again.');
				return $this->redirect(['login']);
			}

			$role = $user->getRole();

			if ($role === 'admin' || $role === 'superadmin') {
				return $this->redirect('/obcs/oimb-admin/site/index');
			}

			return $this->goBack();
		}

		$model->password = '';
		return $this->render('login', [
			'model' => $model,
		]);
	}
    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return mixed
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
                Yii::$app->session->setFlash('success', 'Thank you for contacting us. We will respond to you as soon as possible.');
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending your message.');
            }

            return $this->refresh();
        }

        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return mixed
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Signs user up.
     *
     * @return mixed
     */
    public function actionSignup()
    {
        $model = new SignupForm();
		
		$model->created_at = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');
		if ($model->load(Yii::$app->request->post())) {
			//$model->upload_authorization = UploadedFile::getInstance($model, 'upload_authorization');
			$model->upload_authorization = \yii\web\UploadedFile::getInstance($model, 'upload_authorization');
			
			//return $model->upload_authorization;
			if ($user = $model->signup()) {
				Yii::$app->session->setFlash('success', 'Registration successful.');
				//Yii::$app->session->setFlash($model->upload_authorization);
				return $this->redirect(['login']);
			} else {
				Yii::error($model->getErrors(), 'signup');
			}
		}

		return $this->render('signup', ['model' => $model]);
		
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');

                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /**
     * Verify email address
     *
     * @param string $token
     * @throws BadRequestHttpException
     * @return yii\web\Response
     */
    public function actionVerifyEmail($token)
    {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }
        if ($model->verifyEmail()) {
            Yii::$app->session->setFlash('success', 'Your email has been confirmed!');
            return $this->goHome();
        }

        Yii::$app->session->setFlash('error', 'Sorry, we are unable to verify your account with provided token.');
        return $this->goHome();
    }

    /**
     * Resend verification email
     *
     * @return mixed
     */
    public function actionResendVerificationEmail()
    {
        $model = new ResendVerificationEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();
            }
            Yii::$app->session->setFlash('error', 'Sorry, we are unable to resend verification email for the provided email address.');
        }

        return $this->render('resendVerificationEmail', [
            'model' => $model
        ]);
    }
	
	//charts
	
	public function actionChartData()
	{
		\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

		// Example dynamic data — replace with DB query logic
		$labels = ['January', 'February', 'March', 'April', 'May', 'June'];
		$data = [12, 19, 3, 5, 2, 3];

		return [
			'labels' => $labels,
			'datasets' => [
				[
					'label' => 'Sample Dataset',
					'backgroundColor' => 'rgba(54, 162, 235, 0.5)',
					'borderColor' => 'rgba(54, 162, 235, 1)',
					'borderWidth' => 1,
					'data' => $data,
				]
			]
		];
	}
	
	public function actionExportExcel()
	{
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		// Example — replace with dynamic query
		$labels = ['January', 'February', 'March', 'April', 'May', 'June'];
		$data = [12, 19, 3, 5, 2, 3];

		// Write header
		$sheet->setCellValue('A1', 'Month');
		$sheet->setCellValue('B1', 'Value');

		// Write rows
		foreach ($labels as $index => $label) {
			$row = $index + 2;
			$sheet->setCellValue('A'.$row, $label);
			$sheet->setCellValue('B'.$row, $data[$index]);
		}

		// Output as download
		$filename = 'chart_data_'.date('Y-m-d_H-i-s').'.xlsx';
		\Yii::$app->response->headers->set('Content-Type', 
			'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		\Yii::$app->response->headers->set('Content-Disposition', 
			"attachment; filename=\"$filename\"");
		\Yii::$app->response->format = Response::FORMAT_RAW;

		$writer = new Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}
	
	//calculator
	
	public function actionCalculate()
	{
		$request = Yii::$app->request;
		$quarter = $request->get('quarter');
		
	}
	
}
