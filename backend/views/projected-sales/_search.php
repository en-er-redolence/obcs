<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\ProjectedSalesSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="projected-sales-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'year') ?>

    <?= $form->field($model, 'quarter') ?>

    <?= $form->field($model, 'company_fkid') ?>

    <?= $form->field($model, 'proj_sales') ?>

    <?php // echo $form->field($model, 'input_by_fkid') ?>

    <?php // echo $form->field($model, 'submitted_date') ?>

    <?php // echo $form->field($model, 'upload_proj') ?>

    <?php // echo $form->field($model, 'ref_num') ?>

    <?php // echo $form->field($model, 'is_approve') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
