<?php
use yii\helpers\Url;
$chartDataUrl = Url::to(['site/chart-data']);

$this->title = 'Dashboard';
$this->params['breadcrumbs'] = [['label' => $this->title]];

$chartDataUrl = Url::to(['site/chart-data']);
$excelUrl = Url::to(['site/export-excel']);
?>
<head>
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('myChart').getContext('2d');
    let myChart;

    function loadChartData() {
        fetch('<?= $chartDataUrl ?>')
            .then(response => response.json())
            .then(data => {
                if (myChart) {
                    myChart.destroy(); // Recreate chart if it already exists
                }
                myChart = new Chart(ctx, {
                    type: 'line', // change to 'line', 'pie', etc.
                    data: {
                        labels: data.labels,
                        datasets: data.datasets
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error loading chart data:', error));
    }

    // Initial load
    loadChartData();

    // Refresh every 10 seconds (optional)
    setInterval(loadChartData, 10000);
	
	// Download Excel
    document.getElementById('downloadExcel').addEventListener('click', function() {
        window.location.href = '<?= $excelUrl ?>';
    });

    // Download Chart as PNG
    document.getElementById('downloadChartPNG').addEventListener('click', function() {
        const link = document.createElement('a');
        link.href = myChart.toBase64Image('image/png', 1.0);
        link.download = 'chart.png';
        link.click();
    });

    // Download Chart as JPEG
    document.getElementById('downloadChartJPEG').addEventListener('click', function() {
        const link = document.createElement('a');
        link.href = myChart.toBase64Image('image/jpeg', 1.0);
        link.download = 'chart.jpg';
        link.click();
    });

});
</script>
<body>
<div class="container-fluid">
   <!-- <div class="row">
        <div class="col-lg-6">
            <?= \hail812\adminlte\widgets\Alert::widget([
                'type' => 'success',
                'body' => '<h3>Congratulations!</h3>',
            ]) ?>
            <?= \hail812\adminlte\widgets\Callout::widget([
                'type' => 'danger',
                'head' => 'I am a danger callout!',
                'body' => 'There is a problem that we need to fix. A wonderful serenity has taken possession of my entire soul, like these sweet mornings of spring which I enjoy with my whole heart.'
            ]) ?>
        </div>
    </div>
		-->
		<!--<div class="row">
			<div class="card">
				<div class="col-lg">
				<div style="margin: 10px;" align="right">
					<button id="downloadExcel" class="btn btn-success">Download Excel</button>
					<button id="downloadChartPNG" class="btn btn-primary">Download Chart as PNG</button>
					<button id="downloadChartJPEG" class="btn btn-secondary">Download Chart as JPEG</button>
				</div>
					<canvas id="myChart" width="400" height="200"></canvas>
				</div>
			</div>
		</div>
		
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'CPU Traffic',
                'number' => '10 <small>%</small>',
                'icon' => 'fas fa-cog',
            ]) ?>
        </div>
		 <div class="col-12 col-sm-6 col-md-3">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'CPU Traffic',
                'number' => '10 <small>%</small>',
                'icon' => 'fas fa-cog',
            ]) ?>
        </div>
		 <div class="col-12 col-sm-6 col-md-3">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'CPU Traffic',
                'number' => '10 <small>%</small>',
                'icon' => 'fas fa-cog',
            ]) ?>
        </div>
		 <div class="col-12 col-sm-6 col-md-3">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'CPU Traffic',
                'number' => '10 <small>%</small>',
                'icon' => 'fas fa-cog',
            ]) ?>
        </div>
    </div> -->

