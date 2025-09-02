<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\ProjectedSales $model */

$this->title = 'Update Projected Sales '
$this->params['breadcrumbs'][] = ['label' => 'Projected Sales', 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="projected-sales-update">

   

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
