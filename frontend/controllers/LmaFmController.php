<?php

namespace frontend\controllers;

use Yii;
use frontend\models\LmaFm;
use frontend\models\LmaFmSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use backend\models\User;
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
    public function actionIndex()
	{
		$searchModel = new LmaFmSearch();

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
    public function actionCreate()
	{
		$model = new LmaFm();
		$inputby = new User();

		if ($this->request->isPost && $model->load($this->request->post())) {
			// Get the uploaded file from the model (NOT from $this)
			$model->upload_lma_fm = UploadedFile::getInstance($model, 'upload_lma_fm');
			$model->date_of_filing = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');
			$model->company_fkid = Yii::$app->user->identity->company_assignment_fkid;
			$model->input_by_fkid = Yii::$app->user->id;
		
			if ($model->validate()) {
				if ($model->upload_lma_fm) {
					// Call the controller’s upload method, pass the model
					$uploadedFileName = $this->upload_fm($model->upload_lma_fm);
					$model->upload_lma_fm = $uploadedFileName; // store filename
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
     * Updates an existing LmaFm model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
		$oldFile = $model->upload_lma_fm; // store current file name

		if ($model->load(Yii::$app->request->post())) {
			// Get uploaded file (if any)
			$file = UploadedFile::getInstance($model, 'upload_lma_fm');

			if ($file) {
				// Create unique file name
				$fileName = 'proj_' . time() . '.' . $file->extension;
				$filePath = Yii::getAlias('@common/uploads/lma_fm/') . $fileName;

				if ($file->saveAs($filePath)) {
					$model->upload_lma_fm = $fileName;
					// (optional) Delete old file
					if ($oldFile && file_exists(Yii::getAlias('@common/uploads/lma_fm/') . $oldFile)) {
						unlink(Yii::getAlias('@common/uploads/lma_fm/') . $oldFile);
					}
				} else {
					// If save fails, keep old file
					$model->upload_lma_fm = $oldFile;
				}
			} else {
				// If no file uploaded, keep old file
				$model->upload_lma_fm = $oldFile;
			}

			if ($model->save(false)) { // false = skip re-validation if already validated
				return $this->redirect(['view', 'id' => $model->id]);
			}
		}
    }

    /**
     * Deletes an existing LmaFm model.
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
	
	public function upload_fm($uploadedFile)
	{
		$uploadPath = Yii::getAlias('@common/uploads/lma_fm');

		if (!is_dir($uploadPath)) {
			mkdir($uploadPath, 0775, true);
		}

		$uniqueName = Yii::$app->security->generateRandomString() . '.' . $uploadedFile->extension;
		$uploadedFile->saveAs($uploadPath . '/' . $uniqueName);

		return $uniqueName; // return filename to be stored in DB
	}
	/* public function actionDownloadFm($filename)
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
	} */
	
}
