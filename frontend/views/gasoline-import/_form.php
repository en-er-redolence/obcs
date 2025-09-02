<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\ProjectedSales $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="gasoline-import-form card shadow-sm rounded border-0">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Gasoline Import Entry</h5>
    </div>
    <div class="card-body">

        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>
        <div class="row g-3 align-items-end">
            <div class="col-auto">
                <?= $form->field($model, 'year', [
                    'options' => ['class' => 'mb-0'],
                    'labelOptions' => ['class' => 'form-label fw-semibold mb-1']
                ])->textInput([
                    'maxlength' => 4,
                    'class' => 'form-control text-center',
                    'style' => 'width:100px;',
                    'placeholder' => 'YYYY'
                ])->label('Year') ?>
            </div>
			
            <div class="col-auto">
                <?= $form->field($model, 'quarter', [
                    'options' => ['class' => 'mb-0'],
                    'labelOptions' => ['class' => 'form-label fw-semibold mb-1']
                ])->dropDownList(
					[1 => 'Q1', 2 => 'Q2', 3 => 'Q3', 4 => 'Q4'],
					[
						'prompt' => 'Select Quarter',
						'class' => 'form-control' . ($model->hasErrors('quarter') ? ' is-invalid' : ''),
					]
				) 
			?>
            </div>
            <div class="col-auto">
                <?= $form->field($model, 'gasoline_volume', [
                    'options' => ['class' => 'mb-0'],
                    'labelOptions' => ['class' => 'form-label fw-semibold mb-1']
                ])->textInput([
                    'data-type' => 'number',
                    'maxlength' => 10,
                    'class' => 'form-control text-end',
                    'style' => 'width:160px;',
                    'placeholder' => '0.00'
                ])->label('Gasoline Import') ?>
            </div>
        </div>

        <div class="mt-4">
            <?= $form->field($model, 'upload_gasoline', [
                'labelOptions' => ['class' => 'form-label fw-semibold']
            ])->fileInput() ?>
            <small class="text-muted">
                Please upload only the letter of application. You must still submit a hard copy 
                of the complete application with all attachments.
            </small>
        </div>

        <div class="mt-4">
            <?= Html::submitButton('<i class="bi bi-save"></i> Save', [
                'class' => 'btn btn-success px-4'
            ]) ?>
            <?= Html::resetButton('<i class="bi bi-arrow-counterclockwise"></i> Reset', [
                'class' => 'btn btn-outline-secondary px-4 ms-2',
				'id' => 'btnReset'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
<?php
