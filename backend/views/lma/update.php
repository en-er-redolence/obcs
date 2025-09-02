<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\Lma $model */

$this->title = 'Update LMA';
$this->params['breadcrumbs'][] = ['label' => 'LMAs', 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="lma-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
