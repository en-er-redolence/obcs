<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
?>

<h1>Reports</h1>

<!-- Filter Form -->
<?php $form = ActiveForm::begin([
    'method' => 'get', 
    'action' => Url::to(['site/reports'])
]); ?>
    <div>
        <?= Html::label('Date From', 'date_from') ?>
        <?= Html::input('date', 'date_from', $dateFrom, ['class'=>'form-control']) ?>
    </div>
    <div>
        <?= Html::label('Date To', 'date_to') ?>
        <?= Html::input('date', 'date_to', $dateTo, ['class'=>'form-control']) ?>
    </div>
    <div>
        <?= Html::submitButton('Filter', ['class' => 'btn btn-primary']) ?>
    </div>
<?php ActiveForm::end(); ?>

<hr>

<h2>Orders Summary</h2>
<p><strong>Total Orders Amount:</strong> <?= Yii::$app->formatter->asCurrency($ordersTotal) ?></p>

<table class="table table-bordered">
    <thead>
        <tr><th>Order #</th><th>Date</th><th>Total</th></tr>
    </thead>
    <tbody>
    <?php foreach ($recentOrders as $order): ?>
        <tr>
            <td><?= $order->id ?></td>
            <td><?= Yii::$app->formatter->asDate($order->order_date) ?></td>
            <td><?= Yii::$app->formatter->asCurrency($order->total_amount) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<hr>

<h2>Payments by Method</h2>
<table class="table table-striped">
    <thead>
        <tr><th>Method</th><th>Total</th></tr>
    </thead>
    <tbody>
    <?php foreach ($payments as $p): ?>
        <tr>
            <td><?= Html::encode($p['method']) ?></td>
            <td><?= Yii::$app->formatter->asCurrency($p['total']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<hr>

<h2>Products Sold by Category</h2>
<table class="table table-hover">
    <thead>
        <tr><th>Category</th><th>Units Sold</th></tr>
    </thead>
    <tbody>
    <?php foreach ($products as $prod): ?>
        <tr>
            <td><?= Html::encode($prod['category']) ?></td>
            <td><?= Html::encode($prod['total_sold']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>