<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var backend\models\Lma $model */

$this->title = $model->company->company_name;
$this->params['breadcrumbs'][] = ['label' => 'LMAs', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="lma-view">

    <div class="card-header"><h1><?= Html::encode($this->title) ?></h1></div>

   

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
			'lma_ref_number',
            'company.company_name',
            'quarter',
            'year',
            'lma_volume',
            'input_by_fkid',
            'date_of_input',
            'last_update_date',
        ],
    ]) ?>
	
	<div align="right">
		 <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
		<?= Html::a('List', ['index'], ['class' => 'btn btn-secondary']) ?>
    </p>
	</div>

</div>
