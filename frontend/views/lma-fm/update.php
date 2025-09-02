<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\LmaFm $model */

$this->title = 'Update Lma Fm: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Lma Fms', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="lma-fm-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
