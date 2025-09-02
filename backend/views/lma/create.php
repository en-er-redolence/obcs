<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\Lma $model */

$this->title = 'Add LMA';
$this->params['breadcrumbs'][] = ['label' => 'LMA', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lma-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>


