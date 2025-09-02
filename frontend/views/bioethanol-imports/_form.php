<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\BioethanolImports $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="bioethanol-imports-form card shadow-sm rounded border-0">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Bioethanol Imports Entry</h5>
    </div>
    <div class="card-body">

        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>

        <!-- First row: Year, Quarter, Import Volume -->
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
                        'class' => 'form-select',
                        'style' => 'width:140px;'
                    ]
                )->label('Quarter') ?>
            </div>

            <div class="col-auto">
                <?= $form->field($model, 'import_volume', [
                    'options' => ['class' => 'mb-0'],
                    'labelOptions' => ['class' => 'form-label fw-semibold mb-1']
                ])->textInput([
                    'data-type' => 'number',
                    'maxlength' => 10,
                    'class' => 'form-control text-end',
                    'style' => 'width:160px;',
                    'placeholder' => '0.00'
                ])->label('Import Volume') ?>
            </div>
        </div>

        <!-- File upload -->
        <div class="mt-4">
            <?= $form->field($model, 'upload_import', [
                'labelOptions' => ['class' => 'form-label fw-semibold']
            ])->fileInput() ?>
            <small class="text-muted">
                Please upload only the letter of application. You must still submit a hard copy 
                of the complete application with all attachments.
            </small>
        </div>

        <!-- Buttons -->
        <div class="mt-4">
            <?= Html::submitButton('<i class="bi bi-save"></i> Save', [
                'class' => 'btn btn-success px-4'
            ]) ?>
            <?= Html::resetButton('<i class="bi bi-arrow-counterclockwise"></i> Reset', [
                'class' => 'btn btn-outline-secondary px-4 ms-2'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>

<?php
// Load AutoNumeric
$this->registerJsFile(
    'https://cdn.jsdelivr.net/npm/autonumeric@4.10.10/dist/autoNumeric.min.js',
    ['depends' => [\yii\web\JqueryAsset::class]]
);

// Initialize AutoNumeric for all number inputs dynamically
$this->registerJs("
AutoNumeric.multiple('input[data-type=number]', {
    digitGroupSeparator: ',',
    decimalCharacter: '.',
    maximumValue: '99999999.99',
    minimumValue: '0',
    maximumFractionDigits: 2,
    unformatOnSubmit: true
});
");
?>