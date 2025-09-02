<?php

namespace backend\controllers;

use Yii;
use backend\models\LmaFm;
use backend\models\LmaFmSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\helpers\ArrayHelper;
use backend\models\Company;
/**
 * LmaFmController implements the CRUD actions for LmaFm model.
 */
class LmaFmController extends Controller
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
     * Lists all LmaFm models.
     *
     * @return string
     */
    /* public function actionIndex()
    {
        $searchModel = new LmaFmSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
		
		$query = LmaFm::find()->with('company'); // eager load company relation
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
    } */
	public function actionIndex()
	{
		$searchModel = new LmaFmSearch();
		$dataProvider = $searchModel->search($this->request->queryParams);
		$dataProvider->pagination->pageSize = 5;  

		return $this->render('index', [
			'searchModel' => $searchModel,  
			'dataProvider' => $dataProvider,  
		]);
	}
    /**
     * Displays a single LmaFm model.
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
     * Creates a new LmaFm model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    /* public function actionCreate()
    {
        $model = new LmaFm();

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
    } */

    /**
     * Updates an existing LmaFm model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
		
        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) 
		{
			if ($model->is_approve == 1) 
			{
				$model->date_of_approval = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');
				
			} elseif ($model->is_approve == 2) 
			{
				$model->date_of_rejection = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');	
			}
			
           if ($model->save()) {
				return $this->redirect(['view', 'id' => $model->id]);
			}
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }
	public function actionReceiveApplication()
	{
		Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
		$id = Yii::$app->request->post('id');
		$model = $this->findModel($id);
		
		//$model = $this->findModel($id);
		
		$model->date_received = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');

		if ($model->save(false)) {  // Save without validation (optional)
			return [
				'status' => 'success',
				'date_received' => $model->date_received
			];
		}
		
		// Do your processing here
		// Example:
		// $model = YourModel::findOne($id);
		// $model->status = 'Processed';
		// $model->save();

		return [
			'status' => 'error',
			'message' => 'Unable to save model.'
		];
	}
    /**
     * Deletes an existing LmaFm model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    /* public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }
 */
    /**
     * Finds the LmaFm model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return LmaFm the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = LmaFm::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
	
	//download upload LMA fmod
	public function actionDownloadAuthorization($filename)
	{
		
		if (Yii::$app->user->isGuest || !Yii::$app->user->can('admin')) {
			throw new \yii\web\ForbiddenHttpException("You are not allowed to download this file.");
		}
		// check security
		if (strpos($filename, '..') !== false || basename($filename) !== $filename) {
			throw new \yii\web\BadRequestHttpException("Invalid file name.");
		}

		$filePath = Yii::getAlias('@common/uploads/lma_fm/' . $filename);

		if (!file_exists($filePath)) {
			throw new \yii\web\NotFoundHttpException("File not found.");
		}

		// Optional: Add access control here (check if user is admin or file owner)

		return Yii::$app->response->sendFile($filePath, $filename);
	}
}
