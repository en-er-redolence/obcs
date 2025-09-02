<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Company */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title"><?= $model->isNewRecord ? 'Create' : 'Update' ?></h3>
    </div>

    <?php $form = ActiveForm::begin([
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
        ],
    ]); ?>

    <div class="card-body">
        <?= $form->field($model, 'company_code')->textInput(['class' => 'form-control', 'length' => '100']) ?>
        <?= $form->field($model, 'company_name')->textInput(['class' => 'form-control']) ?>
        <?= $form->field($model, 'company_address')->textInput(['class' => 'form-control']) ?>
		<?= $form->field($model, 'client_type_fkid')->dropDownList(
			[1 => 'Importer', 2 => 'Refiner'],
			[
				'prompt' => 'Client Type',
				'class' => 'form-control' . ($model->hasErrors('client_type_fkid') ? ' is-invalid' : ''),
				'style' => 'width: 150px;',
			]
		) ?>
					
    </div>

    <div class="card-footer" align="center">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>