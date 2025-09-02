<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var backend\models\GasolineImport $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Gasoline Imports', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="gasoline-import-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'year',
            'quarter',
            'company_fkid',
            'gasoline_volume',
            'upload_gasoline',
            'input_by_fkid',
            'date_of_filing',
            'date_edited',
            'is_approve',
            'ref_num',
            'date_received',
            'date_of_approval',
            'date_of_rejection',
        ],
    ]) ?>

</div>
