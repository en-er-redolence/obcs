<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\LmaFm $model */

$this->title = 'Add LMA FM';
$this->params['breadcrumbs'][] = ['label' => 'LMA FMs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lma-fm-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
