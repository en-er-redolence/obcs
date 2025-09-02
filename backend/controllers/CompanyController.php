<?php

namespace backend\controllers;

use Yii;
use backend\models\Company;
use backend\models\CompanySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * CompanyController implements the CRUD actions for Company model.
 */
class CompanyController extends Controller
{
	
    /**
     * @inheritDoc
     */
    /* public function behaviors()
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
    } */
	
	
	
	public function behaviors()
	{
		return [
			'access' => [
				'class' => \yii\filters\AccessControl::class,
				'only' => ['index', 'view', 'create', 'update', 'delete'], // restrict these actions
				'rules' => [
					[
						'allow' => true,
						'roles' => ['@'], // only authenticated users
						'matchCallback' => function ($rule, $action) {
							$role = Yii::$app->user->identity->getRole();
							return in_array($role, ['admin', 'superadmin']);
						},
					],
				],
				'denyCallback' => function ($rule, $action) {
					if (Yii::$app->user->isGuest) {
						// Guest user trying to access admin page: redirect to login page
						//return Yii::$app->response->redirect(['/../../obcs']);
						return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/login']));
					} else {
						// Logged-in non-admin user: redirect to main/index or any safe page
						//return Yii::$app->response->redirect(['/../../obcs']);
						
						return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/login']));
					}
				},
			],
		];
	}

    /**
     * Lists all Company models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new CompanySearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
		$role = Yii::$app->user->identity->getRole();
		
		
		$query = Company::find(); // eager load company relation
		$pagination = new \yii\data\Pagination([
			'totalCount' => $query->count(),
			'pageSize' => 10,
		]);

		$models = $query
			->offset($pagination->offset)
			->limit($pagination->limit)
			->all();
		
		
		
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Company model.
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
     * Creates a new Company model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Company();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Company model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Company model.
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
     * Finds the Company model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Company the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Company::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
	
	public function actionToggleStatus($id)
	{
		$model = $this->findModel($id);
		$model->is_active = $model->is_active ? 0 : 1; // flip status
		$model->save(false); // skip validation if you just want to update the status

		return $this->redirect(['index']);
	}
}
