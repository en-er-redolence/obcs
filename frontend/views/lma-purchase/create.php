<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\LmaPurchase $model */

$this->title = 'Add LMA Purchase';
$this->params['breadcrumbs'][] = ['label' => 'LMA Purchases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lma-purchase-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
