<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var frontend\models\LmaFm $model */

$this->title = 'LMA FM';
$this->params['breadcrumbs'][] = ['label' => 'LMA FM', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->ref_num;
\yii\web\YiiAsset::register($this);
?>
<div class="lma-fm-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'ref_num',
            'year',
            'quarter',
            'company_fkid',
            'lma_fm_volume',
            'date_of_filing',
            'date_edited',
            [
                'attribute' => 'is_approve',
                'value' => function ($model) {
                    return $model->is_approve == 1 ? 'Y' : 'N';
                },
            ],
            'date_received',
            'date_of_approval',
            'date_of_rejection',
            [
                'attribute' => 'upload_lma_fm',
                'format' => 'raw',
                'value' => function ($model) {
                    $filename = basename($model->upload_lma_fm);
                    $fullFilePath = Yii::getAlias('@common/uploads/lma-fm/' . $filename);

                    if (!empty($filename) && file_exists($fullFilePath)) {
                        $downloadUrl = Url::to(['lma-fm/download-fm', 'filename' => $filename]);
                        return Html::a(
                            '<i class="fa fa-download"></i> Download Authorization File',
                            $downloadUrl,
                            [
                                'class' => 'btn btn-sm btn-primary',
                                'target' => '_blank',
                                'data-pjax' => 0,
                            ]
                        );
                    } else {
                        return !empty($filename) ? Html::encode($filename) : 'No file uploaded';
                    }
                },
            ],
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