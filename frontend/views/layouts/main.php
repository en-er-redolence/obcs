<?php
$isLoginPage = Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'login';
/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;

//AppAsset::register($this);

\hail812\adminlte3\assets\FontAwesomeAsset::register($this);
\hail812\adminlte3\assets\AdminLteAsset::register($this);
$this->registerCssFile('https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback');
$this->registerCssFile('@web/css/custom.css');

$assetDir = Yii::$app->assetManager->getPublishedUrl('@vendor/almasaeed2010/adminlte/dist');

$publishedRes = Yii::$app->assetManager->publish('@vendor/hail812/yii2-adminlte3/src/web/js');
$this->registerJsFile($publishedRes[1].'/control_sidebar.js', ['depends' => '\hail812\adminlte3\assets\AdminLteAsset']);

$this->params['homeUrl'] = Url::to(['/site/index']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="hold-transition sidebar-mini">
<?php $this->beginBody() ?>

<div class="wrapper">
    <!-- Navbar -->
	
<?php if (!$isLoginPage): ?>
    <nav class="main-header navbar navbar-expand navbar-white bg-white">
      
			<?php
				// Left menu (Home, Company, LMA)
				$leftMenuItems = [
					 [
						'label' => '<i class="fas fa-bars"></i>',
						'url' => '#',
						'linkOptions' => [
							'class' => 'nav-link',
							'data-widget' => 'pushmenu'
						],
						'encode' => false
					],
					['label' => 'Home', 'url' => ['/site/index']],
					['label' => 'Contact Us', 'url' => ['/site/index']],
					/* ['label' => 'Company', 'url' => ['/company/index']],
					['label' => 'LMA', 'url' => ['/lma/index']], */
				];

				// Right menu (Login or User dropdown)
				if (Yii::$app->user->isGuest) {
					$rightMenuItems = [
						['label' => 'Login', 'url' => ['/site/login']],
					];
				} else {
					$rightMenuItems = [
						[
							'label' => Yii::$app->user->identity->username,
							'items' => [
								['label' => '<div style="text-align:center; width: 100%;">Profile</div>', 'url' => ['/user/profile'], 'encode' => false,],
								'<div class="dropdown-divider"></div>',
								[
									'label' => Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline']) .
										Html::submitButton('Logout', ['class' => 'dropdown-item logout-btn']) .
										Html::endForm(),
									'encode' => false,
								],
							],
						],
					];
				
				// Render left aligned Nav
					echo Nav::widget([
						'options' => ['class' => 'navbar-nav me-auto'],  // "me-auto" pushes next nav to right
						'items' => $leftMenuItems,
					]);

					// Render right aligned Nav
					echo Nav::widget([
						'options' => ['class' => 'navbar-nav ms-auto custom-right-margin'],  // "ms-auto" aligns this to right
						'items' => $rightMenuItems,
					]);
				}

			?>
			
       
		
	</nav>
	<?php endif; ?>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <?php if (!$isLoginPage && !Yii::$app->user->isGuest): ?>
		<?= $this->render('_sidebar', ['assetDir' => $assetDir]) ?>
	<?php endif; ?>

    <!-- Content Wrapper. Contains page content -->
    <?= $this->render('content', [
		'content' => Alert::widget() . $content, // prepend alert
		'assetDir' => $assetDir
	]) ?>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
    <?= $this->render('control-sidebar') ?>
    <!-- /.control-sidebar -->
	
    <!-- Main Footer -->
    <?php if (!$isLoginPage): ?>
		<?= $this->render('footer') ?>
	<?php endif; ?>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
