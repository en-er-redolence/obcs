<?php

namespace frontend\controllers;

use Yii;
use frontend\models\LmaPurchase;
use frontend\models\LmaPurchaseSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use backend\models\User;
use backend\models\Company;
/**
 * LmaPurchaseController implements the CRUD actions for LmaPurchase model.
 */
class LmaPurchaseController extends Controller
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
     * Lists all LmaPurchase models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new LmaPurchaseSearch();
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
     * Displays a single LmaPurchase model.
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
     * Creates a new LmaPurchase model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
     public function actionCreate($year = null, $quarter = null, $lma_purchase_volume = null)
    {
        $model = new LmaPurchase();
		
		if ($year !== null) $model->year = $year;
		if ($quarter !== null) $model->quarter = $quarter;
		if ($lma_purchase_volume !== null) $model->lma_purchase_volume = $lma_purchase_volume;
		
        if ($this->request->isPost && $model->load($this->request->post())) {
			// Get the uploaded file from the model (NOT from $this)
			$model->upload_lma_purchase = UploadedFile::getInstance($model, 'upload_lma_purchase');
			$model->date_of_filing = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');
			$model->company_fkid = Yii::$app->user->identity->company_assignment_fkid;
			$model->input_by_fkid = Yii::$app->user->id;
		
			if ($model->validate()) {
				if ($model->upload_lma_purchase) {
					// Call the controller’s upload method, pass the model
					$uploadedFileName = $this->upload_lmapurchase_pdf($model->upload_lma_purchase);
					$model->upload_lma_purchase = $uploadedFileName; // store filename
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
     * Updates an existing LmaPurchase model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
		$oldFile = $model->upload_lma_purchase; // store current file name

		if ($model->load(Yii::$app->request->post())) {
			// Get uploaded file (if any)
			$file = UploadedFile::getInstance($model, 'upload_lma_purchase');

			if ($file) {
				// Create unique file name
				$fileName = 'proj_' . time() . '.' . $file->extension;
				$filePath = Yii::getAlias('@common/uploads/lma/') . $fileName;

				if ($file->saveAs($filePath)) {
					$model->upload_lma_purchase = $fileName;
					// (optional) Delete old file
					if ($oldFile && file_exists(Yii::getAlias('@common/uploads/lma/') . $oldFile)) {
						unlink(Yii::getAlias('@common/uploads/lma/') . $oldFile);
					}
				} else {
					// If save fails, keep old file
					$model->upload_lma_purchase = $oldFile;
				}
			} else {
				// If no file uploaded, keep old file
				$model->upload_lma_purchase = $oldFile;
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
     * Deletes an existing LmaPurchase model.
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
     * Finds the LmaPurchase model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return LmaPurchase the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = LmaPurchase::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
	
	public function upload_lmapurchase_pdf($uploadedFile)
	{
		$uploadPath = Yii::getAlias('@common/uploads/lma');

		if (!is_dir($uploadPath)) {
			mkdir($uploadPath, 0775, true);
		}

		$uniqueName = Yii::$app->security->generateRandomString() . '.' . $uploadedFile->extension;
		$uploadedFile->saveAs($uploadPath . '/' . $uniqueName);

		return $uniqueName; // return filename to be stored in DB
	}
}
