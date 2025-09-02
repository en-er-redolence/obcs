<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\Lma $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="lma-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'lma_ref_number')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'company_fkid')->textInput() ?>

    <?= $form->field($model, 'quarter')->textInput() ?>

    <?= $form->field($model, 'year')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'lma_volume')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'input_by_fkid')->textInput() ?>

    <?= $form->field($model, 'date_of_input')->textInput() ?>

    <?= $form->field($model, 'last_update_date')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
