<?php

use backend\models\LmaPurchase;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use backend\models\Company;
use backend\assets\DataTablesAsset;
DataTablesAsset::register($this);

/** @var yii\web\View $this */
/** @var backend\models\LmaPurchaseSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'LMA Purchases';
$this->params['breadcrumbs'][] = $this->title;

$statusLabels = [
    0 => 'Pending',
    1 => 'Approved',
    2 => 'Rejected',
];
?>
<div class="lma-purchase-index">
   <div class="card card-primary shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title"> <?= Html::encode($this->title) ?> </h3>
        </div>
    
		 <div class="card-body">
            <!-- Optional Search Form -->
            <!-- <?= $this->render('_search', ['model' => $searchModel]) ?> -->

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => [
                    'class' => 'table table-bordered table-striped table-hover display dtr-inline',
                    'id' => 'lma-table'
                ],
                'pager' => [
                    'options' => ['class' => 'pagination justify-content-center'],
                    'linkOptions' => ['class' => 'page-link'],
                    'linkContainerOptions' => ['class' => 'page-item'],
                ],
                'layout' => "{items}\n{summary}\n{pager}",
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'ref_num',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'text-align:left;'],
                        'headerOptions' => ['style' => 'text-align:center;'],
                    ],
                    [
                        'attribute' => 'company_fkid',
                        'label' => 'Company Name',
                        'value' => function ($model) {
                            return $model->company ? $model->company->company_name : '(not set)';
                        },
                        'filter' => Html::activeDropDownList(
                            $searchModel,
                            'company_fkid',
                            ArrayHelper::map(Company::find()->all(), 'id', 'company_name'),
                            ['class' => 'form-control', 'prompt' => 'Select Company']
                        ),
                        'contentOptions' => ['style' => 'width:30%;'],
                        'headerOptions' => ['style' => 'width:30%; text-align:center;'],
                    ],
                    [
                        'attribute' => 'quarter',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'text-align:center;'],
                        'headerOptions' => ['style' => 'text-align:center;'],
                    ],
                    [
                        'attribute' => 'year',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'text-align:center;'],
                        'headerOptions' => ['style' => 'text-align:center;'],
                    ],
                    [
                        'attribute' => 'date_received',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->date_received !== null
                                ? Yii::$app->formatter->asDatetime($model->date_received, 'php:Y-m-d H:i:s')
                                : Html::button('Docs Receive', [
                                    'class' => 'btn btn-success btn-sm volume-btn',
                                    'data-id' => $model->id,
                                ]);
                        },
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'headerOptions' => ['style' => 'text-align:center;'],
                    ],
                    [
                        'attribute' => 'is_approve',
                        'value' => function ($model) use ($statusLabels) {
                            return $statusLabels[$model->is_approve] ?? 'Unknown';
                        },
                        'filter' => $statusLabels,
                        'contentOptions' => function ($model) {
                            if ($model->is_approve == 1) {
                                return ['style' => 'background-color:yellow; text-align:center; vertical-align:middle;'];
                            } elseif ($model->is_approve == 2) {
                                return ['style' => 'background-color:red; color:white; text-align:center; vertical-align:middle;'];
                            }
                            return ['style' => 'text-align:center; vertical-align:middle;'];
                        },
                        'headerOptions' => ['style' => 'text-align:center;'],
                    ],
                    [
                        'class' => \yii\grid\ActionColumn::class,
                        'template' => '{view} {update}',
                        'urlCreator' => function ($action, \backend\models\LmaPurchase $model) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        },
                        'contentOptions' => ['style' => 'text-align:center; vertical-align:middle;'],
                        'headerOptions' => ['style' => 'text-align:center;'],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<?php
$ajaxUrl = Url::to(['lma-purchase/receive-application']);
$script = <<<JS
$('.volume-btn').on('click', function() {
    var id = $(this).data('id');
    var button = $(this);
    if (confirm('Did you really receive the documents?')) {
        $.ajax({
            url: '{$ajaxUrl}',
            type: 'POST',
            data: {id: id},
            success: function(response) {
                button.replaceWith('<span>' + response.date_received + '</span>');
            },
            error: function() {
                alert('Error occurred while processing your request.');
            }
        });
    }
});
JS;
$this->registerJs($script);
?>

    </div>
</div>