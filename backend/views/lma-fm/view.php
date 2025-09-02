<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var backend\models\LmaFm $model */

$this->title = $model->company->company_name;
$this->params['breadcrumbs'][] = ['label' => 'LMA FMs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="lma-fm-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'year',
            'quarter',
            'company_fkid',
            'lma_fm_volume',
            'upload_lma_fm',
            'input_by_fkid',
            'date_of_filing',
            'date_edited',
            'is_approve',
            'ref_num',
            'date_received',
            'date_of_approval',
            'date_of_rejection',
        ],
    ]) ?>
	<div align="right">
		 <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
		<?= Html::a('List', ['index'], ['class' => 'btn btn-secondary']) ?>
    </p>
	</div>
</div>
