<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\ProjectedSales $model */

$this->title = 'Create Projected Sales';
$this->params['breadcrumbs'][] = ['label' => 'Projected Sales', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="projected-sales-create">


    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
