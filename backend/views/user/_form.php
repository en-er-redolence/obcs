<?php


use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use backend\models\Company;

/** @var yii\web\View $this */
/** @var backend\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form">
	
	<?php if ($model->isNewRecord): ?>
		<!-- This will show only when creating a new user -->
		
		
		<?php $form = ActiveForm::begin(); ?>
			<?= $form->errorSummary($model) ?>
			<?= //$form->field($model, 'username')->textInput(['maxlength' => true]) 
				 $form->field($model, 'username')->textInput() 
			?>
			<?= $form->field($model, 'password')->passwordInput() ?>
			<?= $form->field($model, 'fullname')->textInput() ?>

			<?= $form->field($model, 'company')->textInput(['maxlength' => true]) ?>

			<?= $form->field($model, 'position')->textInput(['maxlength' => true]) ?>

			
			<?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>


			<div class="form-group">
				<?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
			</div>
			 <?php ActiveForm::end(); ?>
	<?php else: ?>
		<!-- This will show only when updating an existing user -->
		
		<?php $form = ActiveForm::begin(); ?>
			<?= $form->errorSummary($model) ?>
			<?= //$form->field($model, 'username')->textInput(['maxlength' => true]) 
				 $form->field($model, 'username')->textInput([
						'disabled' => true
					]) 
			?>

			<?= $form->field($model, 'fullname')->textInput([
						'disabled' => true]) ?>

			<?= $form->field($model, 'company')->textInput(['maxlength' => true]) ?>

			<?= $form->field($model, 'position')->textInput(['maxlength' => true]) ?>

			<?php
				$filename = basename($model->upload_authorization);
				 $downloadUrl = Url::to(['user/download-authorization', 'filename' => $filename]);
				$fullFilePath = Yii::getAlias('@common/uploads/' . $filename);
				if (!empty($filename) && file_exists($fullFilePath)) {
					echo Html::a('<i class="fa fa-download"></i> Download Authorization File', $downloadUrl, [
						'class' => 'btn btn-sm btn-primary',
						'target' => '_blank',
						'data-pjax' => 0,
					]);
				} else {
					//echo "No authorization file uploaded or file missing.";
					
					echo $filename;
				}
			?>

			<?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>


			<?= //$form->field($model, 'created_at')->textInput() 
				 $form->field($model, 'created_at')->textInput([
						'value' => Yii::$app->formatter->asDatetime($model->created_at),
						'disabled' => true
					]) 
			
			?>

			<?=
				$form->field($model, 'company_assignment_fkid')->dropDownList(
						ArrayHelper::map(
							Company::find()->orderBy('company_name')->all(), // Fetch data from DB
							'id',    // Value to store in attached_agency.national_agency_id
							'company_name'   // Label to display in dropdown
						),
						['prompt' => 'Select Company'] // Optional default option
					)
				?>

			<div class="form-group">
				<?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
			</div>
			 <?php ActiveForm::end(); ?>
	<?php endif; ?>
</div>
