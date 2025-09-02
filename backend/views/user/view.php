<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var backend\models\User $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
		'model' => $model,
		'attributes' => [
			'id',
			'username',
			'fullname',
			'company',
			'position',
			'upload_authorization',
			'email:email',

			[
				'attribute' => 'status',
				'value' => function ($model) {
					return $model->status == 10 ? 'Active' : ($model->status == 9 ? 'Inactive' : 'Unknown');
				},
			],

			'created_at',
			'updated_at',
			[
				'attribute' => 'company_assignment_fkid',
				'value' => function ($model) {
					return $model->company_assignment_fkid;
				},
			],
			//'company_assignment',
		],
	]) ?>

</div>
