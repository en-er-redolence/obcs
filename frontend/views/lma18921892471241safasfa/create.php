<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\Lma $model */

$this->title = 'Create Lma';
$this->params['breadcrumbs'][] = ['label' => 'Lmas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lma-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
