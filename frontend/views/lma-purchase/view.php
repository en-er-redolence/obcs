<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var frontend\models\LmaPurchase $model */

$this->title = 'LMA Purchases';
$this->params['breadcrumbs'][] = ['label' => 'LMA Purchases', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="lma-purchase-view">

    <h1><?= Html::encode($this->title) ?></h1>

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
	<p align="right">
		<?php if ($model->is_approve == 0): ?>
			<?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
			<?= Html::a('Delete', ['delete', 'id' => $model->id], [
				'class' => 'btn btn-danger',
				'data' => [
					'confirm' => 'Are you sure you want to delete this item?',
					'method' => 'post',
				],
			]) ?>
		<?php endif; ?>
	</p>
</div>
