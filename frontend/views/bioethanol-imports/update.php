<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\BioethanolImports $model */

$this->title = 'Update Bioethanol Imports: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Bioethanol Imports', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="bioethanol-imports-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
