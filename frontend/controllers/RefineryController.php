<?php

namespace frontend\controllers;

use Yii;
use frontend\models\Refinery;
use frontend\models\RefinerySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use backend\models\User;
use backend\models\Company;
/**
 * RefineryController implements the CRUD actions for Refinery model.
 */
class RefineryController extends Controller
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
     * Lists all Refinery models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new RefinerySearch();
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
     * Displays a single Refinery model.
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
     * Creates a new Refinery model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
	{
		$model = new Refinery();
		$inputby = new User();

		if ($this->request->isPost && $model->load($this->request->post())) {
			// Get the uploaded file from the model (NOT from $this)
			$model->upload_refinery = UploadedFile::getInstance($model, 'upload_refinery');
			$model->date_of_filing = Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d H:i:s');
			$model->company_fkid = Yii::$app->user->identity->company_assignment_fkid;
			$model->input_by_fkid = Yii::$app->user->id;
		
			if ($model->validate()) {
				if ($model->upload_refinery) {
					// Call the controller’s upload method, pass the model
					$uploadedFileName = $this->upload_refprod($model->upload_refinery);
					$model->upload_refinery = $uploadedFileName; // store filename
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
     * Updates an existing Refinery model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
	{
		$model = $this->findModel($id);
		$oldFile = $model->upload_refinery;

		if ($model->load(Yii::$app->request->post())) {
			$file = UploadedFile::getInstance($model, 'upload_refinery');

			if ($file) {
				$fileName = 'proj_' . time() . '.' . $file->extension;
				$filePath = Yii::getAlias('@common/uploads/refinery/') . $fileName;

				if ($file->saveAs($filePath)) {
					$model->upload_refinery = $fileName;
					if ($oldFile && file_exists(Yii::getAlias('@common/uploads/refinery/') . $oldFile)) {
						unlink(Yii::getAlias('@common/uploads/refinery/') . $oldFile);
					}
				} else {
					$model->upload_refinery = $oldFile;
				}
			} else {
				$model->upload_refinery = $oldFile;
			}

			if ($model->save(false)) {
				return $this->redirect(['view', 'id' => $model->id]);
			}
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

    /**
     * Deletes an existing Refinery model.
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
     * Finds the Refinery model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Refinery the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Refinery::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
	
	public function upload_refprod($uploadedFile)
	{
		$uploadPath = Yii::getAlias('@common/uploads/refinery');

		if (!is_dir($uploadPath)) {
			mkdir($uploadPath, 0775, true);
		}

		$uniqueName = Yii::$app->security->generateRandomString() . '.' . $uploadedFile->extension;
		$uploadedFile->saveAs($uploadPath . '/' . $uniqueName);

		return $uniqueName; // return filename to be stored in DB
	}
}
