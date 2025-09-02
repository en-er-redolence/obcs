<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\BioethanolImports $model */

$this->title = 'Create Bioethanol Imports';
$this->params['breadcrumbs'][] = ['label' => 'Bioethanol Imports', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bioethanol-imports-create">

   
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
