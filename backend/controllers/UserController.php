<?php

namespace backend\controllers;

use Yii;
use backend\models\User;
use backend\models\UserSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\helpers\FileHelper;
use yii\helpers\ArrayHelper;
use backend\models\Company;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all User models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single User model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
	public function actionCreate()
	{
		// Ensure only username 'admin' can create new admin accounts
		if (Yii::$app->user->isGuest || Yii::$app->user->identity->username !== 'admin') {
			throw new \yii\web\ForbiddenHttpException('You are not allowed to create admin accounts.');
		}

		$model = new User();
		$model->setScenario('create');
		$model->status = 10;
		if ($model->load(Yii::$app->request->post()) && $model->save()) {
			// Assign admin role automatically
			$auth = Yii::$app->authManager;
			$adminRole = $auth->getRole('admin');
			if ($adminRole) {
				$auth->assign($adminRole, $model->id);
			}
			Yii::$app->session->setFlash('success', 'User created and assigned as admin.');
			return $this->redirect(['view', 'id' => $model->id]);
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
	public function actionUpdate($id)
	{
		$model = $this->findModel($id);

		if ($this->request->isPost && $model->load($this->request->post())) {
			if ($model->company_assignment_fkid !== null) {
				$model->status = 10;
			}

			if ($model->save()) {
				return $this->redirect(['view', 'id' => $model->id]);
			}
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
	
	public function actionDownloadAuthorization($filename)
	{
		
		if (Yii::$app->user->isGuest || !Yii::$app->user->can('admin')) {
			throw new \yii\web\ForbiddenHttpException("You are not allowed to download this file.");
		}
		// check security
		if (strpos($filename, '..') !== false || basename($filename) !== $filename) {
			throw new \yii\web\BadRequestHttpException("Invalid file name.");
		}

		$filePath = Yii::getAlias('@common/uploads/' . $filename);

		if (!file_exists($filePath)) {
			throw new \yii\web\NotFoundHttpException("File not found.");
		}

		// Optional: Add access control here (check if user is admin or file owner)

		return Yii::$app->response->sendFile($filePath, $filename);
	}
}
