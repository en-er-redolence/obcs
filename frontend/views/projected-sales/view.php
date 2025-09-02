<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var frontend\models\ProjectedSales $model */

$this->title = 'Projected E10 Sales';
$this->params['breadcrumbs'][] = ['label' => 'Projected E10 Sales', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="projected-sales-view">

    <h1>Projected E10 Sales</h1>

   

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'year',
            'company_fkid',
            'proj_sales',
            'input_by_fkid',
            'submitted_date',
        ],
    ]) ?>

</div>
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