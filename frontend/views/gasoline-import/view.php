<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var frontend\models\GasolineImport $model */

$this->title = 'Gasoline Import';
$this->params['breadcrumbs'][] = ['label' => 'Gasoline Imports', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="gasoline-import-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
              'ref_num',
            'year',
            'quarter',
            'company_fkid',
            'gasoline_volume',
            'upload_gasoline',
            'input_by_fkid',
            'date_of_filing',
            'date_edited',
            'is_approve',
          
            'date_received',

        ],
    ]) ?>
	
	<p align="right">
		<?php if ($model->is_approve == 0): ?>
			<?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
			<?= Html::a('Delete', ['delete', 'id' => $model->id], [
				'class' => 'btn btn-danger',
				'data' => [
					'confirm' => 'Are you sure you want to delete this item?',
					'method' => 'post',
				],
			]) ?>
		<?php endif; ?>
	</p>

</div>
