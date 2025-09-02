<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var frontend\models\Inventory $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Inventories', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="inventory-view">

    <h1>Inventory</h1>

    

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
			'ref_num',
            'year',
            'quarter',
            'company_fkid',
            'inventory_volume',
            'upload_inventory',
            'input_by_fkid',
            'date_of_filing',
            'date_edited',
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
