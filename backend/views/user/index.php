<?php

use backend\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use backend\models\Company;

/** @var yii\web\View $this */
/** @var backend\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;

$username = Yii::$app->user->identity->username;
?>
<div class="user-index">

 
   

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

            'username',
            'fullname',
           /*  [
				'attribute' => 'company',
				'label' => 'Company (Raw)',
			], */
			[
				'attribute' => 'company_assignment_fkid',
				'label' => 'Company Name',
				'value' => function ($model) {
					// If relation exists, return company_name, else '(not set)'
					return is_object($model->assignedCompany) ? $model->assignedCompany->company_name : '(not set)';
				},
				'filter' => Html::activeDropDownList(
					$searchModel,
					'company_assignment_fkid',
					ArrayHelper::map(Company::find()->all(), 'id', 'company_name'),
					['class' => 'form-control', 'prompt' => 'Select Company Name']
				),
				'contentOptions' => ['style' => 'width: 30%;'],
				'headerOptions' => ['style' => 'width: 30%;'],
			],
            //'upload_authorization',
            //'auth_key',
            //'password_hash',
            //'password_reset_token',
            //'email:email',
            //'status',
            //'created_at',
            //'updated_at',
            //'verification_token',
           //'company_assignment_fkid',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, User $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

	<div id="create-user-button" align="right">
		 <?php if ($username !== 'admin'): ?>
		 
		 <?php else: ?>
			<p>
				<?= Html::a('Create User', ['create'], ['class' => 'btn btn-success']) ?>
			</p>
		 <?php endif; ?>
		 
	</div>
</div>
