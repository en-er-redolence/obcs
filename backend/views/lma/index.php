<?php

use backend\models\Lma;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use backend\models\Company;
use backend\assets\DataTablesAsset;
DataTablesAsset::register($this);


	$this->registerCssFile('/DataTables/css/jquery.dataTables.min.css');

	// JS
	$this->registerJsFile('/DataTables/js/jquery.dataTables.min.js', [
		'depends' => [\yii\web\JqueryAsset::class],
	]);
/** @var yii\web\View $this */
/** @var backend\models\LmaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'LMAs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lma-index">

<div class="card card-primary shadow-sm">
        <div class="card-header bg-primary text-white">
		<h3 class = "card-title"> <?= Html::encode($this->title) ?> </h3>
	</div>
   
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
            ['class' => 'yii\grid\SerialColumn'],
			[
				'attribute' => 'lma_ref_number',
				'value' => function ($model) {
					return ($model->lma_ref_number);
				},
				'format' => 'raw', // prevent Yii from escaping HTML (optional)
				'contentOptions' => ['style' => 'text-align: left;'], // right-align numbers
				'headerOptions' => ['style' => 'text-align: center;'],
				
            ],
            [
				'attribute' => 'Company Name',
				'value' => function ($model) {
					return $model->company ? $model->company->company_name : '(not set)';
				},
				'filter' => Html::activeDropDownList(
					$searchModel,
					'company_fkid',
					ArrayHelper::map(Company::find()->all(), 'id', 'company_name'),
					['class' => 'form-control', 'prompt' => 'Select Company Name']
				),
				'contentOptions' => ['style' => 'width: 30%;'],
				'headerOptions' => ['style' => 'width: 30%;'],
			],
            [
				'attribute' => 'quarter',
				'value' => function ($model) {
					return ($model->quarter);
				},
				'format' => 'raw', // prevent Yii from escaping HTML (optional)
				'contentOptions' => ['style' => 'text-align: center;'], // right-align numbers
				'headerOptions' => ['style' => 'text-align: center;'],
				
            ],
			[
				'attribute' => 'year',
				'value' => function ($model) {
					return ($model->year);
				},
				'format' => 'raw', // prevent Yii from escaping HTML (optional)
				'contentOptions' => ['style' => 'text-align: center;'], // right-align numbers
				'headerOptions' => ['style' => 'text-align: center;'],
				
            ],
            [
				'attribute' => 'lma_volume',
				'value' => function ($model) {
					return number_format($model->lma_volume,2);
				},
				'format' => 'raw', // prevent Yii from escaping HTML (optional)
				'contentOptions' => ['style' => 'text-align: right;'], // right-align numbers
				'headerOptions' => ['style' => 'text-align: right;'],
			],
	
			
            //'input_by_fkid',
            //'date_of_input',
            //'last_update_date',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Lma $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>
	</div>
	<div align="right">
		 <p>
        <?= Html::a('Add LMA', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

	</div>

</div>
<?php
$this->registerJs("
    $('#lma-table').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true
    });
");
?>