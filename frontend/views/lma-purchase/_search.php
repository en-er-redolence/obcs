<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\LmaPurchaseSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="lma-purchase-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'year') ?>

    <?= $form->field($model, 'quarter') ?>

    <?= $form->field($model, 'company_fkid') ?>

    <?= $form->field($model, 'lma_purchase_volume') ?>

    <?php // echo $form->field($model, 'upload_lma_purchase') ?>

    <?php // echo $form->field($model, 'input_by_fkid') ?>

    <?php // echo $form->field($model, 'date_of_filing') ?>

    <?php // echo $form->field($model, 'date_edited') ?>

    <?php // echo $form->field($model, 'is_approve') ?>

    <?php // echo $form->field($model, 'ref_num') ?>

    <?php // echo $form->field($model, 'date_received') ?>

    <?php // echo $form->field($model, 'date_of_approval') ?>

    <?php // echo $form->field($model, 'date_of_rejection') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
