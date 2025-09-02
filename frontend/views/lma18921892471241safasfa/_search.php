<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\LmaSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="lma-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'lma_ref_number') ?>

    <?= $form->field($model, 'company_fkid') ?>

    <?= $form->field($model, 'quarter') ?>

    <?= $form->field($model, 'year') ?>

    <?php // echo $form->field($model, 'lma_volume') ?>

    <?php // echo $form->field($model, 'input_by_fkid') ?>

    <?php // echo $form->field($model, 'date_of_input') ?>

    <?php // echo $form->field($model, 'last_update_date') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
