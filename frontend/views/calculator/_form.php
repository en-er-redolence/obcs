<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\LmaFm $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="lma-fm-form">
	<h3> </h3>
	<h3>  </h3>
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); 
		?>

   
	<?= $form->field($model, 'year')->textInput(['maxlength' => '4']) ?>
    <?= $form->field($model, 'quarter')->dropDownList(
			[1 => 'Q1', 2 => 'Q2', 3 => 'Q3', 4 => 'Q4'],
			[
				'prompt' => 'Select Quarter',
				'class' => 'form-control' . ($model->hasErrors('quarter') ? ' is-invalid' : ''),
			]
		) ?>

    <?= $form->field($model, 'lma_fm_volume')->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'upload_lma_fm')->fileInput() ?>
	<small>Note: Please upload only the letter of application. You are still required to submit a hard copy of the complete application, including all attachments.</small>
    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
