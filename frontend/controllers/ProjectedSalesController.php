<?php

namespace frontend\controllers;

use Yii;
use frontend\models\ProjectedSales;
use frontend\models\ProjectedSalesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use backend\models\User;
use backend\models\Company;

/**
 * ProjectedSalesController implements the CRUD actions for ProjectedSales model.
 */
class ProjectedSalesController extends Controller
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
     * Lists all ProjectedSales models.
     *
     * @return string
     */
    public function actionIndex()
    {
		
		$searchModel = new ProjectedSalesSearch();
        $company_assigned = Yii::$app->user->identity->company_assignment_fkid;
		// Pass company ID into the search model
		$dataProvider = $searchModel->search(
			$this->request->queryParams,
			$company_assigned
		);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
       
    }

    /**
     * Displays a single ProjectedSales model.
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
     * Creates a new ProjectedSales model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new ProjectedSales();

        if ($this->request->isPost && $model->load($this->request->post())) {
			// Get the uploaded file from the model (NOT from $this)
			$model->upload_proj = UploadedFile::getInstance($model, 'upload_proj');
			$model->submitted_date = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');
			$model->company_fkid = Yii::$app->user->identity->company_assignment_fkid;
			$model->input_by_fkid = Yii::$app->user->id;
		
			if ($model->validate()) {
				if ($model->upload_proj) {
					// Call the controller’s upload method, pass the model
					$uploadedFileName = $this->upload_proj_sales($model->upload_proj);
					$model->upload_proj = $uploadedFileName; // store filename
				}

				if ($model->save(false)) {
					return $this->redirect(['view', 'id' => $model->id]);
				}
			}
		}

		return $this->render('create', [
			'model' => $model,
		]);
    }

    /**
     * Updates an existing ProjectedSales model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        /* $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
		 */
		 
		$model = $this->findModel($id);
		$oldFile = $model->upload_proj; // store current file name

		if ($model->load(Yii::$app->request->post())) {
			// Get uploaded file (if any)
			$file = UploadedFile::getInstance($model, 'upload_proj');

			if ($file) {
				// Create unique file name
				$fileName = 'proj_' . time() . '.' . $file->extension;
				$filePath = Yii::getAlias('@common/uploads/projected_sales/') . $fileName;

				if ($file->saveAs($filePath)) {
					$model->upload_proj = $fileName;
					// (optional) Delete old file
					if ($oldFile && file_exists(Yii::getAlias('@common/uploads/projected_sales/') . $oldFile)) {
						unlink(Yii::getAlias('@common/uploads/projected_sales/') . $oldFile);
					}
				} else {
					// If save fails, keep old file
					$model->upload_proj = $oldFile;
				}
			} else {
				// If no file uploaded, keep old file
				$model->upload_proj = $oldFile;
			}

			if ($model->save(false)) { // false = skip re-validation if already validated
				return $this->redirect(['view', 'id' => $model->id]);
			}
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}
		

    /**
     * Deletes an existing ProjectedSales model.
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
     * Finds the ProjectedSales model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return ProjectedSales the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ProjectedSales::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
	public function upload_proj_sales($uploadedFile)
	{
		$uploadPath = Yii::getAlias('@common/uploads/projected_sales');

		if (!is_dir($uploadPath)) {
			mkdir($uploadPath, 0775, true);
		}

		$uniqueName = Yii::$app->security->generateRandomString() . '.' . $uploadedFile->extension;
		$uploadedFile->saveAs($uploadPath . '/' . $uniqueName);

		return $uniqueName; // return filename to be stored in DB
	}
	
	
}
