<?php

use frontend\models\GasolineImport;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var frontend\models\GasolineImportSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Gasoline Imports';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="gasoline-import-index">

	 <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Gasoline Imports List</h5>
    </div>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
       'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'tableOptions' => ['class' => 'table table-bordered table-striped table-hover display dtr-inline', // AdminLTE table classes
		'id' => 'gasoline-imports-table' ],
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
				'attribute' => 'ref_num',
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
				'attribute' => 'gasoline_volume',
				'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
				'headerOptions' => ['style' => 'text-align:center;'],
			],
			[
				'attribute' => 'date_received',
				'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
				'headerOptions' => ['style' => 'text-align:center;'],
			],
			[
				'attribute' => 'is_approve',
				'value' => function ($model) {
					return $model->is_approve == 1 ? 'Y' : 'N';
				},
				'contentOptions' => [
					'style' => 'text-align:center; vertical-align:middle; width:10px;'
				],
				'headerOptions' => [
					'style' => 'text-align:center; width:10px;'
				],
			],
			/* [
				'class' => ActionColumn::className(),
				'urlCreator' => function ($action,$model, $key, $index, $column) {
					return Url::toRoute([$action, 'id' => $model->id]);
				},
				'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
				'headerOptions' => ['style' => 'text-align:center;'],
			], */
			
			[
				'class' => 'yii\grid\ActionColumn',
				'template' => '{view} {update} {delete}',
				'visibleButtons' => [
					'update' => function ($model) {
						return $model->is_approve == 0;
					},
					'delete' => function ($model) {
						return $model->is_approve == 0;
					},
				],
			],
		],
    ]); ?>
	 <p align="right">
        <?= Html::a('Add Gasoline Import', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


</div>
