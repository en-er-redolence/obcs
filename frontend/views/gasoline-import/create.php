<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\GasolineImport $model */

$this->title = 'Create Gasoline Import';
$this->params['breadcrumbs'][] = ['label' => 'Gasoline Imports', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="gasoline-import-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
