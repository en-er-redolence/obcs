<?php

use frontend\models\Lma;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var frontend\models\LmaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'LMAs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lma-index">

    <h1><?= Html::encode($this->title) ?></h1>

   

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => ['class' => 'table table-bordered table-striped table-hover display dtr-inline', // AdminLTE table classes
		'id' => 'lma-table' ],
		 // ✅ Bootstrap-style pagination
		'pager' => [
			'options' => ['class' => 'pagination justify-content-center'],
			'linkOptions' => ['class' => 'page-link'],
			'linkContainerOptions' => ['class' => 'page-item'],
		],
		'layout' => "{items}\n{summary}\n{pager}",
		'columns' => [
			[
				'class' => 'yii\grid\SerialColumn',
				'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
				'headerOptions' => ['style' => 'text-align:center;'],
			],
			[
				'attribute' => 'lma_ref_number',
				'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
				'headerOptions' => ['style' => 'text-align:center;'],
			],
			[
				'attribute' => 'year',
				'contentOptions' => [
					'style' => 'text-align:center; vertical-align:middle; width:15px;'
				],
				'headerOptions' => [
					'style' => 'text-align:center; width:10px;'
				],
			],
			[
				'attribute' => 'quarter',
				'contentOptions' => [
					'style' => 'text-align:center; vertical-align:middle; width:10px;'
				],
				'headerOptions' => [
					'style' => 'text-align:center; width:10px;'
				],
			],
			[
				'attribute' => 'lma_volume',
				'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
				'headerOptions' => ['style' => 'text-align:center;'],
			],
			[
				'attribute' => 'date_received',
				'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
				'headerOptions' => ['style' => 'text-align:center;'],
			],
			
			/* [
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action,$model, $key, $index, $column) {
					return Url::toRoute([$action, 'id' => $model->id]);
				},
				'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
				'headerOptions' => ['style' => 'text-align:center;'],
			], */
			
			
		],
    ]); ?>

	 <p align="right">
        <?= Html::a('Add LMA', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
</div>