<div class="card">
    <div class="card-body">
			<div align="center"><h1>Online Bioethanol Calculator</h1></div>
        <div class="row">
            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-info">
                        <i class="fas fa-gas-pump"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">LMA</span>
                        <span class="info-box-number">1,410</span>

                        <form action="your-action-url" method="post" style="margin-top: 10px;">
                            <div class="form-group mb-2">
                                <input type="text" name="inputField" class="form-control form-control-sm" placeholder="Enter value">
                            </div>
                            <div class="form-group mb-2">
                                <input type="text" name="inputField" class="form-control form-control-sm" placeholder="Enter value">
                            </div>
                            <div class="form-group mb-2">
                                <input type="text" name="inputField" class="form-control form-control-sm" placeholder="Enter value">
                            </div>
                            <div align="right"><button type="submit" class="btn btn-sm" style="background-color: #d35400; border-color: #d35400; color: white;">Save</button></div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-info">
                        <i class="fas fa-gas-pump"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Imported Bioethanol</span>
                        <span class="info-box-number">1,410</span>

                        <form action="your-action-url" method="post" style="margin-top: 10px;">
                            <div class="form-group mb-2">
                                <input type="text" name="inputField" class="form-control form-control-sm" placeholder="Enter value">
                            </div>
                            <div class="form-group mb-2">
                                <input type="text" name="inputField" class="form-control form-control-sm" placeholder="Enter value">
                            </div>
                            <div class="form-group mb-2">
                                <input type="text" name="inputField" class="form-control form-control-sm" placeholder="Enter value">
                            </div>
                           <div align="right"><button type="submit" class="btn btn-sm" style="background-color: #d35400; border-color: #d35400; color: white;">Save</button></div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-info">
                        <i class="fas fa-gas-pump"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Gasoline</span>
                        <span class="info-box-number">1,410</span>

                        <form action="your-action-url" method="post" style="margin-top: 10px;">
                            <div class="form-group mb-2">
                                <input type="text" name="inputField" class="form-control form-control-sm" placeholder="Enter value">
                            </div>
                            <div class="form-group mb-2">
                                <input type="text" name="inputField" class="form-control form-control-sm" placeholder="Enter value">
                            </div>
                            <div class="form-group mb-2">
                                <input type="text" name="inputField" class="form-control form-control-sm" placeholder="Enter value">
                            </div>
                            <div align="right"><button type="submit" class="btn btn-sm" style="background-color: #d35400; border-color: #d35400; color: white;">Save</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <button type="submit" class="btn btn-primary btn-sm">Calculate</button>
            <button type="submit" class="btn btn-secondary btn-sm">Clear</button>
        </div>
    </div>
</div>
  <!--  <div class="row">
        <div class="col-md-4 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'Bookmarks',
                'number' => '41,410',
                'icon' => 'far fa-bookmark',
                'progress' => [
                    'width' => '70%',
                    'description' => '70% Increase in 30 Days'
                ]
            ]) ?>
        </div>
        <div class="col-md-4 col-sm-6 col-12">
            <?php $infoBox = \hail812\adminlte\widgets\InfoBox::begin([
                'text' => 'Likes',
                'number' => '41,410',
                'theme' => 'success',
                'icon' => 'far fa-thumbs-up',
                'progress' => [
                    'width' => '70%',
                    'description' => '70% Increase in 30 Days'
                ]
            ]) ?>
            <?= \hail812\adminlte\widgets\Ribbon::widget([
                'id' => $infoBox->id.'-ribbon',
                'text' => 'Ribbon',
            ]) ?>
            <?php \hail812\adminlte\widgets\InfoBox::end() ?>
        </div>
        <div class="col-md-4 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\InfoBox::widget([
                'text' => 'Events',
                'number' => '41,410',
                'theme' => 'gradient-warning',
                'icon' => 'far fa-calendar-alt',
                'progress' => [
                    'width' => '70%',
                    'description' => '70% Increase in 30 Days'
                ],
                'loadingStyle' => true
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\SmallBox::widget([
                'title' => 'LMA',
                //'text' => 'LMA',
                'icon' => 'fas fa-gas-pump',
            ]) ?>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <?php $smallBox = \hail812\adminlte\widgets\SmallBox::begin([
                'title' => 'Import Bioethanol',
                //'text' => 'New Orders',
                'icon' => 'fas fa-gas-pump',
                //'theme' => 'success'
            ]) ?>
            <?= \hail812\adminlte\widgets\Ribbon::widget([
                'id' => $smallBox->id.'-ribbon',
                'text' => 'Ribbon',
                'theme' => 'warning',
                'size' => 'lg',
                'textSize' => 'lg'
            ]) ?>
            <?php \hail812\adminlte\widgets\SmallBox::end() ?>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\SmallBox::widget([
                'title' => '44',
                'text' => 'User Registrations',
                'icon' => 'fas fa-user-plus',
                'theme' => 'gradient-success',
                'loadingStyle' => true
            ]) ?>
        </div>
    </div> -->
</div>
</body>