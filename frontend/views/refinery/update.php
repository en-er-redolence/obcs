<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\Refinery $model */

$this->title = 'Update Refinery: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Refineries', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="refinery-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
