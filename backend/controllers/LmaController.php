<?php

namespace backend\controllers;

use Yii;
use backend\models\Lma;
use backend\models\LmaSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\helpers\ArrayHelper;
use backend\models\Company;

/**
 * LmaController implements the CRUD actions for Lma model.
 */
class LmaController extends Controller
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
     * Lists all Lma models.
     *
     * @return string
     */
    public function actionIndex()
    {
		$searchModel = new LmaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
		
		$query = Lma::find()->with('company'); // eager load company relation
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
     * Displays a single Lma model.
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
     * Creates a new Lma model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
	{
		$model = new Lma();

		if ($this->request->isPost) {
			if ($model->load($this->request->post())) {

				// ✅ Set the extra fields BEFORE save
				$model->input_by_fkid = Yii::$app->user->id;
				$model->date_of_input = Yii::$app->formatter->asDatetime('now', 'php:Y-m-d H:i:s');

				if ($model->save()) {
					return $this->redirect(['view', 'id' => $model->id]);
				} else {
					Yii::$app->session->setFlash('error', 'Failed to save. Please check for errors.');
				}
			}
		} else {
			$model->loadDefaultValues();
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}
    /**
     * Updates an existing Lma model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost)
		{
			if($model->load($this->request->post()))
			{
				$model->last_update_date = Yii::$app->formatter->asDatetime('now', 'php:Y-m-d H:i:s');
				
				if($model->save())
				{
					return $this->redirect(['view', 'id' => $model->id]);
				}
				else
				{
					Yii::$app->session->setFlash('error', 'Failed to save. Please check for errors.');
				}
			}
		}
		else
		{
			$model->loadDefaultValues();
		}
		

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Lma model.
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
     * Finds the Lma model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Lma the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Lma::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
	
	//autocomplete function for company search
	
/* 	public function actionCompanyList($term = null)
	{
		\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

		$companies = Company::find()
			->select(['id', 'company_name'])
			->where(['like', 'company_name', $term])
			->limit(10)
			->asArray()
			->all();

		$result = [];
		foreach ($companies as $company) {
			$result[] = [
				'label' => $company['company_name'], // what shows in dropdown
				'value' => $company['id'], // what goes into the input box
				'id'    => $company['id'],           // integer ID for hidden field
			];
		}
		return $result;
	} */
	
	
}
