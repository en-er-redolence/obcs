<?php

namespace backend\controllers;

use common\models\LoginForm;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\helpers\Url;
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
				'class' => \yii\filters\AccessControl::class,
				'rules' => [
					[
						'allow' => true,
						'roles' => ['@'], // Logged-in users
						'actions' => ['index', 'dashboard', 'settings', 'logout'], // Allow logged-in users to access these actions
					],
					[
						'allow' => false,
						'roles' => ['?'], // Guests (non-logged-in users)
						'actions' => ['index', 'dashboard', 'settings'], // Restrict guests from accessing these actions
					],
				],
			],
		];
	}
	public function beforeAction($action)
    {
        // Check if the user is logged in and is an admin
        if (Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'admin') {
            // Redirect non-admin users to the login page
           return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/index']));
        }

        return parent::beforeAction($action);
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
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
	 public function actionDebugSession()
	{
		\Yii::info('SESSION: ' . print_r($_SESSION, true), 'debug');

		if (Yii::$app->user->isGuest) {
			return 'User is GUEST';
		} else {
			return 'User is LOGGED IN: ' . Yii::$app->user->id;
		}
	}
    public function actionIndex()
	{
		if (Yii::$app->user->isGuest) {
			//return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/login']));
			
			return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/index']));
		}

		$user_role = Yii::$app->user->identity->getRole();

		if ($user_role === 'admin' || $user_role === 'superadmin') {
			return $this->render('/site/index'); // Render the view file
		}

		// Fallback for other roles
		//return $this->redirect(['/client/dashboard']);
	}

	/* public function actionLogin()
	{
		if (!Yii::$app->user->isGuest) {
			return $this->redirect(['index']);
		}

		$this->layout = 'blank';

		$model = new LoginForm();
		if ($model->load(Yii::$app->request->post()) && $model->login()) {
			return $this->redirect(['index']); // or 'dashboard' if you have it
		}
		$model->password = '';

		return $this->render('login', [ // ✅ use render, not redirect
			'model' => $model,
		]);
	} */


    /**
     * Login action.
     *
     * @return string|Response
     */
    /* public function actionLogin()
	{
		if (!Yii::$app->user->isGuest) {
			return $this->goHome();
		}

		$this->layout = 'blank';

		$model = new LoginForm();

		if ($model->load(Yii::$app->request->post()) && $model->login()) {
			$user = Yii::$app->user->identity;

			if ($user === null) {
				Yii::error("Login succeeded but identity is null", 'app');
				Yii::$app->session->setFlash('error', 'Login error. Please try again.');
				return $this->redirect(['login']);
			}

			$user_role = $user->getRole();
			Yii::info("User logged in with role: $user_role", 'app');

			// Redirect based on role (optional)
			if ($user_role === 'admin' || $user_role === 'superadmin') {
				return $this->redirect(['/site/index']);
			} else {
				return $this->redirect(['/client/dashboard']);
			}
		}

		$model->password = '';

		return $this->render('login', [
			'model' => $model,
		]);
	} */

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

		return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/index']));
		
		
    }
}
