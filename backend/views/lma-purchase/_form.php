<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use backend\models\Company;

$companyName = $model->company_fkid 
    ? Company::findOne($model->company_fkid)->company_name 
    : '';
?>

<div class="card card-primary lma-purchase-form">
    <div class="card-header">
        <h3 class="card-title"><?= $model->isNewRecord ? 'Create' : 'Update' ?></h3>
    </div>

    <?php 
    $form = ActiveForm::begin([
        'options' => ['class' => 'table-form'], // custom class if you want styling
        'fieldConfig' => [
            'template' => "<tr><th style='width: 200px'>{label}</th><td>{input}{error}</td></tr>",
            'labelOptions' => ['style' => 'font-weight: normal;'],
        ],
    ]); ?>

    <?= $form->errorSummary($model, ['class' => 'alert alert-danger']) ?>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            
            <!-- Company as plain text -->
            <?= $form->field($model, 'company_fkid', [
                'template' => "<tr><th>{label}</th><td><p class='form-control-plaintext fw-bold'>" . Html::encode($companyName) . "</p></td></tr>",
            ])->label('Company') ?>

            <!-- Quarter as plain text -->
            <?= $form->field($model, 'quarter', [
                'template' => "<tr><th>{label}</th><td><p class='form-control-plaintext'>" . Html::encode($model->quarter) . "</p></td></tr>",
            ])->label('Quarter') ?>

            <!-- Year as plain text -->
            <?= $form->field($model, 'year', [
                'template' => "<tr><th>{label}</th><td><p class='form-control-plaintext'>" . Html::encode($model->year) . "</p></td></tr>",
            ])->label('Year') ?>

            <!-- Ref Num as editable input -->
			<?php if($model->is_approve !=0):?>
				 <?= $form->field($model, 'ref_num', [
					'template' => "<tr><th>{label}</th><td><p class='form-control-plaintext fw-bold'>" . Html::encode($model->ref_num) . "</p></td></tr>",
				])->label('Reference Number') ?>
			<?php else: ?>
				<?= $form->field($model, 'ref_num')->textInput([
					'class' => 'form-control' . ($model->hasErrors('ref_num') ? ' is-invalid' : ''),
					'style' => 'width: 350px;',
				]) ?>
			<?php endif?>
            

            <!-- Volume as editable input -->
            <?= $form->field($model, 'lma_purchase_volume')->textInput([
                'class' => 'form-control' . ($model->hasErrors('lma_purchase_volume_volume') ? ' is-invalid' : ''),
                'style' => 'width: 150px;',
            ]) ?>

            <!-- Download file (manual row, not a field) -->
            <tr>
                <th>Authorization File</th>
                <td>
                    <?php
                        $filename = basename($model->upload_lma_purchase);
                        $downloadUrl = Url::to(['lma-purchase/download-authorization', 'filename' => $filename]);
                        $fullFilePath = Yii::getAlias('@common/uploads/lma/' . $filename);

                        if (!empty($filename) && file_exists($fullFilePath)) {
                            echo Html::a('<i class="fa fa-download"></i> Download Authorization File', $downloadUrl, [
                                'class' => 'btn btn-sm btn-primary',
                                'target' => '_blank',
                                'data-pjax' => 0,
                            ]);
                        } else {
                            echo Html::encode($filename);
                        }
                    ?>
                </td>
            </tr>
				<?php
					$statusLabels = [
						0 => 'Pending',
						1 => 'Approved',
						2 => 'Rejected',
					];
				?>
				<?php if (!empty($model->date_received)): ?> 
					<?php if ($model->is_approve != 0): ?>
						
						<?= $form->field($model, 'is_approve', [
							'template' => "<tr><th>{label}</th><td><p class='form-control-plaintext fw-bold'>" 
								. Html::encode($statusLabels[$model->is_approve] ?? 'Unknown') 
								. "</p></td></tr>",
						])->label('Approval Status') ?>
						<?= $form->field($model, 'date_of_approval', [
							'template' => "<tr><th>{label}</th><td><p class='form-control-plaintext'>" . Html::encode($model->date_of_approval) . "</p></td></tr>",
						])->label('Date of Approval') ?>
						<?= $form->field($model, 'date_of_rejection', [
							'template' => "<tr><th>{label}</th><td><p class='form-control-plaintext'>" . Html::encode($model->date_of_rejection) . "</p></td></tr>",
						])->label('Date of Rejection') ?>
						
					<?php else: ?>
						<?= $form->field($model, 'is_approve')->dropDownList(
							[0 => 'Pending', 1 => 'Approve', 2 => 'Reject'],
							[
								'prompt' => 'Select Status',
								'class' => 'form-control' . ($model->hasErrors('is_approve') ? ' is-invalid' : ''),
								'style' => 'width: 150px;',
							]
						) ?>
					<?php endif; ?>
				<?php else: ?>
					<?= $form->field($model, 'is_approve', [
							'template' => "<tr><th>{label}</th><td><p class='form-control-plaintext fw-bold'>" 
								. Html::encode($statusLabels[$model->is_approve] ?? 'Unknown') 
								. "</p></td></tr>",
						])->label('Approval Status') ?>
						<?= $form->field($model, 'date_of_approval', [
							'template' => "<tr><th>{label}</th><td><p class='form-control-plaintext'>" . Html::encode($model->date_of_approval) . "</p></td></tr>",
						])->label('Date of Approval') ?>
						<?= $form->field($model, 'date_of_rejection', [
							'template' => "<tr><th>{label}</th><td><p class='form-control-plaintext'>" . Html::encode($model->date_of_rejection) . "</p></td></tr>",
						])->label('Date of Rejection') ?>
				<?php endif; ?>
                 

        </table>
    </div>

    <div class="card-footer" align="center">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
