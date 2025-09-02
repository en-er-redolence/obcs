<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\jui\AutoComplete;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use backend\models\Company;

/** @var yii\web\View $this */
/** @var backend\models\Lma $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="card card-primary lma-form">
    <div class="card-header">
        <h3 class="card-title"><?= $model->isNewRecord ? 'Create' : 'Update' ?></h3>
    </div>
	<?php 
			$form = ActiveForm::begin([
				'options' => ['class' => 'form-horizontal'],
				'fieldConfig' => [
					'template' => "<div class='form-group row'>
									  <label class='col-sm-3 col-form-label'>{label}</label>
									  <div class='col-sm-9'>
										  {input}
										  <div class='invalid-feedback'>{error}</div>
									  </div>
								   </div>",
					'labelOptions' => ['class' => 'control-label'],
					'inputOptions' => ['class' => 'form-control'], // base input class
				],
			]); ?>
	
		<?= $form->errorSummary($model, ['class' => 'alert alert-danger']) ?>
   <div class="card-body">
   
		<?= $form->field($model, 'lma_ref_number')->textInput([
			'class' => 'form-control' . ($model->hasErrors('lma_ref_number') ? ' is-invalid' : ''),
		]) ?>
		<?=
		$form->field($model, 'company_fkid')->dropDownList(
				ArrayHelper::map(
					Company::find()->orderBy('company_name')->all(), // Fetch data from DB
					'id',    // Value to store in attached_agency.national_agency_id
					'company_name'   // Label to display in dropdown
				),
				['prompt' => 'Select Company'] // Optional default option
			)
		?>
	
		<?= $form->field($model, 'quarter')->dropDownList(
			[1 => 'Q1', 2 => 'Q2', 3 => 'Q3', 4 => 'Q4'],
			[
				'prompt' => 'Select Quarter',
				'class' => 'form-control' . ($model->hasErrors('quarter') ? ' is-invalid' : ''),
			]
		) ?>
		<?= $form->field($model, 'year')->textInput([
			'class' => 'form-control' . ($model->hasErrors('year') ? ' is-invalid' : ''),
		]) ?>
		<?= $form->field($model, 'lma_volume')->textInput([
			'class' => 'form-control' . ($model->hasErrors('lma_volume') ? ' is-invalid' : ''),
		]) ?>
	</div>

    <div class="card-footer" align="center">
         <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>