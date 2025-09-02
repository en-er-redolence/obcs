<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\GasolineImport $model */

$this->title = 'Update Gasoline Import: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Gasoline Imports', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="gasoline-import-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
