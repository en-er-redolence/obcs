<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\Refinery $model */

$this->title = 'Create Refinery';
$this->params['breadcrumbs'][] = ['label' => 'Refineries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="refinery-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
