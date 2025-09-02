<?php

use frontend\models\LmaFm;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var frontend\models\LmaFmSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Refinery Products';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="refinery-index">

   

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

   <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'tableOptions' => [
        'class' => 'table table-bordered table-striped table-hover display dtr-inline',
        'id' => 'refinery-table',
    ],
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
            'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
            'headerOptions' => ['style' => 'text-align:center;'],
        ],
        [
            'attribute' => 'quarter',
            'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
            'headerOptions' => ['style' => 'text-align:center;'],
        ],
        [
            'attribute' => 'refinery_volume',
            'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
            'headerOptions' => ['style' => 'text-align:center;'],
        ],
		
        [
            'attribute' => 'is_approve',
            'value' => function ($model) {
                return $model->is_approve == 1 ? 'Y' : 'N';
            },
            'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
            'headerOptions' => ['style' => 'text-align:center;'],
        ],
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
	<div id="btn-add-lmafm" align="right">
		<p>
			<?= Html::a('<i class="fa fa-plus-square-o"></i> Add Refinery', ['create'], [
				'class' => 'btn btn-success',
				'encode' => false, // important to render HTML inside the label
			]) ?>
		</p>
	</div>

</div>
<?php
$this->registerCss("
    #refinery,lk-table th, #refinery-table td {
        text-align: center;
        vertical-align: middle;
    }
");
?>
