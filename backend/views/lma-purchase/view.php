<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var backend\models\LmaPurchase $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Lma Purchases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="lma-purchase-view">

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
            'lma_purchase_volume',
            'upload_lma_purchase',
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
