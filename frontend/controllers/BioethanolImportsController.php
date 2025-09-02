<?php

namespace frontend\controllers;

use Yii;
use frontend\models\BioethanolImports;
use frontend\models\BioethanolImportsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use backend\models\User;
use backend\models\Company;
/**
 * BioethanolImportsController implements the CRUD actions for BioethanolImports model.
 */
class BioethanolImportsController extends Controller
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
     * Lists all BioethanolImports models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BioethanolImportsSearch();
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
     * Displays a single BioethanolImports model.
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
     * Creates a new BioethanolImports model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($year = null, $quarter = null, $import_volume = null)
    {
        $model = new BioethanolImports();
		if ($year !== null) $model->year = $year;
		if ($quarter !== null) $model->quarter = $quarter;
		if ($import_volume !== null) $model->import_volume = $import_volume;
		
		
       if ($this->request->isPost && $model->load($this->request->post())) {
			// Get the uploaded file from the model (NOT from $this)
			$model->upload_import = UploadedFile::getInstance($model, 'upload_import');
			$model->date_of_filing = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');
			$model->company_fkid = Yii::$app->user->identity->company_assignment_fkid;
			$model->input_by_fkid = Yii::$app->user->id;
		
			if ($model->validate()) {
				if ($model->upload_import) {
					// Call the controller’s upload method, pass the model
					$uploadedFileName = $this->upload_import_pdf($model->upload_import);
					$model->upload_import = $uploadedFileName; // store filename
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
     * Updates an existing BioethanolImports model.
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
     * Deletes an existing BioethanolImports model.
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
     * Finds the BioethanolImports model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return BioethanolImports the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = BioethanolImports::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
	
	public function upload_import_pdf($uploadedFile)
	{
		$uploadPath = Yii::getAlias('@common/uploads/bioethanol_import');

		if (!is_dir($uploadPath)) {
			mkdir($uploadPath, 0775, true);
		}

		$uniqueName = Yii::$app->security->generateRandomString() . '.' . $uploadedFile->extension;
		$uploadedFile->saveAs($uploadPath . '/' . $uniqueName);

		return $uniqueName; // return filename to be stored in DB
	}
}
