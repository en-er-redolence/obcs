<?php

use backend\models\Company;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use backend\assets\DataTablesAsset;


DataTablesAsset::register($this);

/** @var yii\web\View $this */
/** @var backend\models\CompanySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Companies';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="company-index">

    
    

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
	<div class="card-primary">
	<div class ="card-header" >
		<h3 class = "card-title" style="margin-left: 5px;"> <?= Html::encode($this->title) ?> List</h3>
	</div>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		'tableOptions' => ['class' => 'table table-bordered table-striped table-hover dataTable dtr-inline', // AdminLTE table classes
		],
		'pager' => [
			'options' => ['class' => 'pagination justify-content-center'],
			'linkOptions' => ['class' => 'page-link'],
			'linkContainerOptions' => ['class' => 'page-item'],
		],
		'layout' => "{items}\n{summary}\n{pager}",
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'company_code',
            'company_name',
            [
				'attribute' => 'client_type_fkid',
				'value' => function ($model) {
					if ($model->client_type_fkid === 1) {
						return 'Importer';
					} elseif ($model->client_type_fkid === 2) {
						return 'Refiner';
					} else {
						return 'Not set';
					}
				},
				'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
				'headerOptions' => ['style' => 'text-align:center;'],
			],
			/* [
				'attribute' => 'is_active',
				'format' => 'raw', // so HTML won't be escaped
				'value' => function ($model) {
					if ($model->is_active) {
						return Html::a('Deactivate', ['company/toggle-status', 'id' => $model->id], [
							'class' => 'btn btn-danger btn-sm',
							'data' => [
								'confirm' => 'Are you sure you want to deactivate this company?',
								'method' => 'post',
							],
						]);
					} else {
						return Html::a('Activate', ['company/toggle-status', 'id' => $model->id], [
							'class' => 'btn btn-success btn-sm',
							'data' => [
								'confirm' => 'Are you sure you want to activate this company?',
								'method' => 'post',
							],
						]);
					}
				},
				'filter' => [1 => 'Active', 0 => 'Inactive'], // still keep filter dropdown
			], */
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Company $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
			
        ],
    ]); ?>
	</div>
	<p align = "right">
        <?= Html::a('Add Company', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

</div>
