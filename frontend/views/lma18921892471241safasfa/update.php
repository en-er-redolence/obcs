<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\Lma $model */

$this->title = 'Update Lma: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Lmas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="lma-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
